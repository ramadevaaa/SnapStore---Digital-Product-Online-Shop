@extends('layouts.store')

@section('title', 'Katalog Produk - SnapStore')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10 mt-6">
    <!-- Carousel Slider (Left - 2 Cols) -->
    <div class="lg:col-span-2 relative bg-white border border-gray-100 shadow-sm rounded-2xl overflow-hidden h-[340px] group">
        <!-- Slides Container -->
        <div class="relative w-full h-full" id="carousel-container">
            <!-- Slide 1 -->
            <div class="carousel-slide absolute inset-0 opacity-100 transition-opacity duration-700 ease-in-out bg-gradient-to-r from-emerald-800 to-emerald-950 flex items-center p-8 md:p-12 text-white">
                <div class="max-w-[60%] flex flex-col justify-center">
                    <span class="px-2.5 py-1 bg-emerald-500/30 text-emerald-300 text-[10px] font-bold tracking-wider uppercase rounded-full mb-3 inline-block w-max">Weekend Promo</span>
                    <h2 class="text-2xl md:text-3xl font-extrabold mb-2 leading-tight">Instant Weekend Gaming</h2>
                    <p class="text-xs md:text-sm text-emerald-100/90 mb-6 font-medium">Nikmati top up game instan dengan harga terbaik. Diskon hingga 50% khusus Sabtu-Minggu.</p>
                    <a href="#katalog" class="px-5 py-2.5 bg-white text-emerald-900 hover:bg-emerald-50 transition-colors font-bold text-xs rounded-xl shadow-md w-max">Lihat Promo</a>
                </div>
                <div class="absolute right-0 top-0 bottom-0 w-[45%] pointer-events-none" style="mask-image: linear-gradient(to right, rgba(0,0,0,0) 0%, rgba(0,0,0,0.85) 100%); -webkit-mask-image: linear-gradient(to right, rgba(0,0,0,0) 0%, rgba(0,0,0,0.85) 100%);">
                    <img src="{{ asset('olshop/ml 172 diamond.jpg') }}" class="w-full h-full object-cover object-center">
                </div>
            </div>
            
            <!-- Slide 2 -->
            <div class="carousel-slide absolute inset-0 opacity-0 transition-opacity duration-700 ease-in-out bg-gradient-to-r from-teal-800 to-teal-950 flex items-center p-8 md:p-12 text-white">
                <div class="max-w-[60%] flex flex-col justify-center">
                    <span class="px-2.5 py-1 bg-teal-500/30 text-teal-300 text-[10px] font-bold tracking-wider uppercase rounded-full mb-3 inline-block w-max">Entertainment</span>
                    <h2 class="text-2xl md:text-3xl font-extrabold mb-2 leading-tight">Premium Streaming Center</h2>
                    <p class="text-xs md:text-sm text-teal-100/90 mb-6 font-medium">Langganan Spotify, Netflix & Disney+ Premium legal dan anti on-hold. Garansi penuh.</p>
                    <a href="#katalog" class="px-5 py-2.5 bg-white text-teal-900 hover:bg-teal-50 transition-colors font-bold text-xs rounded-xl shadow-md w-max">Akses Premium</a>
                </div>
                <div class="absolute right-0 top-0 bottom-0 w-[45%] pointer-events-none" style="mask-image: linear-gradient(to right, rgba(0,0,0,0) 0%, rgba(0,0,0,0.85) 100%); -webkit-mask-image: linear-gradient(to right, rgba(0,0,0,0) 0%, rgba(0,0,0,0.85) 100%);">
                    <img src="{{ asset('olshop/nwtflix sharing.png') }}" class="w-full h-full object-cover object-center">
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel-slide absolute inset-0 opacity-0 transition-opacity duration-700 ease-in-out bg-gradient-to-r from-blue-800 to-blue-950 flex items-center p-8 md:p-12 text-white">
                <div class="max-w-[60%] flex flex-col justify-center">
                    <span class="px-2.5 py-1 bg-blue-500/30 text-blue-300 text-[10px] font-bold tracking-wider uppercase rounded-full mb-3 inline-block w-max">Productivity</span>
                    <h2 class="text-2xl md:text-3xl font-extrabold mb-2 leading-tight">Work & Study Essentials</h2>
                    <p class="text-xs md:text-sm text-blue-100/90 mb-6 font-medium">Dapatkan lisensi original software produktivitas & template desain untuk efisiensi maksimal.</p>
                    <a href="#katalog" class="px-5 py-2.5 bg-white text-blue-900 hover:bg-blue-50 transition-colors font-bold text-xs rounded-xl shadow-md w-max">Katalog Lisensi</a>
                </div>
                <div class="absolute right-0 top-0 bottom-0 w-[45%] pointer-events-none" style="mask-image: linear-gradient(to right, rgba(0,0,0,0) 0%, rgba(0,0,0,0.85) 100%); -webkit-mask-image: linear-gradient(to right, rgba(0,0,0,0) 0%, rgba(0,0,0,0.85) 100%);">
                    <img src="{{ asset('olshop/windows 11.png') }}" class="w-full h-full object-cover object-center">
                </div>
            </div>
        </div>
        
        <!-- Navigation Arrows -->
        <button id="prev-slide" class="absolute left-4 top-1/2 -translate-y-1/2 w-9 h-9 bg-white/90 hover:bg-white text-gray-800 rounded-full flex items-center justify-center shadow-md hover:scale-105 transition-all opacity-0 group-hover:opacity-100">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" /></svg>
        </button>
        <button id="next-slide" class="absolute right-4 top-1/2 -translate-y-1/2 w-9 h-9 bg-white/90 hover:bg-white text-gray-800 rounded-full flex items-center justify-center shadow-md hover:scale-105 transition-all opacity-0 group-hover:opacity-100">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" /></svg>
        </button>
        
        <!-- Indicators (Dots) -->
        <div class="absolute bottom-4 left-8 flex gap-2" id="carousel-indicators">
            <button class="indicator-dot w-2.5 h-2.5 rounded-full bg-white opacity-100 transition-all duration-300" data-slide="0"></button>
            <button class="indicator-dot w-2 h-2 rounded-full bg-white opacity-40 transition-all duration-300" data-slide="1"></button>
            <button class="indicator-dot w-2 h-2 rounded-full bg-white opacity-40 transition-all duration-300" data-slide="2"></button>
        </div>
    </div>
    
    <!-- Highlight Promo Widget (Right - 1 Col) -->
    <div class="bg-gradient-to-br from-emerald-950 to-slate-900 border border-emerald-900/50 shadow-sm rounded-2xl p-5 text-white flex flex-col justify-between h-[340px] relative overflow-hidden">
        <!-- Glowing background light -->
        <div class="absolute -right-16 -top-16 w-36 h-36 bg-emerald-500 rounded-full filter blur-[60px] opacity-20 pointer-events-none"></div>

        <div class="relative">
            <div class="flex justify-between items-center mb-4">
                <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest flex items-center gap-1.5">
                    <span class="w-2 h-2 bg-red-500 rounded-full"></span>
                    Flash Sale
                </span>
                <!-- Countdown Timer -->
                <div class="flex gap-1 text-[11px] font-bold text-white font-mono" id="flash-sale-timer">
                    <span class="bg-red-600 px-1.5 py-0.5 rounded" id="timer-h">02</span>:
                    <span class="bg-red-600 px-1.5 py-0.5 rounded" id="timer-m">45</span>:
                    <span class="bg-red-600 px-1.5 py-0.5 rounded" id="timer-s">12</span>
                </div>
            </div>
            
            <!-- Highlight Product Content -->
            @if(isset($highlightProduct))
                <div class="flex items-center gap-3 bg-white/5 border border-white/10 rounded-xl p-3 mb-4 backdrop-blur-sm">
                    <div class="w-16 h-16 bg-white/95 rounded-lg overflow-hidden flex-shrink-0 p-1 flex items-center justify-center">
                        @if($highlightProduct->image)
                            <img src="{{ asset($highlightProduct->image) }}" class="max-w-full max-h-full object-contain rounded">
                        @endif
                    </div>
                    <div class="flex-grow min-w-0">
                        <h4 class="text-xs font-bold truncate">{{ $highlightProduct->name }}</h4>
                        <div class="flex items-center gap-1.5 mt-1">
                            <span class="bg-red-500/20 text-red-400 text-[10px] font-bold px-1 py-0.5 rounded">15% OFF</span>
                            <span class="text-[10px] text-white/50 line-through font-mono">Rp {{ number_format($highlightProduct->price * 1.15, 0, ',', '.') }}</span>
                        </div>
                        <div class="text-sm font-black text-emerald-400 mt-0.5 font-mono">Rp {{ number_format($highlightProduct->price, 0, ',', '.') }}</div>
                    </div>
                </div>
                
                <!-- Stock Progress Bar -->
                <div>
                    <div class="flex justify-between text-[10px] text-white/60 mb-1 font-medium">
                        <span>Tersisa 3 kuota</span>
                        <span>Segera Habis!</span>
                    </div>
                    <div class="w-full bg-white/15 h-2 rounded-full overflow-hidden">
                        <div class="bg-emerald-500 h-full w-[70%]" style="width: 70%"></div>
                    </div>
                </div>
            @endif
        </div>
        
        @if(isset($highlightProduct))
            <a href="{{ route('products.show', $highlightProduct->id) }}" class="w-full text-center py-2.5 bg-emerald-500 hover:bg-emerald-400 transition-colors text-white font-bold text-xs rounded-xl shadow-lg shadow-emerald-500/25">
                Ambil Promo Sekarang
            </a>
        @endif
    </div>
