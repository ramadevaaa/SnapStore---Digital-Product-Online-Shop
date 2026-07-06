<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ComplaintMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AdminChatController extends Controller
{
    public function index(Request $request)
    {
        // Active tab check: 'activation' or 'complaint'
        $activeTab = $request->get('tab', 'activation');

        $query = Complaint::with(['user', 'order'])
            ->orderBy('updated_at', 'desc');

        if ($activeTab === 'activation') {
            $query->where('reason', 'Aktivasi Produk');
        } else {
            $query->where('reason', '!=', 'Aktivasi Produk');
        }

        $chats = $query->get();

        // Selected chat
        $selectedChat = null;
        if ($request->filled('chat_id')) {
            $selectedChat = Complaint::with(['user', 'order.details.product', 'order.details.variant', 'messages'])
                ->findOrFail($request->chat_id);
        } elseif ($chats->isNotEmpty()) {
            $selectedChat = Complaint::with(['user', 'order.details.product', 'order.details.variant', 'messages'])
                ->findOrFail($chats->first()->id);
        }

        // Quick replies templates
        $quickReplies = [
            'Aktivasi Produk' => [
                'Terima kasih atas pembeliannya! Berikut adalah Kode Aktivasi / Key Produk Anda: [MASUKKAN_KEY] - Panduan instalasi: [MASUKKAN_PANDUAN]',
                'Halo Kak, produk Anda sudah kami aktifkan. Silakan periksa email masuk atau folder spam Anda.',
                'Halo, mohon tunggu sebentar ya Kak, kami sedang memproses data aktivasi pesanan Anda.',
            ],
            'Komplain Pelanggan' => [
                'Halo Kak, mohon maaf atas kendala yang dialami. Boleh diceritakan detail kendalanya atau dilampirkan screenshot?',
                'Terima kasih atas laporannya. Tim teknis kami sedang memeriksa kendala ini. Mohon ditunggu.',
                'Kendala Kakak sudah kami perbaiki. Silakan coba kembali produknya.',
                'Mohon maaf, komplain Kakak terpaksa kami tolak karena [ALASAN_PENOLAKAN]. Terima kasih.',
            ]
        ];

        return view('admin.chat.index', compact('chats', 'selectedChat', 'activeTab', 'quickReplies'));
    }

    public function storeMessage(Request $request, Complaint $complaint)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $complaint->messages()->create([
            'sender_type' => 'admin',
            'sender_id' => Auth::id(),
            'message' => $request->message,
        ]);

        // Touch the complaint to update updated_at for sorting
        $complaint->touch();

        return back()->with('success', 'Pesan berhasil dikirim.');
    }

    public function resolve(Complaint $complaint)
    {
        $complaint->update(['status' => 'resolved']);

        $complaint->messages()->create([
            'sender_type' => 'admin',
            'sender_id' => Auth::id(),
            'message' => '✓ Permintaan / Komplain ini telah diselesaikan oleh Admin.',
        ]);

        // [FIX #15] Audit log
        Log::info('Complaint resolved', ['complaint_id' => $complaint->id, 'admin_id' => Auth::id()]);

        $complaint->touch();

        return back()->with('success', 'Status chat diubah menjadi SELESAI.');
    }

    public function reject(Complaint $complaint)
    {
        $complaint->update(['status' => 'rejected']);

        $complaint->messages()->create([
            'sender_type' => 'admin',
            'sender_id' => Auth::id(),
            'message' => '✗ Permintaan / Komplain ini telah ditolak oleh Admin.',
        ]);

        // [FIX #15] Audit log
        Log::info('Complaint rejected', ['complaint_id' => $complaint->id, 'admin_id' => Auth::id()]);

        $complaint->touch();

        return back()->with('success', 'Status chat diubah menjadi DITOLAK.');
    }
}
