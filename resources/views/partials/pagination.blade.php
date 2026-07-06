@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-between mt-10 px-6 py-4 bg-white/40 border border-gray-200/40 backdrop-blur-md rounded-2xl shadow-sm">
        <!-- Mobile Navigation -->
        <div class="flex justify-between flex-1 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center px-4 py-2 text-xs font-bold text-gray-400 bg-white/10 rounded-xl cursor-default select-none">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="inline-flex items-center px-4 py-2 text-xs font-bold text-emerald-700 bg-emerald-500/10 hover:bg-emerald-500/20 rounded-xl transition-all duration-200">
                    Sebelumnya
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="inline-flex items-center px-4 py-2 text-xs font-bold text-emerald-700 bg-emerald-500/10 hover:bg-emerald-500/20 rounded-xl transition-all duration-200">
                    Berikutnya
                </a>
            @else
                <span class="inline-flex items-center px-4 py-2 text-xs font-bold text-gray-400 bg-white/10 rounded-xl cursor-default select-none">
                    Berikutnya
                </span>
            @endif
        </div>

        <!-- Desktop Navigation -->
        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs text-gray-500 font-medium">
                    Menampilkan <span class="font-bold text-gray-900">{{ $paginator->firstItem() }}</span> hingga <span class="font-bold text-gray-900">{{ $paginator->lastItem() }}</span> dari <span class="font-bold text-gray-900">{{ $paginator->total() }}</span> produk
                </p>
            </div>

            <div>
                <span class="relative z-0 inline-flex gap-1.5">
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <span class="relative inline-flex items-center p-2 text-sm font-medium text-gray-300 bg-white/10 rounded-xl cursor-default" aria-disabled="true">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" /></svg>
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" class="relative inline-flex items-center p-2 text-sm font-medium text-gray-600 hover:text-emerald-700 bg-white/20 hover:bg-emerald-500/10 rounded-xl transition-all duration-200" rel="prev">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" /></svg>
                        </a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <span class="relative inline-flex items-center px-3.5 py-1.5 text-xs font-semibold text-gray-400 bg-white/10 rounded-xl cursor-default select-none">{{ $element }}</span>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span class="relative inline-flex items-center px-3.5 py-1.5 text-xs font-extrabold text-white bg-emerald-600 rounded-xl shadow-md shadow-emerald-600/20 z-10 select-none">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="relative inline-flex items-center px-3.5 py-1.5 text-xs font-semibold text-gray-600 hover:text-emerald-700 bg-white/20 hover:bg-emerald-500/10 rounded-xl transition-all duration-200">{{ $page }}</a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" class="relative inline-flex items-center p-2 text-sm font-medium text-gray-600 hover:text-emerald-700 bg-white/20 hover:bg-emerald-500/10 rounded-xl transition-all duration-200" rel="next">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" /></svg>
                        </a>
                    @else
                        <span class="relative inline-flex items-center p-2 text-sm font-medium text-gray-300 bg-white/10 rounded-xl cursor-default" aria-disabled="true">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" /></svg>
                        </span>
                    @endif
                </span>
            </div>
        </div>
    </nav>
@endif
