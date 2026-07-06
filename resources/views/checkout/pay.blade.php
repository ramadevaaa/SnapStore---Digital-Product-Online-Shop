@extends('layouts.store')

@section('title', 'Pembayaran - SnapStore')

@section('content')
<div class="max-w-3xl mx-auto text-center mt-12 mb-20">
    <div class="w-24 h-24 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-6">
        <svg class="w-12 h-12 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
        </svg>
    </div>
    
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Selesaikan Pembayaran Anda</h1>
    <p class="text-gray-600 mb-8">Order ID: <span class="font-semibold">{{ $order->midtrans_order_id }}</span></p>

    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-8 mb-8 inline-block text-left w-full max-w-md mx-auto">
        <div class="flex justify-between mb-4">
            <span class="text-gray-500">Total Tagihan</span>
            <span class="font-bold text-xl text-gray-900">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
        </div>
        <hr class="mb-6 border-gray-100">
        <button id="pay-button" class="w-full py-4 bg-primary text-white font-bold rounded-lg hover:bg-primary-600 transition-colors shadow-sm text-lg flex justify-center items-center gap-2">
            Pilih Metode Pembayaran
        </button>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('pay-button').addEventListener('click', function() {
            snap.pay('{{ $snapToken }}', {
                onSuccess: function(result) {
                    window.location.href = '/payment/success?order_id=' + result.order_id;
                },
                onPending: function(result) {
                    window.location.href = '/payment/pending?order_id=' + result.order_id;
                },
                onError: function(result) {
                    window.location.href = '/payment/failed?order_id=' + result.order_id;
                },
                onClose: function() {
                    alert('Anda menutup popup tanpa menyelesaikan pembayaran.');
                }
            });
        });
    });
</script>
@endpush
