@extends('layouts.admin')

@section('title', 'Rekap Transaksi - SnapStore')
@section('page_title', 'Rekapitulasi Transaksi')

@section('content')
<div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 overflow-hidden">
    
    <!-- Filter controls -->
    <form action="{{ route('admin.transactions.index') }}" method="GET" class="flex flex-wrap gap-3 mb-6 items-center">
        <!-- Search input -->
        <div class="flex-grow max-w-sm">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari ID Order, Nama atau Email..." class="w-full text-xs border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
        </div>

        <!-- Status select -->
        <div>
            <select name="status" class="text-xs border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="settlement" {{ request('status') === 'settlement' ? 'selected' : '' }}>Settlement / Lunas</option>
                <option value="capture" {{ request('status') === 'capture' ? 'selected' : '' }}>Capture</option>
                <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Gagal (Failed)</option>
                <option value="expire" {{ request('status') === 'expire' ? 'selected' : '' }}>Kedaluwarsa (Expired)</option>
                <option value="cancel" {{ request('status') === 'cancel' ? 'selected' : '' }}>Dibatalkan (Canceled)</option>
            </select>
        </div>

        <!-- Submit btn -->
        <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold rounded-lg transition-colors">
            Cari & Filter
        </button>

        @if(request()->anyFilled(['search', 'status']))
            <a href="{{ route('admin.transactions.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-lg transition-colors">
                Reset
            </a>
        @endif
    </form>

    <!-- Transactions list -->
    <div class="overflow-x-auto border border-gray-100 rounded-lg">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100 font-bold text-gray-500 uppercase tracking-wider">
                    <th class="px-6 py-4">ID Pesanan</th>
                    <th class="px-6 py-4">Pelanggan</th>
                    <th class="px-6 py-4">Detail Item</th>
                    <th class="px-6 py-4">Total</th>
                    <th class="px-6 py-4">Waktu Transaksi</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="p-4 text-center w-52">Perbarui Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($orders as $order)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <!-- Order ID & Snap Token -->
                        <td class="px-6 py-4">
                            <span class="font-bold text-gray-900 block font-mono text-[11px]">{{ $order->midtrans_order_id }}</span>
                            @if($order->snap_token)
                                <span class="text-[9px] text-gray-400 font-mono block mt-0.5" title="Snap Token">Token: {{ substr($order->snap_token, 0, 15) }}...</span>
                            @endif
                        </td>

                        <!-- Customer Details -->
                        <td class="px-6 py-4">
                            <span class="font-bold text-gray-900 block">{{ $order->user->name }}</span>
                            <span class="text-[10px] text-gray-400 block">{{ $order->user->email }}</span>
                        </td>

                        <!-- Items Details -->
                        <td class="px-6 py-4">
                            <div class="space-y-1 max-w-xs">
                                @foreach($order->details as $detail)
                                    <div class="text-[10px] text-gray-600 truncate">
                                        • {{ $detail->product->name }} 
                                        @if($detail->variant)
                                            <span class="text-emerald-600 font-medium">[{{ $detail->variant->name }}]</span>
                                        @endif
                                        <span class="text-gray-400 font-semibold">(x{{ $detail->qty }})</span>
                                    </div>
                                @endforeach
                            </div>
                        </td>

                        <!-- Total Payment -->
                        <td class="p-4 font-bold text-gray-950 text-sm">
                            Rp {{ number_format($order->total, 0, ',', '.') }}
                        </td>

                        <!-- Transaction Time -->
                        <td class="p-4 text-gray-500">
                            {{ $order->created_at->format('d M Y, H:i') }} WIB
                        </td>

                        <!-- Status Badge -->
                        <td class="px-6 py-4">
                            @if($order->status === 'settlement' || $order->status === 'capture')
                                <span class="inline-block px-2.5 py-0.5 bg-green-50 text-green-700 text-[10px] font-bold rounded-full border border-green-200">Lunas / Settlement</span>
                            @elseif($order->status === 'pending')
                                <span class="inline-block px-2.5 py-0.5 bg-yellow-50 text-yellow-700 text-[10px] font-bold rounded-full border border-yellow-200">Pending</span>
                            @else
                                <span class="inline-block px-2.5 py-0.5 bg-red-50 text-red-700 text-[10px] font-bold rounded-full border border-red-200 uppercase">{{ $order->status }}</span>
                            @endif
                        </td>

                        <!-- Update Status Dropdown -->
                        <td class="p-4 text-center">
                            <form action="{{ route('admin.transactions.update_status', $order->id) }}" method="POST" class="flex gap-1.5 justify-center items-center">
                                @csrf
                                <select name="status" class="text-[10px] py-1 pl-2 pr-6 border-gray-300 rounded-md focus:ring-primary focus:border-primary">
                                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="settlement" {{ $order->status === 'settlement' || $order->status === 'capture' ? 'selected' : '' }}>Lunas</option>
                                    <option value="failed" {{ $order->status === 'failed' ? 'selected' : '' }}>Gagal</option>
                                    <option value="cancel" {{ $order->status === 'cancel' ? 'selected' : '' }}>Batal</option>
                                    <option value="expire" {{ $order->status === 'expire' ? 'selected' : '' }}>Expired</option>
                                </select>
                                <button type="submit" class="px-2.5 py-1 bg-slate-800 hover:bg-slate-700 text-white rounded text-[10px] font-bold transition-colors">
                                    Update
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-gray-400 italic">Transaksi tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $orders->links() }}
    </div>
</div>
@endsection
