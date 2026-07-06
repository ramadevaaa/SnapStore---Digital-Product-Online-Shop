@extends('layouts.profile')

@section('title', 'Pesanan Saya')

@section('profile_content')
<div class="bg-white border border-gray-100 shadow-sm rounded-xl p-6">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Pesanan Saya</h1>

    @if($orders->isEmpty())
        <div class="text-center py-12">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
            <p class="text-gray-500 mb-4">Anda belum pernah melakukan pesanan.</p>
            <a href="{{ route('home') }}" class="inline-block px-6 py-2 bg-primary text-white font-semibold rounded-lg hover:bg-primary-600 transition-colors">Belanja Sekarang</a>
        </div>
    @else
        <div class="space-y-6">
            @foreach($orders as $order)
                <div class="border border-gray-200 rounded-lg overflow-hidden">
                    <div class="bg-gray-50 px-4 py-3 border-b border-gray-200 flex flex-wrap justify-between items-center gap-4">
                        <div class="flex items-center gap-4 text-sm">
                            <span class="font-bold text-gray-900">{{ $order->created_at->format('d M Y') }}</span>
                            <span class="text-gray-400">|</span>
                            <span class="text-gray-600">Order ID: <span class="font-medium text-gray-900">{{ $order->midtrans_order_id }}</span></span>
                        </div>
                        <div>
                            @if($order->status === 'settlement' || $order->status === 'capture')
                                <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">Selesai</span>
                            @elseif($order->status === 'pending')
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-700 text-xs font-bold rounded-full">Menunggu Pembayaran</span>
                            @else
                                <span class="px-3 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-full">Dibatalkan</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="p-4">
                        @foreach($order->details as $detail)
                            <div class="flex items-start gap-4 mb-4 pb-4 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                                <div class="w-16 h-16 bg-slate-50 rounded-lg overflow-hidden flex-shrink-0 border border-gray-100 p-1 flex items-center justify-center">
                                    @if($detail->product->image)
                                        <img src="{{ asset($detail->product->image) }}" class="w-full h-full object-contain rounded">
                                    @endif
                                </div>
                                <div class="flex-grow">
                                    <h3 class="font-bold text-gray-900 line-clamp-1">{{ $detail->product->name }}</h3>
                                    @if($detail->variant)
                                        <p class="text-xs text-gray-500 mb-1">Varian: {{ $detail->variant->name }}</p>
                                    @endif
                                    <p class="text-sm text-gray-600">{{ $detail->qty }} x Rp {{ number_format($detail->price, 0, ',', '.') }}</p>
                                </div>
                                <div class="text-right flex-shrink-0 flex flex-col items-end gap-2">
                                    <div class="font-bold text-gray-900">Rp {{ number_format($detail->price * $detail->qty, 0, ',', '.') }}</div>
                                    
                                    <!-- Jika sukses, bisa review produk ini -->
                                    @if(in_array($order->status, ['settlement', 'capture']))
                                        @php
                                            $hasReviewed = $order->reviews->where('product_id', $detail->product_id)->first();
                                        @endphp
                                        @if($hasReviewed)
                                            <span class="text-xs text-primary font-medium flex items-center gap-1">
                                                <svg class="w-3 h-3 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                                Diulas ({{ $hasReviewed->rating }}/5)
                                            </span>
                                        @else
                                            <button type="button" onclick="openReviewModal('{{ $order->id }}', '{{ $detail->product_id }}', '{{ addslashes($detail->product->name) }}')" class="text-xs px-3 py-1 border border-primary text-primary rounded hover:bg-green-50 transition-colors">Beri Ulasan</button>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="bg-gray-50 px-4 py-3 border-t border-gray-200 flex justify-between items-center">
                        <div class="text-sm">
                            <span class="text-gray-500">Total Belanja:</span>
                            <span class="font-bold text-lg text-gray-900 ml-2">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        </div>
                        
                        <!-- Aksi Order Level -->
                        @if(in_array($order->status, ['settlement', 'capture']))
                            @php
                                $activationChat = $order->complaints->where('reason', 'Aktivasi Produk')->first();
                            @endphp
                            @if($activationChat)
                                <div class="text-sm font-medium flex items-center gap-3">
                                    <div>
                                        <span class="text-gray-500">Status Aktivasi: </span>
                                        @if($activationChat->status == 'pending')
                                            <span class="text-yellow-600">Menunggu Respon</span>
                                        @elseif($activationChat->status == 'resolved')
                                            <span class="text-green-600">Selesai</span>
                                        @else
                                            <span class="text-red-600">Ditolak</span>
                                        @endif
                                    </div>
                                    <div class="h-4 w-px bg-gray-300"></div>
                                    <a href="{{ route('user.complaint.chat', $activationChat->id) }}" class="text-primary hover:text-primary-600 hover:underline flex items-center gap-1 font-bold">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                                        Chat Admin
                                    </a>
                                </div>
                            @else
                                <a href="{{ route('user.orders.chat_admin', $order->id) }}" class="text-sm px-4 py-2 bg-primary text-white font-bold rounded-lg hover:bg-primary-600 transition-colors">
                                    Chat Admin untuk Aktivasi
                                </a>
                            @endif
                        @elseif($order->status === 'pending')
                            <button type="button" onclick="window.location.href='{{ route('payment.pay', ['order_id' => $order->midtrans_order_id]) }}'" class="text-sm px-4 py-2 bg-primary text-white font-bold rounded-lg hover:bg-primary-600 transition-colors">
                                Bayar Sekarang
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Modal Ulasan -->
<div id="review-modal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6 transform transition-all">
        <h3 class="text-lg font-bold text-gray-900 mb-4" id="review-modal-title">Beri Ulasan</h3>
        <form id="review-form" method="POST" action="">
            @csrf
            <input type="hidden" name="product_id" id="review-product-id">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Rating</label>
                <div class="flex items-center gap-2" id="star-rating">
                    @for($i=1; $i<=5; $i++)
                        <svg class="w-8 h-8 text-gray-300 cursor-pointer star-icon" data-rating="{{ $i }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                <input type="hidden" name="rating" id="review-rating-input" value="0" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Komentar (Opsional)</label>
                <textarea name="comment" rows="3" class="w-full border-gray-300 rounded-lg focus:ring-primary focus:border-primary text-sm" placeholder="Bagaimana pengalaman Anda?"></textarea>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" onclick="closeReviewModal()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg font-bold hover:bg-primary-600">Kirim Ulasan</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function openReviewModal(orderId, productId, productName) {
        document.getElementById('review-modal-title').innerText = 'Ulas: ' + productName;
        document.getElementById('review-product-id').value = productId;
        document.getElementById('review-form').action = '/user/orders/' + orderId + '/review';
        
        // Reset stars
        document.querySelectorAll('.star-icon').forEach(function(star) {
            star.classList.remove('text-yellow-400');
            star.classList.add('text-gray-300');
        });
        document.getElementById('review-rating-input').value = '0';

        document.getElementById('review-modal').classList.remove('hidden');
        document.getElementById('review-modal').classList.add('flex');
    }

    function closeReviewModal() {
        document.getElementById('review-modal').classList.add('hidden');
        document.getElementById('review-modal').classList.remove('flex');
    }

    // Star rating logic
    document.querySelectorAll('.star-icon').forEach(function(star) {
        star.addEventListener('click', function() {
            var rating = parseInt(this.getAttribute('data-rating'));
            document.getElementById('review-rating-input').value = rating;
            
            document.querySelectorAll('.star-icon').forEach(function(s) {
                if (parseInt(s.getAttribute('data-rating')) <= rating) {
                    s.classList.remove('text-gray-300');
                    s.classList.add('text-yellow-400');
                } else {
                    s.classList.add('text-gray-300');
                    s.classList.remove('text-yellow-400');
                }
            });
        });
        
        // Hover effects (optional, keeping it simple with click for now)
    });
</script>
@endpush
