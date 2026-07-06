<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::with(['product', 'variant'])->where('user_id', Auth::id())->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }

        return view('checkout.index', compact('cartItems'));
    }

    public function process(Request $request)
    {
        $cartItems = CartItem::with(['product', 'variant'])->where('user_id', Auth::id())->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }

        try {
            DB::beginTransaction();

            // [FIX #6 & #7] Lock products for update & validate stock
            $total = 0;
            foreach ($cartItems as $item) {
                // Pessimistic lock: prevent race condition
                $product = Product::where('id', $item->product_id)->lockForUpdate()->first();
                
                if (!$product || $product->stock < $item->qty) {
                    DB::rollBack();
                    return back()->with('error', 'Stok "' . ($product->name ?? 'Produk') . '" tidak mencukupi. Tersisa: ' . ($product->stock ?? 0));
                }

                $itemPrice = $item->variant && $item->variant->price ? $item->variant->price : $product->price;
                $total += $item->qty * $itemPrice;
            }

            $order = Order::create([
                'user_id' => Auth::id(),
                'total' => $total,
                'status' => 'pending',
            ]);

            $itemDetails = [];

            foreach ($cartItems as $item) {
                // Re-fetch the locked product
                $product = Product::where('id', $item->product_id)->lockForUpdate()->first();
                $itemPrice = $item->variant && $item->variant->price ? $item->variant->price : $product->price;

                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_variant_id' => $item->product_variant_id,
                    'qty' => $item->qty,
                    'price' => $itemPrice,
                ]);

                // Decrease stock (within transaction, safe to rollback)
                $product->decrement('stock', $item->qty);

                $itemName = $product->name;
                if ($item->variant) {
                    $itemName .= ' - ' . $item->variant->name;
                }

                // Midtrans item details
                $itemDetails[] = [
                    'id' => $item->product_id . ($item->variant ? '-' . $item->variant->id : ''),
                    'price' => $itemPrice,
                    'quantity' => $item->qty,
                    'name' => mb_substr($itemName, 0, 50), // max 50 chars for midtrans
                ];
            }

            // Generate Midtrans Snap Token
            \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
            \Midtrans\Config::$isProduction = false;
            \Midtrans\Config::$isSanitized = true;
            \Midtrans\Config::$is3ds = true;
            \Midtrans\Config::$overrideNotifUrl = rtrim(config('app.url'), '/') . '/midtrans/notification';

            $params = [
                'transaction_details' => [
                    'order_id' => 'ORDER-' . $order->id . '-' . time(),
                    'gross_amount' => $total,
                ],
                'item_details' => $itemDetails,
                'customer_details' => [
                    'first_name' => Auth::user()->name,
                    'email' => Auth::user()->email,
                ],
            ];

            $snapToken = \Midtrans\Snap::getSnapToken($params);
            
            // Save order ID and snap token to our db
            $order->update([
                'midtrans_order_id' => $params['transaction_details']['order_id'],
                'snap_token' => $snapToken
            ]);

            // Clear cart
            CartItem::where('user_id', Auth::id())->delete();

            DB::commit();

            return view('checkout.pay', compact('snapToken', 'order'));

        } catch (\Exception $e) {
            DB::rollBack();
            // [FIX #4] Log error detail, tapi tampilkan pesan generik ke user
            Log::error('Checkout error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return back()->with('error', 'Terjadi kesalahan sistem. Silakan coba lagi atau hubungi admin.');
        }
    }

    public function notification(Request $request)
    {
        try {
            \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
            \Midtrans\Config::$isProduction = false;
            
            $notif = new \Midtrans\Notification();

            // [FIX #3] Verifikasi signature key dari Midtrans
            $serverKey = config('services.midtrans.server_key');
            $signatureKey = hash('sha512',
                $notif->order_id . $notif->status_code . $notif->gross_amount . $serverKey
            );

            if ($signatureKey !== $notif->signature_key) {
                Log::warning('Midtrans notification signature mismatch', [
                    'order_id' => $notif->order_id ?? 'unknown',
                    'ip' => $request->ip(),
                ]);
                return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 403);
            }

            $transactionStatus = $notif->transaction_status;
            $orderId = $notif->order_id;
            
            Log::info("Notifikasi masuk: order_id={$orderId}, status={$transactionStatus}");
            
            $order = Order::where('midtrans_order_id', $orderId)->first();
            
            if ($order) {
                if ($transactionStatus == 'capture' || $transactionStatus == 'settlement') {
                    $order->update(['status' => 'settlement']);
                } else if ($transactionStatus == 'cancel' || $transactionStatus == 'deny' || $transactionStatus == 'expire') {
                    $order->update(['status' => 'failed']);
                    
                    // Restock products since it failed
                    $orderDetails = OrderDetail::where('order_id', $order->id)->get();
                    foreach ($orderDetails as $detail) {
                        $detail->product->increment('stock', $detail->qty);
                    }
                } else if ($transactionStatus == 'pending') {
                    $order->update(['status' => 'pending']);
                }
            }

            return response()->json(['status' => 'ok', 'message' => 'Notification processed']);
        } catch (\Exception $e) {
            Log::error("Error processing notification: " . $e->getMessage());
            // [FIX #4] Jangan bocorkan error detail ke response
            return response()->json(['status' => 'error', 'message' => 'Internal server error'], 500);
        }
    }

    public function success(Request $request)
    {
        $order = Order::where('midtrans_order_id', $request->order_id)->firstOrFail();
        if ($order->user_id !== Auth::id()) abort(403);

        // Auto-create complaint/activation chat if it doesn't exist
        $complaint = $order->complaints()->first();
        if (!$complaint) {
            $complaint = \App\Models\Complaint::create([
                'user_id' => $order->user_id,
                'order_id' => $order->id,
                'reason' => 'Aktivasi Produk',
                'details' => 'Aktivasi produk otomatis setelah pembayaran berhasil.',
                'status' => 'pending',
            ]);

            // Create initial automated user message
            $complaint->messages()->create([
                'sender_type' => 'user',
                'sender_id' => $order->user_id,
                'message' => 'Halo Admin, saya baru saja melakukan pembayaran untuk Order ID: ' . $order->midtrans_order_id . '. Mohon bantuannya untuk proses aktivasi produk.',
            ]);
        }
        
        return view('checkout.status', [
            'order' => $order,
            'status' => 'success',
            'title' => 'Pembayaran Berhasil',
            'message' => 'Terima kasih, pembayaran Anda telah kami terima.',
            'complaint_id' => $complaint->id
        ]);
    }

    public function pending(Request $request)
    {
        $order = Order::where('midtrans_order_id', $request->order_id)->firstOrFail();
        if ($order->user_id !== Auth::id()) abort(403);

        return view('checkout.status', [
            'order' => $order,
            'status' => 'pending',
            'title' => 'Menunggu Pembayaran',
            'message' => 'Silakan selesaikan pembayaran sesuai metode yang Anda pilih.'
        ]);
    }

    public function pay(Request $request)
    {
        $order = Order::with(['details.product', 'details.variant'])->where('midtrans_order_id', $request->order_id)->firstOrFail();
        if ($order->user_id !== Auth::id()) abort(403);

        if ($order->status !== 'pending') {
            return redirect()->route('user.orders')->with('error', 'Pesanan ini sudah selesai atau dibatalkan.');
        }

        // If it doesn't have a snap token, re-generate it
        if (!$order->snap_token) {
            try {
                $itemDetails = [];
                foreach ($order->details as $detail) {
                    $itemName = $detail->product->name;
                    if ($detail->variant) {
                        $itemName .= ' - ' . $detail->variant->name;
                    }
                    $itemDetails[] = [
                        'id' => $detail->product_id . ($detail->product_variant_id ? '-' . $detail->product_variant_id : ''),
                        'price' => $detail->price,
                        'quantity' => $detail->qty,
                        'name' => mb_substr($itemName, 0, 50),
                    ];
                }

                \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
                \Midtrans\Config::$isProduction = false;
                \Midtrans\Config::$isSanitized = true;
                \Midtrans\Config::$is3ds = true;
                \Midtrans\Config::$overrideNotifUrl = rtrim(config('app.url'), '/') . '/midtrans/notification';

                $params = [
                    'transaction_details' => [
                        'order_id' => $order->midtrans_order_id,
                        'gross_amount' => $order->total,
                    ],
                    'item_details' => $itemDetails,
                    'customer_details' => [
                        'first_name' => Auth::user()->name,
                        'email' => Auth::user()->email,
                    ],
                ];

                $snapToken = \Midtrans\Snap::getSnapToken($params);
                $order->update(['snap_token' => $snapToken]);
            } catch (\Exception $e) {
                // [FIX #4] Jangan bocorkan error detail ke user
                Log::error('Payment re-generation error: ' . $e->getMessage());
                return redirect()->route('user.orders')->with('error', 'Gagal memuat pembayaran. Silakan coba lagi.');
            }
        } else {
            $snapToken = $order->snap_token;
        }

        return view('checkout.pay', compact('snapToken', 'order'));
    }

    public function failed(Request $request)
    {
        $order = Order::where('midtrans_order_id', $request->order_id)->firstOrFail();
        if ($order->user_id !== Auth::id()) abort(403);

        return view('checkout.status', [
            'order' => $order,
            'status' => 'failed',
            'title' => 'Pembayaran Gagal',
            'message' => 'Maaf, transaksi Anda gagal atau dibatalkan.'
        ]);
    }
}