</div>

<div id="katalog" class="scroll-mt-24"></div>

<!-- Category Grid -->
@if(isset($categories) && count($categories) > 0)
<style>
    .hide-scrollbar::-webkit-scrollbar {
        display: none;
    }
    .hide-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>
<div class="mb-10 bg-white shadow-sm border border-gray-100 rounded-xl overflow-hidden">
    <div class="border-b border-gray-100 px-6 py-4">
        <h2 class="text-sm font-bold text-gray-500 tracking-wider">KATEGORI</h2>
    </div>
    
    <div class="w-full">
        <div class="w-full overflow-x-auto hide-scrollbar">
            <div class="flex py-6 px-4 gap-4 sm:gap-8 justify-center min-w-max mx-auto">
            <a href="{{ route('home') }}" class="flex-shrink-0 flex flex-col items-center justify-start w-24 sm:w-28 group">
                <div class="w-16 h-16 rounded-full bg-white flex items-center justify-center mb-3 transition-all border {{ !request('category') ? 'border-primary shadow-md ring-2 ring-primary/20' : 'border-gray-200 group-hover:border-primary group-hover:shadow-md' }}">
                    <svg class="w-8 h-8 {{ !request('category') ? 'text-primary' : 'text-gray-500 group-hover:text-primary' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                </div>
                <span class="text-sm text-center {{ !request('category') ? 'text-primary font-bold' : 'text-gray-600 group-hover:text-primary font-medium' }}">Semua Produk</span>
            </a>
            
            @foreach($categories as $cat)
            @php
                $isActive = request('category') == $cat;
                $iconPath = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />'; // default
                
                if ($cat == 'Voucher Game') {
                    $iconPath = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />';
                } elseif ($cat == 'Musik & Hiburan') {
                    $iconPath = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />';
                } elseif ($cat == 'Software & Produktivitas') {
                    $iconPath = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />';
                } elseif ($cat == 'Produk Digital Edukasi') {
                    $iconPath = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />';
                } elseif ($cat == 'Pulsa & Tagihan') {
                    $iconPath = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />';
                }
            @endphp
            <a href="{{ route('home', ['category' => $cat]) }}" class="flex-shrink-0 flex flex-col items-center justify-start w-24 sm:w-28 group">
                <div class="w-16 h-16 rounded-full bg-white flex items-center justify-center mb-3 transition-all border {{ $isActive ? 'border-primary shadow-md ring-2 ring-primary/20' : 'border-gray-200 group-hover:border-primary group-hover:shadow-md' }}">
                    <svg class="w-8 h-8 {{ $isActive ? 'text-primary' : 'text-gray-500 group-hover:text-primary' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        {!! $iconPath !!}
                    </svg>
                </div>
                <span class="text-sm text-center leading-tight {{ $isActive ? 'text-primary font-bold' : 'text-gray-600 group-hover:text-primary font-medium' }}">{{ $cat }}</span>
            </a>
            @endforeach
            </div>
        </div>
    </div>
