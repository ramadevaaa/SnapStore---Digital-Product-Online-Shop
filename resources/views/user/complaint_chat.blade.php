@extends('layouts.profile')

@section('title', $complaint->reason === 'Aktivasi Produk' ? 'Chat Admin' : 'Chat Komplain')

@section('profile_content')
<div class="bg-white border border-gray-100 shadow-sm rounded-xl p-0 flex flex-col h-[600px] max-h-screen">
    <!-- Header -->
    <div class="p-4 border-b border-gray-100 bg-gray-50 rounded-t-xl flex justify-between items-center">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('user.orders') }}" class="text-gray-500 hover:text-primary mr-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                </a>
                <h1 class="text-lg font-bold text-gray-900">{{ $complaint->reason === 'Aktivasi Produk' ? 'Chat Admin' : 'Chat Komplain' }}</h1>
                @if($complaint->status == 'pending')
                    <span class="px-2 py-0.5 bg-yellow-100 text-yellow-700 text-xs font-bold rounded-full">Menunggu Respon</span>
                @elseif($complaint->status == 'resolved')
                    <span class="px-2 py-0.5 bg-green-100 text-green-700 text-xs font-bold rounded-full">Selesai</span>
                @else
                    <span class="px-2 py-0.5 bg-red-100 text-red-700 text-xs font-bold rounded-full">Ditolak</span>
                @endif
            </div>
            <p class="text-xs text-gray-500 ml-9">Order ID: {{ $complaint->order->midtrans_order_id }} | Alasan: <span class="font-medium text-gray-900">{{ $complaint->reason }}</span></p>
        </div>
    </div>

    <!-- Product Preview Card (Shopee Style) -->
    <div class="px-4 py-3 border-b border-gray-100 bg-emerald-50/30 flex flex-col gap-2">
        <span class="text-[10px] font-bold text-emerald-800 tracking-wider uppercase">Produk Terkait</span>
        @foreach($complaint->order->details as $detail)
            <div class="flex items-center gap-3 bg-white p-2.5 rounded-lg border border-emerald-100/70 shadow-sm">
                <div class="w-12 h-12 bg-gray-50 border border-gray-100 rounded p-1 flex-shrink-0 flex items-center justify-center">
                    @if($detail->product->image)
                        <img src="{{ asset($detail->product->image) }}" class="max-w-full max-h-full object-contain rounded">
                    @endif
                </div>
                <div class="flex-grow min-w-0">
                    <h4 class="text-xs font-bold text-gray-900 truncate">{{ $detail->product->name }}</h4>
                    @if($detail->variant)
                        <p class="text-[10px] text-gray-500">Varian: {{ $detail->variant->name }}</p>
                    @endif
                    <p class="text-[10px] text-gray-400 font-mono">ID: {{ $detail->product->id }} | Qty: {{ $detail->qty }}</p>
                </div>
                <div class="text-right">
                    <span class="text-xs font-bold text-gray-900">Rp {{ number_format($detail->price * $detail->qty, 0, ',', '.') }}</span>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Chat Messages -->
    <div class="flex-grow p-4 overflow-y-auto bg-slate-50 flex flex-col gap-4" id="chat-container">
        <!-- Initial Complaint Message (System Generated) -->
        <div class="flex justify-start">
            <div class="max-w-[80%] md:max-w-[60%]">
                <div class="bg-white border border-gray-200 p-3 rounded-2xl rounded-tl-none shadow-sm text-sm text-gray-800">
                    <p class="font-bold text-primary mb-1">{{ $complaint->reason === 'Aktivasi Produk' ? 'Info Aktivasi (Otomatis)' : 'Info Komplain (Otomatis)' }}</p>
                    <p><span class="font-medium">Alasan:</span> {{ $complaint->reason }}</p>
                    @if($complaint->details)
                        <p class="mt-1 whitespace-pre-line">{{ $complaint->details }}</p>
                    @endif
                </div>
                <div class="text-xs text-gray-400 mt-1 ml-1">{{ $complaint->created_at->format('d M Y, H:i') }}</div>
            </div>
        </div>

        @foreach($complaint->messages as $msg)
            @if($msg->sender_type == 'user')
                <!-- User Message -->
                <div class="flex justify-end">
                    <div class="max-w-[80%] md:max-w-[60%]">
                        <div class="bg-primary text-white p-3 rounded-2xl rounded-tr-none shadow-sm text-sm whitespace-pre-line">
                            {{ $msg->message }}
                        </div>
                        <div class="text-xs text-gray-400 mt-1 mr-1 text-right">{{ $msg->created_at->format('d M Y, H:i') }}</div>
                    </div>
                </div>
            @else
                <!-- Admin Message -->
                <div class="flex justify-start">
                    <div class="max-w-[80%] md:max-w-[60%]">
                        <div class="bg-white border border-gray-200 p-3 rounded-2xl rounded-tl-none shadow-sm text-sm text-gray-800 whitespace-pre-line">
                            <p class="font-bold text-gray-900 mb-1 text-xs">Admin</p>
                            {{ $msg->message }}
                        </div>
                        <div class="text-xs text-gray-400 mt-1 ml-1">{{ $msg->created_at->format('d M Y, H:i') }}</div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>

    <!-- Input Area -->
    @if($complaint->status == 'pending')
    <div class="p-4 border-t border-gray-100 bg-white rounded-b-xl">
        <form action="{{ route('user.complaint.message.store', $complaint->id) }}" method="POST" class="flex gap-2">
            @csrf
            <input type="text" name="message" class="flex-grow border-gray-300 rounded-lg focus:ring-primary focus:border-primary text-sm" placeholder="Ketik pesan Anda di sini..." required autocomplete="off">
            <button type="submit" class="px-6 py-2 bg-primary text-white font-bold rounded-lg hover:bg-primary-600 transition-colors flex items-center gap-2">
                <span>Kirim</span>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" /></svg>
            </button>
        </form>
    </div>
    @else
    <div class="p-4 border-t border-gray-100 bg-gray-50 rounded-b-xl text-center">
        <p class="text-sm text-gray-500">Komplain ini sudah ditutup. Anda tidak dapat mengirim pesan lagi.</p>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    // Auto-scroll to bottom of chat
    document.addEventListener('DOMContentLoaded', function() {
        var chatContainer = document.getElementById('chat-container');
        chatContainer.scrollTop = chatContainer.scrollHeight;
    });
</script>
@endpush
