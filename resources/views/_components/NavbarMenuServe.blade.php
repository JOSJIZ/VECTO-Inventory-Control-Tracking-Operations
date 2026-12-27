@php
    $currentPage = match (true) {
        request()->routeIs('administrator_serve.users') => 'Pengguna',
        request()->routeIs('administrator_serve.perusahaan') => 'Perusahaan',
        request()->routeIs('administrator_serve.role') => 'Role Control',
        default => 'Dashboard',
    };
@endphp

<header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
    <div class="flex h-20 items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">

        {{-- Kiri: tombol sidebar (HP) + breadcrumb --}}
        <div class="flex min-w-0 items-center gap-3">
            <button id="sidebarToggle" type="button" aria-label="Buka navigasi" aria-controls="dashboardSidebar"
                class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#0b1b3a] text-white transition hover:bg-[#12285a] lg:hidden">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    aria-hidden="true">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <div class="hidden min-w-0 text-sm text-slate-400 sm:block">
                <a href="{{ route('administrator_serve.home') }}" class="transition hover:text-orange-600">Workspace</a>
                <span class="mx-1">/</span>
                <span class="font-bold text-[#0b1b3a]">{{ $currentPage }}</span>
            </div>
            <span class="truncate text-sm font-bold text-[#0b1b3a] sm:hidden">{{ $currentPage }}</span>
        </div>

        {{-- Kanan: search, notifikasi, profil, keluar --}}
        <div class="flex items-center gap-2 sm:gap-4">
            <label class="relative hidden md:block">
                <span class="sr-only">Cari data</span>
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-4-4" />
                </svg>
                <input type="search" placeholder="Cari sesuatu..."
                    class="w-56 rounded-xl border border-slate-200 bg-slate-100 py-2.5 pl-9 pr-3 text-xs outline-none transition placeholder:text-slate-400 focus:border-orange-400 focus:bg-white focus:ring-4 focus:ring-orange-100">
            </label>

            <button type="button" aria-label="Notifikasi"
                class="relative flex h-10 w-10 items-center justify-center rounded-xl text-slate-500 transition hover:bg-orange-50 hover:text-orange-600">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    aria-hidden="true">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4" />
                </svg>
                <span class="absolute right-2 top-2 h-2 w-2 rounded-full border-2 border-white bg-orange-500"></span>
            </button>

            <span class="hidden h-9 w-px bg-slate-200 sm:block"></span>
            <div class="flex items-center gap-2.5">
                <span
                    class="flex h-9 w-9 items-center justify-center rounded-full bg-orange-500 text-xs font-bold text-white shadow-md shadow-orange-500/30">AD</span>
                <span class="hidden sm:block"><span class="block text-xs font-bold text-[#0b1b3a]">Admin
                        VECTO</span><span class="mt-0.5 block text-[11px] text-slate-500">Administrator</span></span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600 focus:outline-none focus:ring-4 focus:ring-red-100"
                        aria-label="Keluar dari akun">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            aria-hidden="true">
                            <path d="M10 17l5-5-5-5M15 12H3" />
                            <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" />
                        </svg>
                        <span class="hidden sm:inline">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>