{{-- Lapisan gelap di belakang sidebar saat dibuka di HP --}}
<<<<<<< HEAD
<div id="sidebarBackdrop" class="fixed inset-0 z-40 hidden bg-slate-950/60 backdrop-blur-sm lg:hidden" aria-hidden="true">
</div>
=======
<div id="sidebarBackdrop" class="fixed inset-0 z-40 hidden bg-slate-950/40 backdrop-blur-sm lg:hidden" aria-hidden="true"></div>
>>>>>>> 7124d4e8e24c45f03d67b415d65c0b33f886bdb3

{{-- ============ SIDEBAR (latar putih, teks gelap, aksen oranye) ============ --}}
<aside id="dashboardSidebar"
    class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-orange-100 bg-white transition-transform duration-300 lg:static lg:z-auto lg:translate-x-0">

    {{-- Logo --}}
    <div class="flex h-20 items-center gap-3 border-b border-orange-100 px-6">
        <span
            class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-500 text-white shadow-lg shadow-orange-500/30">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                aria-hidden="true">
                <path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z" />
                <path d="m4.5 7.8 7.5 4.3 7.5-4.3M12 12v9" />
            </svg>
        </span>
        <a href="{{ route('administrator_serve.home') }}"
<<<<<<< HEAD
            class="text-xl font-extrabold tracking-[.18em] text-white">VECTO<span class="text-orange-500">.</span></a>
=======
            class="text-xl font-extrabold tracking-[.18em] text-slate-900">VECTO<span
                class="text-orange-500">.</span></a>
>>>>>>> 7124d4e8e24c45f03d67b415d65c0b33f886bdb3
    </div>

    {{-- Menu navigasi --}}
    <div class="px-4 pt-6">
        <p class="px-3 text-[10px] font-bold uppercase tracking-[.16em] text-orange-500">Manajemen</p>
        <nav class="mt-3 space-y-1.5" aria-label="Menu manajemen">

            {{-- Menu: Dashboard --}}
            <a href="{{ route('administrator_serve.home') }}" @class([
                'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition',
                'bg-orange-500 font-semibold text-white shadow-lg shadow-orange-500/25' => request()->routeIs(
                    'administrator_serve.home'),
                'font-medium text-slate-700 hover:bg-orange-50 hover:text-orange-600' => !request()->routeIs(
                    'administrator_serve.home'),
            ])
                @if (request()->routeIs('administrator_serve.home')) aria-current="page" @endif>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    aria-hidden="true">
                    <rect x="3" y="3" width="8" height="8" rx="2" />
                    <rect x="13" y="3" width="8" height="5" rx="2" />
                    <rect x="13" y="10" width="8" height="11" rx="2" />
                    <rect x="3" y="13" width="8" height="8" rx="2" />
                </svg>
                Dashboard
            </a>

            {{-- Menu: Pengguna --}}
            <a href="{{ route('administrator_serve.users') }}" @class([
                'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition',
                'bg-orange-500 font-semibold text-white shadow-lg shadow-orange-500/25' => request()->routeIs(
                    'administrator_serve.users'),
                'font-medium text-slate-700 hover:bg-orange-50 hover:text-orange-600' => !request()->routeIs(
                    'administrator_serve.users'),
            ])
                @if (request()->routeIs('administrator_serve.users')) aria-current="page" @endif>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    aria-hidden="true">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                    <circle cx="10" cy="7" r="4" />
                    <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
                Pengguna
            </a>

            {{-- Menu: Perusahaan --}}
            <a href="{{ route('administrator_serve.perusahaan') }}" @class([
                'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition',
                'bg-orange-500 font-semibold text-white shadow-lg shadow-orange-500/25' => request()->routeIs(
                    'administrator_serve.perusahaan'),
                'font-medium text-slate-700 hover:bg-orange-50 hover:text-orange-600' => !request()->routeIs(
                    'administrator_serve.perusahaan'),
            ])
                @if (request()->routeIs('administrator_serve.perusahaan')) aria-current="page" @endif>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    aria-hidden="true">
                    <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4" />
                    <path d="M8 9v.01M8 12v.01M8 15v.01M8 18v.01M16 14v.01M16 17v.01" />
                </svg>
                Perusahaan
            </a>

            {{-- Menu: Role Control --}}
            <a href="{{ route('administrator_serve.role') }}" @class([
                'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition',
                'bg-orange-500 font-semibold text-white shadow-lg shadow-orange-500/25' => request()->routeIs(
                    'administrator_serve.role'),
                'font-medium text-slate-700 hover:bg-orange-50 hover:text-orange-600' => !request()->routeIs(
                    'administrator_serve.role'),
            ])
                @if (request()->routeIs('administrator_serve.role')) aria-current="page" @endif>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    aria-hidden="true">
                    <path d="M12 3 4 6v5c0 5 3.4 8.5 8 10 4.6-1.5 8-5 8-10V6l-8-3Z" />
                    <path d="m9 12 2 2 4-4" />
                </svg>
                Role Control
            </a>
        </nav>
    </div>

    {{-- Kartu paket di bagian bawah sidebar --}}
    <div class="mt-auto p-4">
        <div class="rounded-2xl border border-orange-100 bg-orange-50/60 p-4">
            <div class="flex items-center gap-3">
                <span
                    class="flex h-9 w-9 items-center justify-center rounded-full bg-orange-500 text-xs font-bold text-white">VA</span>
                <div class="min-w-0">
                    <p class="truncate text-xs font-semibold text-slate-800">Paket Premium</p>
                    <p class="mt-0.5 text-[11px] text-slate-500">Aktif · diperpanjang bulanan</p>
                </div>
            </div>
<<<<<<< HEAD
            <a href="#paket"
                class="mt-3 block text-xs font-semibold text-orange-400 transition hover:text-orange-300">Kelola
=======
            <a href="#paket" class="mt-3 block text-xs font-semibold text-orange-600 transition hover:text-orange-700">Kelola
>>>>>>> 7124d4e8e24c45f03d67b415d65c0b33f886bdb3
                paket <span aria-hidden="true">→</span></a>
        </div>
    </div>
</aside>
