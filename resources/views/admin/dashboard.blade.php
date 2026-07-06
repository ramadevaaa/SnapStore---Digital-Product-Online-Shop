@extends('layouts.admin')

@section('title', 'Dashboard Admin - SnapStore')
@section('page_title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Revenue -->
    <div class="bg-white border border-gray-100 rounded-xl p-6 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 bg-emerald-50 rounded-lg flex items-center justify-center text-primary flex-shrink-0">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <div>
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">Total Pendapatan</span>
            <span class="text-2xl font-bold text-gray-900">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
        </div>
    </div>

    <!-- Total Sales / Successful Orders -->
    <div class="bg-white border border-gray-100 rounded-xl p-6 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center text-blue-600 flex-shrink-0">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
        </div>
        <div>
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">Total Penjualan</span>
            <span class="text-2xl font-bold text-gray-900">{{ number_format($totalSales, 0, ',', '.') }}</span>
        </div>
    </div>

    <!-- Total Customers -->
    <div class="bg-white border border-gray-100 rounded-xl p-6 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 bg-purple-50 rounded-lg flex items-center justify-center text-purple-600 flex-shrink-0">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
        </div>
        <div>
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">Total Pengguna</span>
            <span class="text-2xl font-bold text-gray-900">{{ number_format($totalUsers, 0, ',', '.') }}</span>
        </div>
    </div>

    <!-- Total Products -->
    <div class="bg-white border border-gray-100 rounded-xl p-6 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 bg-amber-50 rounded-lg flex items-center justify-center text-amber-600 flex-shrink-0">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
        </div>
        <div>
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">Total Produk</span>
            <span class="text-2xl font-bold text-gray-900">{{ number_format($totalProducts, 0, ',', '.') }}</span>
        </div>
    </div>
</div>

<!-- Extra Stats: Chats Info -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <a href="{{ route('admin.chats.index', ['tab' => 'activation']) }}" class="block bg-gradient-to-r from-emerald-500 to-teal-600 text-white rounded-xl p-6 shadow-sm hover:opacity-95 transition-opacity">
        <div class="flex justify-between items-center">
            <div>
                <span class="text-sm font-semibold text-emerald-100 uppercase tracking-wider block mb-1">Permintaan Aktivasi</span>
                <span class="text-3xl font-extrabold">{{ $pendingActivations }}</span>
                <span class="text-xs text-emerald-100 block mt-2">Butuh respon admin untuk pengiriman lisensi/file</span>
            </div>
            <div class="w-14 h-14 bg-white/10 rounded-full flex items-center justify-center text-white">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.chats.index', ['tab' => 'complaint']) }}" class="block bg-gradient-to-r from-red-500 to-rose-600 text-white rounded-xl p-6 shadow-sm hover:opacity-95 transition-opacity">
        <div class="flex justify-between items-center">
            <div>
                <span class="text-sm font-semibold text-red-100 uppercase tracking-wider block mb-1">Komplain Pelanggan</span>
                <span class="text-3xl font-extrabold">{{ $pendingComplaints }}</span>
                <span class="text-xs text-red-100 block mt-2">Keluhan pelanggan yang belum selesai</span>
            </div>
            <div class="w-14 h-14 bg-white/10 rounded-full flex items-center justify-center text-white">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
        </div>
    </a>
</div>

<!-- Graph and Recent Orders -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Revenue Chart -->
    <div class="bg-white border border-gray-100 rounded-xl p-6 shadow-sm lg:col-span-2">
        <h3 class="text-base font-bold text-gray-900 mb-4">Grafik Penjualan Bulanan (Lunas)</h3>
        <div class="relative h-72">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white border border-gray-100 rounded-xl p-6 shadow-sm flex flex-col justify-between">
        <div>
            <h3 class="text-base font-bold text-gray-900 mb-4">Transaksi Terbaru</h3>
            <div class="space-y-4">
                @forelse($recentOrders as $order)
                    <div class="flex items-center justify-between border-b border-gray-50 pb-3 last:border-0 last:pb-0">
                        <div class="min-w-0">
                            <span class="text-xs font-bold text-gray-900 block truncate">{{ $order->midtrans_order_id }}</span>
                            <span class="text-[10px] text-gray-400 block">{{ $order->user->name }} | {{ $order->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <span class="text-xs font-bold text-gray-900 block">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                            @if($order->status === 'settlement' || $order->status === 'capture')
                                <span class="inline-block px-2 py-0.5 bg-green-50 text-green-700 text-[9px] font-bold rounded-full">Lunas</span>
                            @elseif($order->status === 'pending')
                                <span class="inline-block px-2 py-0.5 bg-yellow-50 text-yellow-700 text-[9px] font-bold rounded-full">Pending</span>
                            @else
                                <span class="inline-block px-2 py-0.5 bg-red-50 text-red-700 text-[9px] font-bold rounded-full">Gagal</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-400 text-center py-8">Belum ada transaksi masuk.</p>
                @endforelse
            </div>
        </div>
        <a href="{{ route('admin.transactions.index') }}" class="w-full mt-4 text-center text-xs font-bold text-primary hover:underline block">Lihat Seluruh Transaksi &rarr;</a>
    </div>
</div>

<!-- Chart JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('revenueChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: {!! json_encode($chartData) !!},
                    borderColor: '#00AA5B',
                    backgroundColor: 'rgba(0, 170, 91, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            callback: function(value, index, values) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    });
</script>
@endsection