</div>

<div class="flex items-center justify-between mb-6 border-b border-gray-100 pb-4">
    <h3 class="text-xl font-bold text-gray-900">
        {{ request('category') ? request('category') : 'Semua Produk' }}
    </h3>
    <span class="text-sm text-gray-500">{{ $products->count() }} produk ditemukan</span>
</div>
@endif

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    @forelse($products as $product)
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow flex flex-col h-full group">
        <!-- Image placeholder if null -->
        <a href="{{ route('products.show', $product->id) }}" class="block aspect-square bg-slate-50 relative overflow-hidden flex items-center justify-center p-3 border-b border-gray-50">
            @if($product->image)
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="max-w-full max-h-full object-contain rounded-lg group-hover:scale-105 transition-transform duration-300 shadow-sm">
            @else
                <div class="w-full h-full flex flex-col items-center justify-center text-gray-400 group-hover:scale-105 transition-transform duration-300">
                    <svg class="w-12 h-12 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="text-xs font-medium">No Image</span>
                </div>
            @endif
        </a>
        
        <!-- Content -->
        <div class="p-4 flex flex-col flex-grow">
            <a href="{{ route('products.show', $product->id) }}" class="text-sm font-medium text-gray-900 line-clamp-2 hover:text-primary transition-colors mb-1">
                {{ $product->name }}
            </a>
            <div class="mt-auto pt-4 flex items-center justify-between">
                <span class="text-lg font-bold text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                <span class="text-xs font-medium px-2 py-1 bg-green-50 text-green-700 rounded-md">
                    Stok: {{ $product->stock }}
                </span>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full py-12 text-center text-gray-500">
        <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
        </svg>
        <p class="text-lg font-medium text-gray-900">Belum ada produk</p>
        <p class="text-sm">Produk digital akan segera ditambahkan.</p>
    </div>
    @endforelse
