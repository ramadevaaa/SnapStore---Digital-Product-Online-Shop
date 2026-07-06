@extends('layouts.admin')

@section('title', 'Manajemen Obrolan & Keluhan - SnapStore')
@section('page_title', 'Obrolan & Keluhan')

@section('content')
<div class="bg-white border border-gray-200 rounded-xl shadow-sm flex h-[calc(100vh-8rem)] min-h-[600px] overflow-hidden">
    
    <!-- Left Sidebar: Chat List -->
    <div class="w-80 border-r border-gray-200 flex flex-col flex-shrink-0">
        <!-- Tabs -->
        <div class="flex border-b border-gray-200 bg-gray-50 flex-shrink-0">
            <a href="{{ route('admin.chats.index', ['tab' => 'activation']) }}" class="flex-1 text-center py-3 text-xs font-bold uppercase tracking-wider border-b-2 {{ $activeTab === 'activation' ? 'border-primary text-primary bg-white' : 'border-transparent text-gray-500 hover:text-gray-900' }}">
                Aktivasi
                @php
                    $pendingActCount = \App\Models\Complaint::where('status', 'pending')->where('reason', 'Aktivasi Produk')->count();
                @endphp
                @if($pendingActCount > 0)
                    <span class="ml-1 px-1.5 py-0.5 text-[10px] bg-primary text-white rounded-full font-sans">{{ $pendingActCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.chats.index', ['tab' => 'complaint']) }}" class="flex-1 text-center py-3 text-xs font-bold uppercase tracking-wider border-b-2 {{ $activeTab === 'complaint' ? 'border-transparent text-gray-500 hover:text-gray-900' : 'border-b-2 border-primary text-primary bg-white' }} {{ $activeTab === 'complaint' ? 'border-primary text-primary bg-white' : 'border-transparent text-gray-500 hover:text-gray-900' }}">
                Komplain
                @php
                    $pendingCompCount = \App\Models\Complaint::where('status', 'pending')->where('reason', '!=', 'Aktivasi Produk')->count();
                @endphp
                @if($pendingCompCount > 0)
                    <span class="ml-1 px-1.5 py-0.5 text-[10px] bg-red-500 text-white rounded-full font-sans">{{ $pendingCompCount }}</span>
                @endif
            </a>
        </div>

        <!-- Search Chat (optional) -->
        <div class="p-3 border-b border-gray-100 bg-gray-50/50 flex-shrink-0">
            <input type="text" id="chatSearch" placeholder="Cari ID Pesanan / Pelanggan..." class="w-full text-xs border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
        </div>

        <!-- Chat Items list -->
        <div class="flex-grow overflow-y-auto divide-y divide-gray-100" id="chatListContainer">
            @forelse($chats as $chat)
                <a href="{{ route('admin.chats.index', ['tab' => $activeTab, 'chat_id' => $chat->id]) }}" 
                   class="block p-4 transition-colors hover:bg-slate-50 {{ $selectedChat && $selectedChat->id == $chat->id ? 'bg-emerald-50/40 border-l-4 border-primary' : '' }} chat-item-card"
                   data-name="{{ strtolower($chat->user->name) }}"
                   data-order-id="{{ strtolower($chat->order->midtrans_order_id) }}">
                    <div class="flex justify-between items-start mb-1">
                        <span class="text-sm font-bold text-gray-900 truncate max-w-[150px]">{{ $chat->user->name }}</span>
                        <span class="text-[9px] text-gray-400 flex-shrink-0">{{ $chat->created_at->format('d M, H:i') }}</span>
                    </div>
                    <p class="text-[10px] font-semibold text-gray-500 truncate mb-1">Order ID: {{ $chat->order->midtrans_order_id }}</p>
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] text-gray-400 font-medium truncate max-w-[140px]">{{ $chat->reason }}</span>
                        @if($chat->status === 'pending')
                            <span class="px-2 py-0.5 bg-yellow-100 text-yellow-700 text-[9px] font-bold rounded-full">Pending</span>
                        @elseif($chat->status === 'resolved')
                            <span class="px-2 py-0.5 bg-green-100 text-green-700 text-[9px] font-bold rounded-full">Selesai</span>
                        @else
                            <span class="px-2 py-0.5 bg-red-100 text-red-700 text-[9px] font-bold rounded-full">Ditolak</span>
                        @endif
                    </div>
                </a>
            @empty
                <div class="p-8 text-center text-xs text-gray-400">Belum ada obrolan di tab ini.</div>
            @endforelse
        </div>
    </div>

    <!-- Center: Chat Conversation -->
    @if($selectedChat)
    <div class="flex-grow flex flex-col min-w-0 bg-slate-50">
        <!-- Header -->
        <div class="p-4 border-b border-gray-200 bg-white flex justify-between items-center flex-shrink-0">
            <div>
                <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                    {{ $selectedChat->user->name }}
                    @if($selectedChat->status === 'pending')
                        <span class="px-2 py-0.5 bg-yellow-100 text-yellow-700 text-[10px] font-bold rounded-full">Butuh Respon</span>
                    @elseif($selectedChat->status === 'resolved')
                        <span class="px-2 py-0.5 bg-green-100 text-green-700 text-[10px] font-bold rounded-full">Selesai</span>
                    @else
                        <span class="px-2 py-0.5 bg-red-100 text-red-700 text-[10px] font-bold rounded-full">Ditolak</span>
                    @endif
                </h3>
                <p class="text-[10px] text-gray-400 mt-0.5">Subjek: <span class="font-semibold text-gray-600">{{ $selectedChat->reason }}</span> | Pesanan: <span class="font-mono text-gray-600">{{ $selectedChat->order->midtrans_order_id }}</span></p>
            </div>
        </div>

        <!-- Shopee-style Product Reference Widget -->
        <div class="px-4 py-2 bg-emerald-50/40 border-b border-gray-100 flex-shrink-0 flex flex-col gap-1">
            <span class="text-[9px] font-bold text-emerald-800 tracking-wider uppercase block">Referensi Produk Pesanan</span>
            @foreach($selectedChat->order->details as $detail)
                <div class="flex items-center gap-3 bg-white p-2 rounded-lg border border-emerald-100/60 shadow-sm">
                    <div class="w-10 h-10 bg-gray-50 border border-gray-100 rounded p-1 flex-shrink-0 flex items-center justify-center">
                        @if($detail->product->image)
                            <img src="{{ asset($detail->product->image) }}" class="max-w-full max-h-full object-contain rounded">
                        @else
                            <div class="w-full h-full bg-gray-100 text-[8px] flex items-center justify-center text-gray-400">No Image</div>
                        @endif
                    </div>
                    <div class="flex-grow min-w-0">
                        <h4 class="text-xs font-bold text-gray-900 truncate">{{ $detail->product->name }}</h4>
                        @if($detail->variant)
                            <p class="text-[9px] text-gray-500">Varian: {{ $detail->variant->name }}</p>
                        @endif
                        <p class="text-[9px] text-gray-400 font-mono">ID: {{ $detail->product->id }} | Qty: {{ $detail->qty }}</p>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <span class="text-xs font-bold text-gray-900">Rp {{ number_format($detail->price * $detail->qty, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Chat Messages -->
        <div class="flex-grow p-4 overflow-y-auto flex flex-col gap-4" id="adminChatContainer">
            <!-- Initial complaint details -->
            <div class="flex justify-start">
                <div class="max-w-[80%] bg-white border border-gray-200 p-4 rounded-2xl rounded-tl-none shadow-sm text-sm text-gray-800">
                    <p class="font-bold text-primary mb-1">Informasi Awal (System Generated)</p>
                    <p class="mb-1"><span class="font-semibold">Subjek:</span> {{ $selectedChat->reason }}</p>
                    @if($selectedChat->details)
                        <p class="whitespace-pre-line border-t border-gray-50 pt-1 mt-1 text-gray-600">{{ $selectedChat->details }}</p>
                    @endif
                </div>
            </div>

            @foreach($selectedChat->messages as $msg)
                @if($msg->sender_type === 'admin')
                    <!-- Admin Message (on the right) -->
                    <div class="flex justify-end">
                        <div class="max-w-[80%] bg-primary text-white p-3.5 rounded-2xl rounded-tr-none shadow-sm text-sm whitespace-pre-line">
                            {{ $msg->message }}
                            <div class="text-[8px] text-emerald-100 text-right mt-1.5">{{ $msg->created_at->format('d M H:i') }}</div>
                        </div>
                    </div>
                @else
                    <!-- Customer Message (on the left) -->
                    <div class="flex justify-start">
                        <div class="max-w-[80%] bg-white border border-gray-200 p-3.5 rounded-2xl rounded-tl-none shadow-sm text-sm text-gray-800 whitespace-pre-line">
                            <span class="font-bold text-slate-800 block text-[10px] mb-0.5">Customer</span>
                            {{ $msg->message }}
                            <div class="text-[8px] text-gray-400 mt-1.5">{{ $msg->created_at->format('d M H:i') }}</div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        <!-- Quick Replies Panel -->
        @php
            $replies = $selectedChat->reason === 'Aktivasi Produk' ? $quickReplies['Aktivasi Produk'] : $quickReplies['Komplain Pelanggan'];
        @endphp
        <div class="px-4 py-2.5 bg-white border-t border-gray-200 flex-shrink-0">
            <span class="text-[9px] font-bold text-slate-500 uppercase tracking-wider block mb-1.5">Quick Replies (Pesan Cepat):</span>
            <div class="flex gap-2 overflow-x-auto pb-1 max-w-full scrollbar-thin">
                @foreach($replies as $index => $reply)
                    <button type="button" 
                            onclick="insertQuickReply(`{{ addslashes($reply) }}`)"
                            class="flex-shrink-0 px-3 py-1 bg-slate-100 hover:bg-primary hover:text-white transition-colors border border-slate-200 text-[10px] font-medium text-slate-700 rounded-full max-w-[200px] truncate">
                        {{ $reply }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Input Area -->
        <div class="p-4 border-t border-gray-200 bg-white flex-shrink-0">
            <form action="{{ route('admin.chats.message.store', $selectedChat->id) }}" method="POST" class="flex gap-2">
                @csrf
                <textarea id="messageInput" name="message" rows="2" class="flex-grow border-gray-300 rounded-lg focus:ring-primary focus:border-primary text-sm resize-none" placeholder="Tulis jawaban admin..." required></textarea>
                <button type="submit" class="px-5 bg-primary text-slate-900 font-bold hover:bg-primary-600 hover:text-white rounded-lg transition-colors flex items-center justify-center flex-shrink-0 text-xs gap-1.5">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                    <span>Kirim</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Right Sidebar: Order Summary & Actions -->
    <div class="w-72 border-l border-gray-200 flex flex-col justify-between flex-shrink-0 bg-white p-5 overflow-y-auto">
        <!-- Order info -->
        <div>
            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4 border-b border-gray-100 pb-2">Informasi Pesanan</h4>
            <div class="space-y-4">
                <div>
                    <span class="text-[10px] text-gray-400 uppercase block">Order ID</span>
                    <span class="text-xs font-bold text-slate-900 font-mono">{{ $selectedChat->order->midtrans_order_id }}</span>
                </div>
                <div>
                    <span class="text-[10px] text-gray-400 uppercase block">Total Bayar</span>
                    <span class="text-sm font-bold text-primary">Rp {{ number_format($selectedChat->order->total, 0, ',', '.') }}</span>
                </div>
                <div>
                    <span class="text-[10px] text-gray-400 uppercase block">Status Pembayaran Midtrans</span>
                    @if($selectedChat->order->status === 'settlement' || $selectedChat->order->status === 'capture')
                        <span class="inline-block mt-1 px-2.5 py-0.5 bg-green-50 text-green-700 text-[10px] font-bold rounded-full border border-green-200">Lunas / Settlement</span>
                    @elseif($selectedChat->order->status === 'pending')
                        <span class="inline-block mt-1 px-2.5 py-0.5 bg-yellow-50 text-yellow-700 text-[10px] font-bold rounded-full border border-yellow-200">Menunggu Pembayaran</span>
                    @else
                        <span class="inline-block mt-1 px-2.5 py-0.5 bg-red-50 text-red-700 text-[10px] font-bold rounded-full border border-red-200">Gagal / Expired</span>
                    @endif
                </div>
                <div>
                    <span class="text-[10px] text-gray-400 uppercase block">Email Pembeli</span>
                    <span class="text-xs font-medium text-slate-900 block truncate">{{ $selectedChat->user->email }}</span>
                </div>
                <div>
                    <span class="text-[10px] text-gray-400 uppercase block">Tanggal Transaksi</span>
                    <span class="text-xs font-medium text-slate-900 block">{{ $selectedChat->order->created_at->format('d M Y, H:i') }} WIB</span>
                </div>
            </div>
        </div>

        <!-- Chat Action Status Buttons -->
        <div class="border-t border-gray-100 pt-5 mt-6 space-y-2">
            <span class="text-[10px] text-gray-400 uppercase block mb-2">Tindakan Admin</span>
            
            @if($selectedChat->status === 'pending')
                <!-- Resolve Action -->
                <form action="{{ route('admin.chats.resolve', $selectedChat->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-2 bg-green-500 hover:bg-green-600 text-white font-bold text-xs rounded-lg transition-colors flex items-center justify-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Selesaikan (Resolve)</span>
                    </button>
                </form>

                <!-- Reject Action -->
                <form action="{{ route('admin.chats.reject', $selectedChat->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-2 bg-red-500 hover:bg-red-600 text-white font-bold text-xs rounded-lg transition-colors flex items-center justify-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span>Tolak (Reject)</span>
                    </button>
                </form>
            @else
                <div class="p-3 bg-gray-50 border border-gray-200 rounded-lg text-center">
                    <span class="text-[10px] text-gray-400 block uppercase">Status Akhir Chat</span>
                    <span class="text-xs font-bold uppercase tracking-wider block mt-1 {{ $selectedChat->status === 'resolved' ? 'text-green-600' : 'text-red-600' }}">
                        {{ $selectedChat->status === 'resolved' ? 'SELESAI (RESOLVED)' : 'DITOLAK (REJECTED)' }}
                    </span>
                </div>
            @endif
        </div>
    </div>
    @else
    <!-- No Chat Selected State -->
    <div class="flex-grow flex flex-col justify-center items-center bg-slate-50 text-gray-400 p-8">
        <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
        </svg>
        <p class="text-sm font-semibold">Pilih obrolan dari daftar di sebelah kiri.</p>
    </div>
    @endif

</div>

<!-- Chat specific interactive Javascript -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Auto scroll chat to bottom
        const chatContainer = document.getElementById('adminChatContainer');
        if (chatContainer) {
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }

        // Live Chat Search
        const searchInput = document.getElementById('chatSearch');
        const cards = document.querySelectorAll('.chat-item-card');
        
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase().trim();
                cards.forEach(card => {
                    const name = card.getAttribute('data-name');
                    const orderId = card.getAttribute('data-order-id');
                    
                    if (name.includes(query) || orderId.includes(query)) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        }
    });

    // Insert quick reply to textarea
    function insertQuickReply(text) {
        const textarea = document.getElementById('messageInput');
        if (textarea) {
            textarea.value = text;
            textarea.focus();
        }
    }
</script>
@endsection
