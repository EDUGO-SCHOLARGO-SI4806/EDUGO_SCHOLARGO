<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Mitra') - ScholarGO</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                        },
                        navy: {
                            800: '#111c2e',
                            900: '#0c1524',
                            950: '#080d17',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-800 antialiased flex min-h-screen">

    @php
        $authUser = auth()->user();
        $isOrganizer = $authUser?->isOrganizer();
        $portalTitle = $isOrganizer ? 'Portal Penyelenggara' : 'Portal Admin';
        $dashboardRoute = $isOrganizer ? route('admin.scholarships.index') : route('admin.dashboard');
    @endphp

    <!-- Sidebar Mitra / Admin -->
    {{-- Setinggi layar dan menempel, supaya tombol Keluar di bawah selalu terlihat --}}
    <aside class="w-64 h-screen sticky top-0 bg-navy-900 text-gray-300 flex-col justify-between hidden md:flex shrink-0">
        <div class="flex-1 min-h-0 overflow-y-auto">
            <!-- Logo Header -->
            <div class="px-6 py-6 border-b border-navy-800 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-brand-600 flex items-center justify-center text-white shadow-lg shadow-brand-600/30">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-white tracking-tight">Scholar<span class="text-brand-500">GO</span></h1>
                    <p class="text-[10px] uppercase tracking-wider text-gray-400 font-semibold">{{ $portalTitle }}</p>
                </div>
            </div>

            <!-- Organization / User Card -->
            <div class="mx-4 my-4 p-3 bg-navy-800/60 rounded-xl border border-navy-800 text-xs">
                @if($isOrganizer)
                    <p class="text-gray-400 text-[10px] uppercase font-semibold">Instansi / Mitra</p>
                    <p class="font-semibold text-white truncate">{{ $authUser?->organizerProfile?->institution_name ?? $authUser?->name ?? 'Mitra Penyelenggara' }}</p>
                @else
                    <p class="text-gray-400 text-[10px] uppercase font-semibold">Administrator</p>
                    <p class="font-semibold text-white truncate">{{ $authUser?->name ?? 'Admin ScholarGO' }}</p>
                @endif
            </div>

            <!-- Navigation Links -->
            <nav class="px-3 space-y-1.5 text-sm">
                @if($isOrganizer)
                    {{-- Navigasi Khusus Penyelenggara: Dokumen Legalitas, Katalog Beasiswa, Persyaratan & Kuota --}}
                    <a href="{{ route('admin.scholarships.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-gray-400 hover:text-white hover:bg-navy-800/80 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('organizer.documents.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('organizer.documents.*') ? 'bg-brand-600 text-white font-medium shadow-md shadow-brand-600/30' : 'text-gray-400 hover:text-white hover:bg-navy-800/80 transition' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        <span>Dokumen Legalitas</span>
                    </a>

                    <a href="{{ route('admin.scholarships.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.scholarships.*') ? 'bg-brand-600 text-white font-medium shadow-md shadow-brand-600/30' : 'text-gray-400 hover:text-white hover:bg-navy-800/80 transition' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                        <span>Katalog Beasiswa</span>
                    </a>

                    <a href="{{ route('requirements.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('requirements.*') ? 'bg-brand-600 text-white font-medium shadow-md shadow-brand-600/30' : 'text-gray-400 hover:text-white hover:bg-navy-800/80 transition' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                        <span>Persyaratan & Kuota</span>
                    </a>

                    <a href="{{ route('applicants.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('applicants.*') ? 'bg-brand-600 text-white font-medium shadow-md shadow-brand-600/30' : 'text-gray-400 hover:text-white hover:bg-navy-800/80 transition' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        <span>Data Pendaftar</span>
                    </a>

                    <a href="#" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-gray-400 hover:text-white hover:bg-navy-800/80 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        <span>Pengaturan</span>
                    </a>
                @else
                    {{-- Navigasi Khusus Admin (Dashboard, Manajemen Akun, Laporan) --}}
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-brand-600 text-white font-medium shadow-md shadow-brand-600/30' : 'text-gray-400 hover:text-white hover:bg-navy-800/80 transition' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('admin.accounts.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.accounts.*') ? 'bg-brand-600 text-white font-medium shadow-md shadow-brand-600/30' : 'text-gray-400 hover:text-white hover:bg-navy-800/80 transition' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                        <span>Manajemen Akun</span>
                    </a>

                    <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.reports.*') ? 'bg-brand-600 text-white font-medium shadow-md shadow-brand-600/30' : 'text-gray-400 hover:text-white hover:bg-navy-800/80 transition' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6m4 6V7m4 10v-3M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                        <span>Laporan Pendaftaran</span>
                    </a>

                    <a href="#" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-gray-400 hover:text-white hover:bg-navy-800/80 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        <span>Pengaturan</span>
                    </a>
                @endif
            </nav>
        </div>

        <!-- User Profile Footer -->
        <div class="p-4 border-t border-navy-800 flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-brand-700 text-white flex items-center justify-center font-bold text-xs uppercase">
                    {{ \Illuminate\Support\Str::of($authUser?->name ?? 'User')->substr(0, 2)->upper() }}
                </div>
                <div class="text-xs">
                    <p class="font-semibold text-white truncate max-w-[100px]">{{ $authUser?->name ?? 'Pengguna' }}</p>
                    <p class="text-gray-400 text-[10px]">{{ $isOrganizer ? 'Penyelenggara Mitra' : ($authUser?->roleLabel() ?? 'Administrator') }}</p>
                </div>
            </div>
            @auth
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="flex items-center gap-1.5 text-xs font-semibold text-gray-300 hover:text-rose-400 transition p-1.5 rounded-lg hover:bg-navy-800" title="Keluar / Logout">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a2 2 0 01-2-2V7a2 2 0 012-2h4a3 3 0 013 3v1" /></svg>
                    Keluar
                </button>
            </form>
            @endauth
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Topbar Header -->
        <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center gap-3 text-sm text-gray-500">
                <a href="{{ $dashboardRoute }}" class="hover:text-brand-600 font-medium">{{ $portalTitle }}</a>
                <span>/</span>
                <span class="text-gray-900 font-semibold">@yield('breadcrumb', 'Dashboard')</span>
            </div>

            <div class="flex items-center gap-4">
                <div class="hidden sm:flex items-center gap-2 bg-gray-100 text-gray-700 text-xs px-3 py-1.5 rounded-full font-medium">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    <span>Periode Aktif 2026</span>
                </div>
                <button class="relative p-2 text-gray-400 hover:text-gray-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full"></span>
                </button>
                @auth
                {{-- Sidebar disembunyikan di layar kecil, jadi tombol Keluar ditaruh di sini --}}
                <form action="{{ route('logout') }}" method="POST" class="md:hidden">
                    @csrf
                    <button type="submit" class="text-sm font-semibold text-rose-600 hover:text-rose-700 p-1.5">Keluar</button>
                </form>
                @endauth
            </div>
        </header>

        <!-- Dynamic Body Content -->
        <main class="flex-1 p-6 md:p-8 bg-gray-50/80">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>