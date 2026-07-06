@extends('layouts.admin')

@section('title', 'Edit Produk - SnapStore')
@section('page_title', 'Edit Produk Digital')

@section('content')
<div class="max-w-4xl bg-white border border-gray-200 rounded-xl shadow-sm p-6">
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Left Side: Product main fields -->
            <div class="space-y-4">
                <!-- Name -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Nama Produk <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full text-xs border-gray-300 rounded-lg focus:ring-primary focus:border-primary @error('name') border-red-500 @enderror" placeholder="Contoh: Mobile Legends 86 Diamonds" required>
                    @error('name')
                        <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Kategori <span class="text-red-500">*</span></label>
                    <select name="category" class="w-full text-xs border-gray-300 rounded-lg focus:ring-primary focus:border-primary @error('category') border-red-500 @enderror" required>
                        <option value="" disabled {{ old('category', $product->category) ? '' : 'selected' }}>Pilih Kategori</option>
                        @foreach(\App\Models\Product::CATEGORIES as $cat)
                            <option value="{{ $cat }}" {{ old('category', $product->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('category')
                        <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Price & Stock -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Harga Dasar (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" min="0" class="w-full text-xs border-gray-300 rounded-lg focus:ring-primary focus:border-primary @error('price') border-red-500 @enderror" required>
                        @error('price')
                            <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Stok <span class="text-red-500">*</span></label>
                        <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" class="w-full text-xs border-gray-300 rounded-lg focus:ring-primary focus:border-primary @error('stock') border-red-500 @enderror" required>
                        @error('stock')
                            <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Deskripsi Produk</label>
                    <textarea name="description" rows="4" class="w-full text-xs border-gray-300 rounded-lg focus:ring-primary focus:border-primary" placeholder="Deskripsikan fitur atau cara aktivasi produk digital ini...">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>

            <!-- Right Side: Image fields -->
            <div class="space-y-4">
                <!-- Current Image Preview -->
                @if($product->image)
                    <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 flex flex-col items-center justify-center">
                        <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2 self-start">Gambar Saat Ini</span>
                        <div class="w-32 h-32 bg-white border border-gray-200 rounded-lg p-2 flex items-center justify-center shadow-sm">
                            <img src="{{ asset($product->image) }}" class="max-w-full max-h-full object-contain rounded">
                        </div>
                        <span class="text-[10px] text-gray-400 mt-2 font-mono break-all">{{ $product->image }}</span>
                    </div>
                @endif

                <!-- Image Upload / Image URL -->
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                    <span class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">Ganti Foto / Gambar Produk</span>
                    
                    <div class="space-y-3">
                        <div>
                            <label class="block text-[10px] font-semibold text-gray-500 uppercase mb-1">Upload File Baru</label>
                            <input type="file" name="image_file" class="w-full text-xs text-gray-500 border border-gray-300 rounded-lg cursor-pointer bg-white file:py-2 file:px-3 file:mr-3 file:bg-gray-100 file:border-0 file:text-xs file:font-semibold hover:file:bg-gray-200">
                            @error('image_file')
                                <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="h-px bg-gray-200 flex-grow"></span>
                            <span class="text-[9px] text-gray-400 font-bold uppercase">ATAU</span>
                            <span class="h-px bg-gray-200 flex-grow"></span>
                        </div>

                        <div>
                            <label class="block text-[10px] font-semibold text-gray-500 uppercase mb-1">Image URL (Gunakan path default atau link luar)</label>
                            <input type="text" name="image_url" value="{{ old('image_url', $product->image) }}" class="w-full text-xs border-gray-300 rounded-lg focus:ring-primary focus:border-primary" placeholder="Contoh: olshop/tup-up-ff.png">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dynamic Variants Section -->
        <div class="border-t border-gray-100 pt-6 mb-6">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h3 class="text-sm font-bold text-gray-900">Varian Harga Produk</h3>
                    <p class="text-[10px] text-gray-400 mt-0.5">Biarkan harga kosong jika ingin menggunakan Harga Dasar produk di atas.</p>
                </div>
                <button type="button" id="addVariantBtn" class="px-3 py-1.5 bg-slate-100 hover:bg-primary hover:text-white border border-slate-200 text-xs font-bold rounded-lg transition-colors flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Baris Varian</span>
                </button>
            </div>

            <!-- List of dynamic variant input fields -->
            <div id="variantsContainer" class="space-y-2">
                @php
                    $variantsToLoop = old('variants') ?? $product->variants->map(function($v) {
                        return ['name' => $v->name, 'price' => $v->price];
                    })->toArray();
                @endphp
                @foreach($variantsToLoop as $index => $variant)
                    <div class="flex items-center gap-3 bg-gray-50/50 p-3 rounded-lg border border-gray-100 variant-row">
                        <div class="flex-grow">
                            <input type="text" name="variants[{{ $index }}][name]" value="{{ is_array($variant) ? ($variant['name'] ?? '') : $variant->name }}" placeholder="Nama Varian (Contoh: 120 Diamonds)" class="w-full text-xs border-gray-300 rounded-lg focus:ring-primary focus:border-primary @error('variants.'.$index.'.name') border-red-500 @enderror" required>
                            @error('variants.'.$index.'.name')
                                <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="w-48">
                            <input type="number" name="variants[{{ $index }}][price]" value="{{ is_array($variant) ? ($variant['price'] ?? '') : $variant->price }}" placeholder="Harga Varian (Rp)" min="0" class="w-full text-xs border-gray-300 rounded-lg focus:ring-primary focus:border-primary @error('variants.'.$index.'.price') border-red-500 @enderror">
                            @error('variants.'.$index.'.price')
                                <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="button" class="remove-row-btn p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Form Actions -->
        <div class="border-t border-gray-100 pt-5 flex justify-end gap-2">
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-xs font-bold text-gray-700 hover:bg-gray-50 transition-colors">
                Batal
            </a>
            <button type="submit" class="px-6 py-2 bg-primary hover:bg-primary-600 text-slate-900 hover:text-white font-bold text-xs rounded-lg transition-colors shadow-sm">
                Perbarui Produk
            </button>
        </div>
    </form>
</div>

<!-- JS code for handling variants additions -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const container = document.getElementById('variantsContainer');
        const addBtn = document.getElementById('addVariantBtn');
        let index = {{ old('variants') ? count(old('variants')) : $product->variants->count() }};

        // Attach event listeners to existing remove buttons
        document.querySelectorAll('.remove-row-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                this.closest('.variant-row').remove();
            });
        });

        function createVariantRow() {
            const div = document.createElement('div');
            div.className = 'flex items-center gap-3 bg-gray-50/50 p-3 rounded-lg border border-gray-100 variant-row';
            div.innerHTML = `
                <div class="flex-grow">
                    <input type="text" name="variants[${index}][name]" placeholder="Nama Varian (Contoh: 120 Diamonds)" class="w-full text-xs border-gray-300 rounded-lg focus:ring-primary focus:border-primary" required>
                </div>
                <div class="w-48">
                    <input type="number" name="variants[${index}][price]" placeholder="Harga Varian (Rp)" min="0" class="w-full text-xs border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                </div>
                <button type="button" class="remove-row-btn p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
            `;
            
            // Delete button functionality
            div.querySelector('.remove-row-btn').addEventListener('click', function() {
                div.remove();
            });

            container.appendChild(div);
            index++;
        }

        addBtn.addEventListener('click', createVariantRow);
    });
</script>
@endsection
