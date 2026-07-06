<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Complaint;
use App\Models\Review;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function orders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with(['details.product', 'details.variant', 'complaints', 'reviews'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.orders', compact('orders'));
    }

    public function storeComplaint(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) abort(403);

        $request->validate([
            'reason' => 'required|string|max:255',
            'details' => 'nullable|string',
        ]);

        // Pastikan order statusnya settlement
        if ($order->status !== 'settlement') {
            return back()->with('error', 'Hanya pesanan yang selesai yang dapat dikomplain.');
        }

        // Cek jika sudah komplain
        if ($order->complaints()->exists()) {
            return back()->with('error', 'Anda sudah mengajukan komplain untuk pesanan ini.');
        }

        $complaint = Complaint::create([
            'user_id' => Auth::id(),
            'order_id' => $order->id,
            'reason' => $request->reason,
            'details' => $request->details,
            'status' => 'pending',
        ]);

        return redirect()->route('user.complaint.chat', $complaint->id)->with('success', 'Komplain berhasil diajukan. Silakan sampaikan detail lebih lanjut di sini.');
    }

    public function showComplaintChat(Complaint $complaint)
    {
        if ($complaint->user_id !== Auth::id()) abort(403);
        
        $complaint->load(['messages', 'order.details.product', 'order.details.variant']);
        
        return view('user.complaint_chat', compact('complaint'));
    }

    public function storeComplaintMessage(Request $request, Complaint $complaint)
    {
        if ($complaint->user_id !== Auth::id()) abort(403);

        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $complaint->messages()->create([
            'sender_type' => 'user',
            'sender_id' => Auth::id(),
            'message' => $request->message,
        ]);

        return back();
    }

    public function storeReview(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) abort(403);

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Pastikan order ini sukses
        if ($order->status !== 'settlement') {
            return back()->with('error', 'Pesanan belum selesai.');
        }

        // Pastikan user membeli produk ini di order ini
        $hasProduct = $order->details()->where('product_id', $request->product_id)->exists();
        if (!$hasProduct) {
            return back()->with('error', 'Produk tidak ditemukan dalam pesanan Anda.');
        }

        // Cek jika sudah pernah review produk ini di order ini
        $existingReview = Review::where('order_id', $order->id)
            ->where('product_id', $request->product_id)
            ->exists();

        if ($existingReview) {
            return back()->with('error', 'Anda sudah mengulas produk ini.');
        }

        Review::create([
            'product_id' => $request->product_id,
            'user_id' => Auth::id(),
            'order_id' => $order->id,
            'user_name' => Auth::user()->name,
            'rating' => $request->rating,
            'comment' => $request->comment ?? '',
        ]);

        return back()->with('success', 'Ulasan berhasil ditambahkan. Terima kasih!');
    }

    public function complaints()
    {
        $complaints = Complaint::where('user_id', Auth::id())
            ->where('reason', '!=', 'Aktivasi Produk')
            ->with(['order.details.product'])
            ->orderBy('created_at', 'desc')
            ->get();

        $orders = Order::where('user_id', Auth::id())
            ->whereIn('status', ['settlement', 'capture'])
            ->with('details.product')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.complaints', compact('complaints', 'orders'));
    }

    public function storeComplaintFromPage(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'reason' => 'required|string|max:255',
            'details' => 'nullable|string',
        ]);

        $order = Order::where('id', $request->order_id)->where('user_id', Auth::id())->firstOrFail();

        if ($order->status !== 'settlement' && $order->status !== 'capture') {
            return back()->with('error', 'Hanya pesanan yang selesai yang dapat dikomplain.');
        }

        $hasComplaint = Complaint::where('order_id', $order->id)
            ->where('reason', '!=', 'Aktivasi Produk')
            ->exists();

        if ($hasComplaint) {
            return back()->with('error', 'Anda sudah mengajukan komplain untuk pesanan ini.');
        }

        $complaint = Complaint::create([
            'user_id' => Auth::id(),
            'order_id' => $order->id,
            'reason' => $request->reason,
            'details' => $request->details,
            'status' => 'pending',
        ]);

        $complaint->messages()->create([
            'sender_type' => 'user',
            'sender_id' => Auth::id(),
            'message' => 'Halo Admin, saya ingin mengajukan komplain untuk Order ID: ' . $order->midtrans_order_id . ' dengan alasan: ' . $request->reason . '. Detail: ' . ($request->details ?? 'Tidak ada detail tambahan.'),
        ]);

        return redirect()->route('user.complaint.chat', $complaint->id)->with('success', 'Komplain berhasil diajukan. Silakan sampaikan detail lebih lanjut di sini.');
    }

    public function chatAdmin(Order $order)
    {
        if ($order->user_id !== Auth::id()) abort(403);

        if ($order->status !== 'settlement' && $order->status !== 'capture') {
            return back()->with('error', 'Pesanan belum selesai dibayar.');
        }

        $complaint = Complaint::where('order_id', $order->id)
            ->where('reason', 'Aktivasi Produk')
            ->first();

        if (!$complaint) {
            $complaint = Complaint::create([
                'user_id' => Auth::id(),
                'order_id' => $order->id,
                'reason' => 'Aktivasi Produk',
                'details' => 'Aktivasi produk otomatis setelah pembayaran berhasil.',
                'status' => 'pending',
            ]);

            $complaint->messages()->create([
                'sender_type' => 'user',
                'sender_id' => Auth::id(),
                'message' => 'Halo Admin, saya baru saja melakukan pembayaran untuk Order ID: ' . $order->midtrans_order_id . '. Mohon bantuannya untuk proses aktivasi produk.',
            ]);
        }

        return redirect()->route('user.complaint.chat', $complaint->id);
    }
}
