@extends('layouts.store')

@section('title', 'Checkout - SnapStore')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Checkout</h1>
</div>

<div class="flex flex-col lg:flex-row gap-8">
    <!-- Items List -->
    <div class="w-full lg:w-2/3 space-y-4">
        <h2 class="text-lg font-bold text-gray-900 mb-2">Barang yang Dibeli</h2>
        @php $totalPrice = 0; @endphp
        @foreach($cartItems as $item)
            @php 
                $itemPrice = $item->variant && $item->variant->price ? $item->variant->price : $item->product->price;
                $subtotal = $item->qty * $itemPrice;
                $totalPrice += $subtotal;
            @endphp
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex gap-4">
                <div class="w-20 h-20 bg-slate-50 rounded-lg flex-shrink-0 border border-gray-100 overflow-hidden p-1 flex items-center justify-center">
                    @if($item->product->image)
                        <img src="{{ asset($item->product->image) }}" class="w-full h-full object-contain rounded">
                    @endif
                </div>
                <div class="flex-grow">
                    <p class="font-semibold text-gray-900 line-clamp-1">{{ $item->product->name }}</p>
                    @if($item->variant)
                        <p class="text-xs text-gray-500">Varian: {{ $item->variant->name }}</p>
                    @endif
                    <p class="text-sm text-gray-600 mt-2">{{ $item->qty }} x Rp {{ number_format($itemPrice, 0, ',', '.') }}</p>
                </div>
                <div class="font-bold text-gray-900 text-right min-w-[100px]">
                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                </div>
            </div>
        @endforeach
    </div>

    <!-- Summary -->
    <div class="w-full lg:w-1/3">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sticky top-24">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Ringkasan Belanja</h3>
            
            <div class="space-y-3 mb-6 border-b border-gray-100 pb-4">
                <div class="flex justify-between text-gray-600 text-sm">
                    <span>Total Harga ({{ $cartItems->sum('qty') }} barang)</span>
                    <span>Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-gray-600 text-sm">
                    <span>Biaya Transaksi</span>
                    <span class="text-green-600 font-medium">Gratis</span>
                </div>
            </div>
            
            <div class="flex justify-between items-center mb-6">
                <span class="text-base font-bold text-gray-900">Total Tagihan</span>
                <span class="text-xl font-bold text-primary">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
            </div>

            <form action="{{ route('checkout.process') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-3 bg-primary text-white font-bold rounded-lg hover:bg-primary-600 transition-colors shadow-sm text-center">
                    Bayar Sekarang
                </button>
            </form>
            
            <p class="text-xs text-gray-500 text-center mt-3">Dengan melanjutkan, Anda menyetujui S&K yang berlaku.</p>
        </div>
    </div>
</div>
@endsection
