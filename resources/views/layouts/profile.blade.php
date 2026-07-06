@extends('layouts.store')

@section('title', $title ?? 'Profil Pengguna')

@section('content')
<div class="flex flex-col md:flex-row gap-8">
    <!-- Sidebar -->
    <div class="w-full md:w-1/4">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden sticky top-24">
            <div class="p-6 border-b border-gray-100 bg-gray-50 flex items-center gap-4">
                <div class="w-12 h-12 bg-primary rounded-full flex items-center justify-center text-white text-xl font-bold shadow-sm">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div>
                    <h2 class="font-bold text-gray-900">{{ Auth::user()->name }}</h2>
                    <p class="text-sm text-gray-500">{{ Auth::user()->email }}</p>
                </div>
            </div>
            <nav class="flex flex-col p-2">
                <a href="{{ route('profile.edit') }}" class="px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('profile.edit') ? 'bg-green-50 text-primary' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Akun Saya
                    </div>
                </a>
                <a href="{{ route('user.orders') }}" class="px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('user.orders') ? 'bg-green-50 text-primary' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        Pesanan Saya
                    </div>
                </a>
                <a href="{{ route('user.complaints') }}" class="px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('user.complaints') || request()->routeIs('user.complaints.*') ? 'bg-green-50 text-primary' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        Komplain
                    </div>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="mt-2 pt-2 border-t border-gray-100">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-3 text-sm font-medium text-red-600 rounded-lg hover:bg-red-50 transition-colors flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Keluar
                    </button>
                </form>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <div class="w-full md:w-3/4">
        @yield('profile_content')
    </div>
</div>
@endsection
