@extends('layouts.admin')

@section('title', 'Katalog Produk - SnapStore')
@section('page_title', 'Katalog Produk Digital')

@section('content')
<div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden p-6">
    <!-- Header Controls -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <!-- Search and Filter -->
        <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-wrap gap-2 flex-grow max-w-2xl">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..." class="text-xs border-gray-300 rounded-lg focus:ring-primary focus:border-primary w-64">
            
            <select name="category" class="text-xs border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category }}" {{ request('category') === $category ? 'selected' : '' }}>{{ $category }}</option>
                @endforeach
            </select>

            <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold rounded-lg transition-colors">
                Filter
            </button>
            
            @if(request()->anyFilled(['search', 'category']))
                <a href="{{ route('admin.products.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-lg transition-colors flex items-center">
                    Reset
                </a>
            @endif
        </form>

        <!-- Add Button -->
        <a href="{{ route('admin.products.create') }}" class="px-5 py-2.5 bg-primary hover:bg-primary-600 text-slate-900 hover:text-white font-bold text-xs rounded-lg transition-colors flex items-center gap-1.5 self-start md:self-auto shadow-sm shadow-primary/10">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Produk</span>
        </a>
    </div>

    <!-- Products Table -->
    <div class="overflow-x-auto border border-gray-100 rounded-lg">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100 font-bold text-gray-500 uppercase tracking-wider">
                    <th class="px-6 py-4 w-16">Gambar</th>
                    <th class="px-6 py-4">Nama Produk</th>
                    <th class="px-6 py-4">Kategori</th>
                    <th class="px-6 py-4">Harga Dasar</th>
                    <th class="px-6 py-4">Varian</th>
                    <th class="px-6 py-4 w-28">Stok</th>
                    <th class="px-6 py-4 text-right w-32">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($products as $product)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <!-- Image -->
                        <td class="px-6 py-4">
                            <div class="w-10 h-10 bg-gray-50 border border-gray-100 rounded p-1 flex items-center justify-center">
                                @if($product->image)
                                    <img src="{{ asset($product->image) }}" class="max-w-full max-h-full object-contain rounded">
                                @else
                                    <div class="w-full h-full bg-gray-100 flex items-center justify-center text-[8px] text-gray-400">No Img</div>
                                @endif
                            </div>
                        </td>
                        
                        <!-- Name & ID -->
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-900 text-sm hover:text-primary transition-colors">
                                {{ $product->name }}
                            </div>
                            <div class="text-[10px] text-gray-400 font-mono mt-0.5">ID: {{ $product->id }}</div>
                        </td>

                        <!-- Category -->
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-slate-100 text-slate-700 font-medium rounded-md text-[10px]">
                                {{ $product->category ?: 'Tanpa Kategori' }}
                            </span>
                        </td>

                        <!-- Base Price -->
                        <td class="px-6 py-4 font-bold text-gray-900">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </td>

                        <!-- Variants -->
                        <td class="px-6 py-4">
                            @if($product->variants->isNotEmpty())
                                <div class="flex flex-wrap gap-1 max-w-xs">
                                    @foreach($product->variants as $variant)
                                        <span class="px-1.5 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-100 text-[9px] rounded font-medium">
                                            {{ $variant->name }} 
                                            @if($variant->price)
                                                (Rp {{ number_format($variant->price, 0, ',', '.') }})
                                            @endif
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-gray-400 italic">Tidak ada varian</span>
                            @endif
                        </td>

                        <!-- Stock Management (Stok) -->
                        <td class="px-6 py-4">
                            @if($product->stock <= 0)
                                <div class="flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-red-500 animate-ping"></span>
                                    <span class="px-2 py-0.5 bg-red-100 text-red-700 font-bold rounded-full text-[10px]">Habis (0)</span>
                                </div>
                            @elseif($product->stock <= 5)
                                <div class="flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                    <span class="px-2 py-0.5 bg-amber-100 text-amber-700 font-bold rounded-full text-[10px]">Hampir Habis ({{ $product->stock }})</span>
                                </div>
                            @else
                                <div class="flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                    <span class="px-2 py-0.5 bg-green-100 text-green-700 font-bold rounded-full text-[10px]">{{ $product->stock }} Item</span>
                                </div>
                            @endif
                        </td>

                        <!-- Actions -->
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-1.5">
                                <!-- Edit -->
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="p-2 text-slate-600 hover:text-primary hover:bg-slate-100 rounded-lg transition-colors" title="Edit Produk">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>

                                <!-- Delete -->
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini beserta seluruh variannya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus Produk">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-gray-400 italic">Produk tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $products->links() }}
    </div>
</div>
@endsection
