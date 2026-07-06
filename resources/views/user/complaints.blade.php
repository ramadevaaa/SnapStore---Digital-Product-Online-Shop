@extends('layouts.profile')

@section('title', 'Komplain Saya')

@section('profile_content')
<div class="bg-white border border-gray-100 shadow-sm rounded-xl p-6">
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Komplain Saya</h1>
        @if(!$orders->isEmpty())
            <button type="button" onclick="openComplaintModal()" class="px-4 py-2 bg-red-600 text-white font-bold rounded-lg hover:bg-red-700 transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                Ajukan Komplain Baru
            </button>
        @endif
    </div>

    @if($complaints->isEmpty())
        <div class="text-center py-12">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <p class="text-gray-500 mb-4">Anda belum pernah mengajukan komplain.</p>
            @if(!$orders->isEmpty())
                <button type="button" onclick="openComplaintModal()" class="px-6 py-2 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 transition-colors">Buat Komplain Pertama</button>
            @else
                <p class="text-xs text-gray-400">Komplain hanya dapat diajukan untuk pesanan yang telah selesai dibayar.</p>
            @endif
        </div>
    @else
        <div class="space-y-6">
            @foreach($complaints as $complaint)
                <div class="border border-gray-200 rounded-lg overflow-hidden">
                    <!-- Header Kartu -->
                    <div class="bg-gray-50 px-4 py-3 border-b border-gray-200 flex flex-wrap justify-between items-center gap-4">
                        <div class="flex items-center gap-4 text-sm">
                            <span class="font-bold text-gray-900">{{ $complaint->created_at->format('d M Y') }}</span>
                            <span class="text-gray-400">|</span>
                            <span class="text-gray-600">Order ID: <span class="font-medium text-gray-900">{{ $complaint->order->midtrans_order_id }}</span></span>
                        </div>
                        <div>
                            @if($complaint->status == 'pending')
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-700 text-xs font-bold rounded-full">Menunggu Respon</span>
                            @elseif($complaint->status == 'resolved')
                                <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">Selesai</span>
                            @else
                                <span class="px-3 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-full">Ditolak</span>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Isi Kartu -->
                    <div class="p-4">
                        <!-- Detail Keluhan -->
                        <div class="mb-4 pb-3 border-b border-gray-100">
                            <span class="text-[10px] font-bold text-red-700 tracking-wider uppercase block mb-1">Keluhan Anda</span>
                            <h3 class="font-bold text-gray-900 text-sm mb-1">Alasan: {{ $complaint->reason }}</h3>
                            @if($complaint->details)
                                <p class="text-xs text-gray-600 mt-1 whitespace-pre-line bg-gray-50 p-2.5 rounded border border-gray-100">"{{ $complaint->details }}"</p>
                            @endif
                        </div>

                        <!-- Daftar Produk dalam Pesanan -->
                        @foreach($complaint->order->details as $detail)
                            <div class="flex items-start gap-4 {{ !$loop->last ? 'mb-4 pb-4 border-b border-gray-100' : '' }}">
                                <div class="w-12 h-12 bg-slate-50 rounded-lg overflow-hidden flex-shrink-0 border border-gray-100 p-1 flex items-center justify-center">
                                    @if($detail->product->image)
                                        <img src="{{ asset($detail->product->image) }}" class="w-full h-full object-contain rounded">
                                    @endif
                                </div>
                                <div class="flex-grow">
                                    <h4 class="font-bold text-xs text-gray-900 line-clamp-1">{{ $detail->product->name }}</h4>
                                    @if($detail->variant)
                                        <p class="text-[10px] text-gray-500">Varian: {{ $detail->variant->name }}</p>
                                    @endif
                                    <p class="text-[10px] text-gray-600">{{ $detail->qty }} x Rp {{ number_format($detail->price, 0, ',', '.') }}</p>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <div class="font-bold text-xs text-gray-900">Rp {{ number_format($detail->price * $detail->qty, 0, ',', '.') }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Footer Kartu -->
                    <div class="bg-gray-50 px-4 py-3 border-t border-gray-200 flex justify-between items-center">
                        <div class="text-xs">
                            <span class="text-gray-500">Total Belanja:</span>
                            <span class="font-bold text-sm text-gray-900 ml-2">Rp {{ number_format($complaint->order->total, 0, ',', '.') }}</span>
                        </div>
                        
                        <a href="{{ route('user.complaint.chat', $complaint->id) }}" class="text-sm px-4 py-2 bg-primary text-white font-bold rounded-lg hover:bg-primary-600 transition-colors flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                            Buka Chat
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Modal Komplain Baru -->
@if(!$orders->isEmpty())
<div id="complaint-modal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6 transform transition-all">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Ajukan Komplain</h3>
        <p class="text-sm text-gray-500 mb-4">Silakan isi form berikut untuk mengajukan keluhan terkait pesanan Anda.</p>
        <form id="complaint-form" method="POST" action="{{ route('user.complaints.store_from_page') }}">
            @csrf
            
            <!-- Pilih Pesanan -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Pesanan</label>
                <select name="order_id" class="w-full border-gray-300 rounded-lg focus:ring-primary focus:border-primary text-sm" required>
                    <option value="">Pilih Order ID</option>
                    @foreach($orders as $order)
                        @php
                            $hasComp = $order->complaints->where('reason', '!=', 'Aktivasi Produk')->first();
                        @endphp
                        @if(!$hasComp)
                            <option value="{{ $order->id }}">
                                {{ $order->midtrans_order_id }} (Rp {{ number_format($order->total, 0, ',', '.') }} - {{ $order->created_at->format('d M Y') }})
                            </option>
                        @endif
                    @endforeach
                </select>
            </div>

            <!-- Alasan Komplain -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Alasan Komplain</label>
                <select name="reason" class="w-full border-gray-300 rounded-lg focus:ring-primary focus:border-primary text-sm" required>
                    <option value="">Pilih Alasan</option>
                    <option value="Produk tidak sesuai deskripsi">Produk tidak sesuai deskripsi</option>
                    <option value="Kode voucher tidak valid">Kode voucher tidak valid</option>
                    <option value="Kesulitan aktivasi">Kesulitan aktivasi</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <!-- Detail Keluhan -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Detail (Opsional)</label>
                <textarea name="details" rows="3" class="w-full border-gray-300 rounded-lg focus:ring-primary focus:border-primary text-sm" placeholder="Jelaskan masalah Anda secara lebih detail..." required></textarea>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" onclick="closeComplaintModal()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg font-bold hover:bg-red-700">Kirim Komplain</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    function openComplaintModal() {
        var modal = document.getElementById('complaint-modal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeComplaintModal() {
        var modal = document.getElementById('complaint-modal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }
</script>
@endpush
