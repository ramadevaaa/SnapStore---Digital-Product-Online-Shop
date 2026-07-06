@extends('layouts.store')

@section('title', $product->name . ' - SnapStore')

@section('content')
<!-- Breadcrumb -->
<nav class="flex mb-6 text-sm text-gray-500" aria-label="Breadcrumb">
    <ol class="inline-flex items-center space-x-1 md:space-x-2">
        <li class="inline-flex items-center">
            <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a>
        </li>
        <li>
            <div class="flex items-center">
                <svg class="w-4 h-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                <span class="text-gray-900 line-clamp-1 font-medium">{{ $product->name }}</span>
            </div>
        </li>
    </ol>
</nav>

<div class="flex flex-col lg:flex-row gap-8 relative">
    <!-- Left: Image Gallery -->
    <div class="w-full lg:w-1/3 flex flex-col gap-4 sticky top-24 self-start">
        <div class="aspect-square bg-slate-50 rounded-xl overflow-hidden border border-gray-100 flex items-center justify-center relative p-4" id="product-image-container">
            @if($product->image)
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" id="product-image" class="max-w-full max-h-full object-contain rounded-lg">
            @else
                <svg class="w-24 h-24 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span id="product-image" class="hidden"></span>
            @endif
        </div>
    </div>

    <!-- Center: Details & Variants -->
    <div class="w-full lg:w-1/3 flex flex-col flex-grow">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $product->name }}</h1>
        
        <!-- Rating & Sales info -->
        <div class="flex items-center text-sm text-gray-600 mb-4 divide-x divide-gray-300">
            <div class="pr-3">Terjual <span class="font-medium text-gray-900">100+</span></div>
            <div class="px-3 flex items-center gap-1">
                <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <span class="font-medium text-gray-900">{{ $product->reviews->avg('rating') ?? '4.9' }}</span> 
                <span class="text-gray-500">({{ $product->reviews->count() }} rating)</span>
            </div>
            <div class="pl-3 hover:text-primary cursor-pointer transition-colors">Diskusi (12)</div>
        </div>

        <div class="text-3xl font-bold text-gray-900 mb-6" id="main-price-display">
            Rp {{ number_format($product->price, 0, ',', '.') }}
        </div>
        
        <hr class="border-gray-100 mb-6">

        <!-- Variants -->
        @if($product->variants->isNotEmpty())
        <div class="mb-6">
            <h3 class="text-sm font-bold text-gray-900 mb-3">Pilih varian: <span id="selected-variant-label" class="font-normal text-gray-600">Pilih salah satu</span></h3>
            <div class="flex flex-wrap gap-2" id="variant-container">
                @foreach($product->variants as $variant)
                <button type="button" data-variant-id="{{ $variant->id }}" data-variant-name="{{ $variant->name }}" data-variant-price="{{ $variant->price }}" class="variant-btn px-4 py-2 text-sm font-medium border border-gray-300 rounded-lg hover:border-primary hover:bg-green-50 transition-all text-gray-700">
                    {{ $variant->name }}
                </button>
                @endforeach
            </div>
        </div>
        <hr class="border-gray-100 mb-6">
        @endif

        <!-- Description -->
        <div class="mb-8">
            <h3 class="text-sm font-bold text-primary border-b-2 border-primary inline-block pb-2 mb-4">Detail Produk</h3>
            <p class="text-gray-600 text-sm leading-relaxed whitespace-pre-line">
                {{ $product->description }}
            </p>
        </div>

        <!-- Reviews -->
        <div class="mb-8">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Ulasan Pembeli</h3>
            @forelse($product->reviews as $review)
                <div class="mb-4 pb-4 border-b border-gray-100 last:border-b-0">
                    <div class="flex items-center gap-2 mb-1">
                        <div class="flex">
                            @for($i = 0; $i < $review->rating; $i++)
                                <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                        <span class="text-xs text-gray-500">{{ $review->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="text-sm font-medium text-gray-900 mb-1">{{ $review->user_name }}</div>
                    <p class="text-sm text-gray-600">{{ $review->comment }}</p>
                </div>
            @empty
                <p class="text-sm text-gray-500">Belum ada ulasan.</p>
            @endforelse
        </div>
    </div>

    <!-- Right: Sticky Floating Card -->
    <div class="w-full lg:w-1/3 lg:max-w-xs">
        <div class="bg-white rounded-xl shadow-[0_0_10px_rgba(0,0,0,0.1)] border border-gray-100 p-4 sticky top-24">
            <h3 class="text-base font-bold text-gray-900 mb-4">Atur jumlah dan catatan</h3>
            
            <form id="addToCartForm" action="{{ route('cart.store') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="product_variant_id" id="form-variant-id" value="">
                <input type="hidden" name="action" id="form-action" value="">
                
                <div class="flex items-center gap-3 mb-4">
                    <div class="flex items-center border border-gray-300 rounded-md">
                        <button type="button" id="btn-qty-minus" class="w-8 h-8 flex items-center justify-center text-gray-500 hover:text-primary">-</button>
                        <input type="number" id="qty" name="qty" value="1" min="1" max="{{ $product->stock }}" class="w-12 h-8 text-center text-sm border-0 focus:ring-0 p-0 text-gray-900 font-medium">
                        <button type="button" id="btn-qty-plus" class="w-8 h-8 flex items-center justify-center text-gray-500 hover:text-primary">+</button>
                    </div>
                    <div class="text-sm text-gray-500">Stok: <span class="font-bold text-gray-900">{{ $product->stock }}</span></div>
                </div>

                <div class="flex justify-between items-center mb-6">
                    <span class="text-gray-500 text-sm">Subtotal</span>
                    <span class="text-lg font-bold text-gray-900" id="subtotal-display">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                </div>

                <div class="flex flex-col gap-2">
                    <button type="button" id="btn-add-cart" class="w-full py-2.5 bg-white border border-primary text-primary font-bold rounded-lg hover:bg-green-50 transition-colors flex justify-center items-center gap-2">
                        + Keranjang
                    </button>
                    <button type="button" id="btn-buy-now" class="w-full py-2.5 bg-primary text-white font-bold rounded-lg hover:bg-primary-600 transition-colors">
                        Beli Langsung
                    </button>
                </div>
                
                <div class="flex items-center justify-center gap-4 mt-4 text-xs font-semibold text-gray-600">
                    <button type="button" class="flex items-center gap-1 hover:text-gray-900"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg> Chat</button>
                    <div class="w-px h-4 bg-gray-300"></div>
                    <button type="button" class="flex items-center gap-1 hover:text-gray-900"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg> Wishlist</button>
                    <div class="w-px h-4 bg-gray-300"></div>
                    <button type="button" class="flex items-center gap-1 hover:text-gray-900"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" /></svg> Share</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var productPrice = {{ $product->price }};
    var maxStock = {{ $product->stock }};
    var hasVariants = {{ $product->variants->isNotEmpty() ? 'true' : 'false' }};
    var isAuthenticated = {{ auth()->check() ? 'true' : 'false' }};
    var loginUrl = "{{ route('login') }}";

    // Qty buttons
    document.getElementById('btn-qty-minus').addEventListener('click', function() {
        var input = document.getElementById('qty');
        var newVal = parseInt(input.value) - 1;
        if (newVal < 1) newVal = 1;
        input.value = newVal;
        updateSubtotal(newVal);
    });

    document.getElementById('btn-qty-plus').addEventListener('click', function() {
        var input = document.getElementById('qty');
        var newVal = parseInt(input.value) + 1;
        if (newVal > maxStock) newVal = maxStock;
        input.value = newVal;
        updateSubtotal(newVal);
    });

    function updateSubtotal(qty) {
        var subtotal = qty * productPrice;
        document.getElementById('subtotal-display').innerText = 'Rp ' + subtotal.toLocaleString('id-ID');
    }

    // Variant buttons
    document.querySelectorAll('.variant-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var id = this.getAttribute('data-variant-id');
            var name = this.getAttribute('data-variant-name');
            var price = this.getAttribute('data-variant-price');

            document.getElementById('form-variant-id').value = id;
            var label = document.getElementById('selected-variant-label');
            label.innerText = name;
            label.classList.remove('text-gray-600');
            label.classList.add('text-gray-900', 'font-bold');
            
            // Update price based on variant
            if (price) {
                productPrice = parseInt(price);
            } else {
                productPrice = {{ $product->price }};
            }
            
            // Update main price display
            document.getElementById('main-price-display').innerText = 'Rp ' + productPrice.toLocaleString('id-ID');
            
            updateSubtotal(document.getElementById('qty').value);

            // Reset all buttons
            document.querySelectorAll('.variant-btn').forEach(function(el) {
                el.classList.remove('border-primary', 'bg-green-50', 'text-primary');
                el.classList.add('border-gray-300', 'text-gray-700');
            });
            
            // Active button
            this.classList.add('border-primary', 'bg-green-50', 'text-primary');
            this.classList.remove('border-gray-300', 'text-gray-700');
        });
    });

    // Add to Cart button
    document.getElementById('btn-add-cart').addEventListener('click', function(e) {
        e.preventDefault();
        submitCart('cart');
    });

    // Buy Now button
    document.getElementById('btn-buy-now').addEventListener('click', function(e) {
        e.preventDefault();
        submitCart('buy_now');
    });

    function submitCart(actionType) {
        if (!isAuthenticated) {
            window.location.href = loginUrl;
            return;
        }

        if (hasVariants && !document.getElementById('form-variant-id').value) {
            alert('Silakan pilih varian terlebih dahulu.');
            return;
        }

        document.getElementById('form-action').value = actionType;

        if (actionType === 'buy_now') {
            document.getElementById('addToCartForm').submit();
            return;
        }

        // Action: Cart -> AJAX + Animation
        var form = document.getElementById('addToCartForm');
        var formData = new FormData(form);
        var formAction = form.getAttribute('action');

        fetch(formAction, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(function(response) { return response.json(); })
        .then(function(data) {
            if (data.error) {
                alert(data.error);
            } else if (data.success) {
                // Flying animation
                playCartAnimation();
                
                // Update badge
                var cartBadge = document.getElementById('cart-badge-count');
                if (cartBadge) {
                    cartBadge.innerText = data.cart_count;
                } else {
                    var iconTarget = document.getElementById('cart-icon-target');
                    if (iconTarget) {
                        var badgeHtml = '<span id="cart-badge-count" class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/4 -translate-y-1/4 bg-red-500 rounded-full">' + data.cart_count + '</span>';
                        iconTarget.parentElement.insertAdjacentHTML('beforeend', badgeHtml);
                    }
                }
            }
        })
        .catch(function(error) {
            console.error('Error:', error);
            alert('Terjadi kesalahan, silakan coba lagi.');
        });
    }

    function playCartAnimation() {
        var imgEl = document.getElementById('product-image');
        var cartIcon = document.getElementById('cart-icon-target');
        
        if (!imgEl || !cartIcon) {
            return;
        }

        var imgRect = imgEl.getBoundingClientRect();
        var cartRect = cartIcon.getBoundingClientRect();

        // Create flying clone
        var clone = document.createElement('div');
        clone.style.position = 'fixed';
        clone.style.top = imgRect.top + 'px';
        clone.style.left = imgRect.left + 'px';
        clone.style.width = '60px';
        clone.style.height = '60px';
        clone.style.borderRadius = '50%';
        clone.style.backgroundColor = '#22c55e';
        clone.style.zIndex = '9999';
        clone.style.transition = 'all 0.7s cubic-bezier(0.25, 1, 0.5, 1)';
        clone.style.opacity = '0.9';
        document.body.appendChild(clone);

        // Animate to cart
        setTimeout(function() {
            clone.style.top = cartRect.top + 'px';
            clone.style.left = cartRect.left + 'px';
            clone.style.width = '15px';
            clone.style.height = '15px';
            clone.style.opacity = '0';
        }, 50);

        // Remove clone
        setTimeout(function() {
            clone.remove();
        }, 800);
    }
});
</script>
@endpush
