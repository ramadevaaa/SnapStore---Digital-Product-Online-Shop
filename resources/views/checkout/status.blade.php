@extends('layouts.store')

@section('title', $title . ' - SnapStore')

@section('content')
<div class="max-w-3xl mx-auto text-center mt-12 mb-20">
    @if($status === 'success')
        <div class="w-24 h-24 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-12 h-12 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
        </div>
    @elseif($status === 'pending')
        <div class="w-24 h-24 bg-yellow-50 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-12 h-12 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
    @else
        <div class="w-24 h-24 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-12 h-12 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </div>
    @endif
    
    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $title }}</h1>
    <p class="text-gray-600 mb-2">{{ $message }}</p>
    
    @if($status === 'success')
        <p class="text-sm text-primary font-medium mb-8">Anda akan otomatis diarahkan ke chat admin untuk aktivasi produk dalam <span id="countdown-timer" class="font-bold text-lg">15</span> detik...</p>
    @else
        <div class="mb-8"></div>
    @endif

    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-8 mb-8 inline-block text-left w-full max-w-md mx-auto">
        <div class="flex justify-between mb-3 text-sm">
            <span class="text-gray-500">Order ID</span>
            <span class="font-medium text-gray-900">{{ $order->midtrans_order_id }}</span>
        </div>
        <div class="flex justify-between mb-3 text-sm">
            <span class="text-gray-500">Status</span>
            <span class="font-medium text-gray-900 capitalize">{{ $order->status }}</span>
        </div>
        <hr class="my-4 border-gray-100">
        <div class="flex justify-between mb-4">
            <span class="text-gray-500">Total Tagihan</span>
            <span class="font-bold text-xl text-gray-900">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
        </div>
    </div>
    
    <div class="flex justify-center gap-4 mt-6">
        <a href="{{ route('home') }}" class="px-6 py-3 bg-gray-100 text-gray-700 font-semibold rounded-lg hover:bg-gray-200 transition-colors">
            Kembali ke Beranda
        </a>
        @if($status === 'success')
            <a href="{{ route('user.complaint.chat', $complaint_id) }}" class="px-6 py-3 bg-primary text-white font-semibold rounded-lg hover:bg-primary-600 transition-colors">
                Buka Chat Admin
            </a>
        @endif
    </div>
</div>

@if($status === 'success')
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var count = 15;
        var timer = setInterval(function() {
            count--;
            var el = document.getElementById('countdown-timer');
            if (el) el.innerText = count;
            if (count <= 0) {
                clearInterval(timer);
                window.location.href = "{{ route('user.complaint.chat', $complaint_id) }}";
            }
        }, 1000);
    });
</script>
@endpush
@endif
@endsection
