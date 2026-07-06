<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class TestPaymentController extends Controller
{
    public function index()
    {
        return view('test-payment');
    }

    public function charge(Request $request)
    {
        // Set your Merchant Server Key
        Config::$serverKey = config('services.midtrans.server_key');
        // Set to Development/Sandbox Environment (default). Set to true for Production Environment (accept real transaction).
        Config::$isProduction = config('services.midtrans.is_production');
        // Set sanitization on (default)
        Config::$isSanitized = true;
        // Set 3DS transaction for credit card to true
        Config::$is3ds = true;

        $params = array(
            'transaction_details' => array(
                'order_id' => 'TEST-' . time(),
                'gross_amount' => 10000,
            ),
            'customer_details' => array(
                'first_name' => 'Budi',
                'last_name' => 'Pratama',
                'email' => 'budi.pra@example.com',
                'phone' => '08111222333',
            ),
        );

        try {
            $snapToken = Snap::getSnapToken($params);
            return response()->json(['snap_token' => $snapToken]);
        } catch (\Exception $e) {
            Log::error('Test payment error: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal membuat transaksi. Silakan coba lagi.'], 500);
        }
    }

    public function notification(Request $request)
    {
        try {
            Config::$serverKey = config('services.midtrans.server_key');
            Config::$isProduction = config('services.midtrans.is_production');
            
            $notif = new Notification();

            $transactionStatus = $notif->transaction_status;
            $orderId = $notif->order_id;
            
            Log::info("Notifikasi masuk: order_id={$orderId}, status={$transactionStatus}");
            
            return response()->json(['status' => 'ok', 'message' => 'Notification processed successfully']);
        } catch (\Exception $e) {
            Log::error("Error processing test notification: " . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Internal server error'], 500);
        }
    }
}