</div>

<!-- Pagination -->
{{ $products->links('partials.pagination') }}

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- CAROUSEL SLIDER LOGIC ---
        const slides = document.querySelectorAll('.carousel-slide');
        const dots = document.querySelectorAll('.indicator-dot');
        const prevBtn = document.getElementById('prev-slide');
        const nextBtn = document.getElementById('next-slide');
        let currentSlide = 0;
        let slideInterval;

        function showSlide(index) {
            // Normalize index
            if (index >= slides.length) currentSlide = 0;
            else if (index < 0) currentSlide = slides.length - 1;
            else currentSlide = index;

            // Update opacity of slides
            slides.forEach((slide, i) => {
                if (i === currentSlide) {
                    slide.classList.remove('opacity-0', 'pointer-events-none');
                    slide.classList.add('opacity-100');
                } else {
                    slide.classList.remove('opacity-100');
                    slide.classList.add('opacity-0', 'pointer-events-none');
                }
            });

            // Update dots active style
            dots.forEach((dot, i) => {
                if (i === currentSlide) {
                    dot.classList.remove('w-2', 'opacity-40');
                    dot.classList.add('w-2.5', 'h-2.5', 'opacity-100');
                } else {
                    dot.classList.remove('w-2.5', 'h-2.5', 'opacity-100');
                    dot.classList.add('w-2', 'opacity-40');
                }
            });
        }

        function nextSlide() {
            showSlide(currentSlide + 1);
        }

        function prevSlide() {
            showSlide(currentSlide - 1);
        }

        function startAutoplay() {
            stopAutoplay();
            slideInterval = setInterval(nextSlide, 5000); // slide changes every 5 seconds
        }

        function stopAutoplay() {
            if (slideInterval) clearInterval(slideInterval);
        }

        // Event listeners for navigation controls
        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                nextSlide();
                startAutoplay();
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                prevSlide();
                startAutoplay();
            });
        }

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                showSlide(index);
                startAutoplay();
            });
        });

        // Initialize carousel autoplay
        if (slides.length > 0) {
            showSlide(0);
            startAutoplay();
            
            // Stop autoplay when mouse is over carousel
            const container = document.getElementById('carousel-container').parentElement;
            container.addEventListener('mouseenter', stopAutoplay);
            container.addEventListener('mouseleave', startAutoplay);
        }

        // --- FLASH SALE COUNTDOWN TIMER ---
        const timerH = document.getElementById('timer-h');
        const timerM = document.getElementById('timer-m');
        const timerS = document.getElementById('timer-s');

        function updateCountdown() {
            const now = new Date();
            // Set target to end of today
            const target = new Date(now.getFullYear(), now.getMonth(), now.getDate(), 23, 59, 59);
            const diff = target - now;

            if (diff <= 0) {
                // Reset to tomorrow
                if (timerH) timerH.innerText = "00";
                if (timerM) timerM.innerText = "00";
                if (timerS) timerS.innerText = "00";
                return;
            }

            const h = Math.floor(diff / (1000 * 60 * 60));
            const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const s = Math.floor((diff % (1000 * 60)) / 1000);

            if (timerH) timerH.innerText = String(h).padStart(2, '0');
            if (timerM) timerM.innerText = String(m).padStart(2, '0');
            if (timerS) timerS.innerText = String(s).padStart(2, '0');
        }

        // Update timer every second
        setInterval(updateCountdown, 1000);
        updateCountdown(); // run once immediately
    });
</script>
@endpush
@endsection
