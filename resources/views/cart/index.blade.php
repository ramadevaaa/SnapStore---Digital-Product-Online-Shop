@extends('layouts.store')

@section('title', 'Keranjang Belanja - SnapStore')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Keranjang Belanja</h1>
</div>

@if($cartItems->isEmpty())
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-10 h-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
        </div>
        <h2 class="text-xl font-bold text-gray-900 mb-2">Keranjang Anda Kosong</h2>
        <p class="text-gray-500 mb-6">Yuk, cari produk digital menarik di katalog kami!</p>
        <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-6 py-3 bg-primary text-white font-semibold rounded-lg hover:bg-primary-600 transition-colors">
            Belanja Sekarang
        </a>
    </div>
@else
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Cart Items List -->
        <div class="w-full lg:w-2/3 space-y-4">
            @php $totalPrice = 0; @endphp
            @foreach($cartItems as $item)
                @php 
                    $itemPrice = $item->variant && $item->variant->price ? $item->variant->price : $item->product->price;
                    $subtotal = $item->qty * $itemPrice;
                    $totalPrice += $subtotal;
                @endphp
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6 flex flex-col sm:flex-row gap-4 sm:items-center">
                    <!-- Image -->
                    <div class="w-full sm:w-24 h-24 bg-slate-50 rounded-lg flex-shrink-0 flex items-center justify-center overflow-hidden border border-gray-100 p-1">
                        @if($item->product->image)
                            <img src="{{ asset($item->product->image) }}" class="w-full h-full object-contain rounded">
                        @else
                            <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        @endif
                    </div>
                    
                    <!-- Details -->
                    <div class="flex-grow">
                        <a href="{{ route('products.show', $item->product_id) }}" class="text-base font-semibold text-gray-900 hover:text-primary transition-colors line-clamp-2 mb-1">
                            {{ $item->product->name }}
                        </a>
                        @if($item->variant)
                            <p class="text-xs text-gray-500 mb-2">Varian: {{ $item->variant->name }}</p>
                        @endif
                        <p class="text-lg font-bold text-gray-900 mb-2 sm:mb-0">Rp {{ number_format($itemPrice, 0, ',', '.') }}</p>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-between sm:flex-col sm:items-end gap-2 sm:min-w-[120px]">
                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center border border-gray-200 rounded-lg overflow-hidden">
                            @csrf
                            @method('PUT')
                            <input type="number" name="qty" value="{{ $item->qty }}" min="1" max="{{ $item->product->stock }}" onchange="this.form.submit()" class="w-16 h-8 text-center border-0 focus:ring-0 text-sm p-0">
                        </form>
                        
                        <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-red-500 hover:text-red-700 font-medium flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Summary Sidebar -->
        <div class="w-full lg:w-1/3">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sticky top-24">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Ringkasan Belanja</h3>
                
                <div class="space-y-3 mb-6">
                    <div class="flex justify-between text-gray-600 text-sm">
                        <span>Total Harga ({{ $cartItems->sum('qty') }} barang)</span>
                        <span>Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600 text-sm">
                        <span>Diskon Pembelian</span>
                        <span>-</span>
                    </div>
                    <div class="flex justify-between text-gray-600 text-sm border-b border-gray-100 pb-3">
                        <span>Biaya Transaksi</span>
                        <span class="text-green-600 font-medium">Gratis</span>
                    </div>
                    <div class="flex justify-between items-center pt-2">
                        <span class="text-base font-bold text-gray-900">Total Tagihan</span>
                        <span class="text-xl font-bold text-primary">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                    </div>
                </div>

                <a href="{{ route('checkout.index') }}" class="w-full flex justify-center items-center px-4 py-3 bg-primary text-white font-bold rounded-lg hover:bg-primary-600 transition-colors shadow-sm">
                    Beli ({{ $cartItems->sum('qty') }})
                </a>
                <p class="text-xs text-gray-500 text-center mt-3 flex items-center justify-center gap-1">
                    <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                    Aman dengan Midtrans Snap
                </p>
            </div>
        </div>
    </div>
@endif
@endsection
