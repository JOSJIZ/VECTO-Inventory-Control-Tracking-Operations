@php
    $currentPage = match (true) {
        request()->routeIs('administrator_client.users') => 'Pengguna',
        request()->routeIs('administrator_client.perusahaan') => 'Perusahaan',
        request()->routeIs('administrator_client.role') => 'Role',
        request()->routeIs('administrator_client.inventory') => 'Inventory',
        request()->routeIs('administrator_client.accounting') => 'Accounting',
        default => 'Dashboard',
    };
    $user = auth()->user();
    $initials = collect(explode(' ', trim($user?->nama ?? 'Client')))
        ->filter()
        ->take(2)
        ->map(fn($part) => mb_substr($part, 0, 1))
        ->implode('');
@endphp

<header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">
    <div class="flex h-20 items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <div class="flex min-w-0 items-center gap-3">
            <button id="clientSidebarToggle" type="button" aria-label="Buka navigasi" aria-controls="clientSidebar"
                class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 lg:hidden">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    aria-hidden="true">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <div class="hidden min-w-0 text-sm text-slate-400 sm:block">
                <a href="{{ route('administrator_client.home') }}" class="transition hover:text-orange-600">Client</a>
                <span class="mx-1">/</span>
                <span class="font-semibold text-slate-700">{{ $currentPage }}</span>
            </div>
            <span class="truncate text-sm font-semibold text-slate-800 sm:hidden">{{ $currentPage }}</span>
        </div>

        <div class="flex items-center gap-2 sm:gap-4">
            <span class="hidden h-9 w-px bg-slate-200 sm:block"></span>
            <span
                class="flex h-9 w-9 items-center justify-center rounded-full bg-orange-100 text-xs font-bold uppercase text-orange-700">{{ $initials }}</span>
            <span class="hidden sm:block">
                <span class="block text-xs font-semibold text-slate-800">{{ $user?->nama ?? 'Pengguna' }}</span>
                <span class="mt-0.5 block text-[11px] text-slate-500">Client</span>
            </span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl border border-red-100 px-3 py-2 text-xs font-semibold text-red-600 transition hover:border-red-200 hover:bg-red-50 focus:outline-none focus:ring-4 focus:ring-red-100"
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
</header>
