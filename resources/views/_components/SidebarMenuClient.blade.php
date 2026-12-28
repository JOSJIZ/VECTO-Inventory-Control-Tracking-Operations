{{-- Lapisan gelap di belakang sidebar saat dibuka di HP --}}
<div id="clientSidebarBackdrop" class="fixed inset-0 z-40 hidden bg-slate-950/40 backdrop-blur-sm lg:hidden" aria-hidden="true"></div>

{{-- ============ SIDEBAR CLIENT (latar putih, teks gelap, aksen oranye) ============ --}}
<aside id="clientSidebar"
    class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-orange-100 bg-white transition-transform duration-300 lg:static lg:z-auto lg:translate-x-0">

    {{-- Logo + label Client --}}
    <div class="flex h-20 items-center gap-3 border-b border-orange-100 px-6">
        <span
            class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-500 text-white shadow-lg shadow-orange-500/30">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                aria-hidden="true">
                <path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z" />
                <path d="m4.5 7.8 7.5 4.3 7.5-4.3M12 12v9" />
            </svg>
        </span>
        <a href="{{ route('administrator_client.home') }}"
            class="text-xl font-extrabold tracking-[.18em] text-slate-900">VECTO<span
                class="text-orange-500">.</span></a>
        <span
            class="rounded-md bg-orange-100 px-2 py-1 text-[10px] font-bold uppercase tracking-wide text-orange-700">Client</span>
    </div>

    @php
        $clientServiceRunning = request()->attributes->get('client_company')?->status_operasional === 'berjalan';
        $clientMenu = [
            [
                'route' => 'administrator_client.home',
                'url' => '/administrator-client',
                'label' => 'Dashboard',
                'icon' => 'M3 3h8v8H3zM13 3h8v5h-8zM13 10h8v11h-8zM3 13h8v8H3z',
            ],
            [
                'route' => 'administrator_client.perusahaan',
                'url' => '/administrator-client/perusahaan',
                'label' => 'Perusahaan',
                'icon' => 'M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M8 9v.01M8 12v.01M8 15v.01M16 14v.01',
            ],
            [
                'route' => 'administrator_client.users',
                'url' => '/administrator-client/users',
                'label' => 'Pengguna',
                'icon' =>
                    'M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75',
            ],
            [
                'route' => 'administrator_client.role',
                'url' => '/administrator-client/role',
                'label' => 'Role',
                'icon' => 'M12 3 4 6v5c0 5 3.4 8.5 8 10 4.6-1.5 8-5 8-10V6l-8-3ZM9 12l2 2 4-4',
            ],
            [
                'route' => 'administrator_client.inventory',
                'url' => '/administrator-client/inventory',
                'label' => 'Inventory',
                'icon' => 'm12 3 9 5-9 5-9-5 9-5ZM3 12l9 5 9-5M3 16l9 5 9-5',
            ],
            [
                'route' => 'administrator_client.accounting',
                'url' => '/administrator-client/accounting',
                'label' => 'Accounting',
                'icon' => 'M4 4h16v16H4zM8 8h8M8 12h8M8 16h4',
            ],
        ];
    @endphp

    {{-- Menu navigasi --}}
    <div class="px-4 pt-6">
        <p class="px-3 text-[10px] font-bold uppercase tracking-[.16em] text-orange-500">Client workspace</p>
        <nav class="mt-3 space-y-1.5" aria-label="Menu client">
            @foreach ($clientMenu as $menu)
                @php
                    $menuEnabled = $menu['route'] === 'administrator_client.home' || $clientServiceRunning;
                    $menuActive = request()->routeIs($menu['route']);
                @endphp
                <a @if ($menuEnabled) href="{{ url($menu['url']) }}" @endif @class([
                    'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition',
                    'bg-orange-500 font-semibold text-white shadow-lg shadow-orange-500/25' => $menuActive,
                    'font-medium text-slate-700 hover:bg-orange-50 hover:text-orange-600' =>
                        $menuEnabled && !$menuActive,
                    'cursor-not-allowed text-slate-400 opacity-60' => !$menuEnabled,
                ])
                    @if ($menuActive) aria-current="page" @endif
                    @if (!$menuEnabled) aria-disabled="true" tabindex="-1" @endif>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        aria-hidden="true">
                        <path d="{{ $menu['icon'] }}" />
                    </svg>
                    {{ $menu['label'] }}
                </a>
            @endforeach
        </nav>
    </div>

    {{-- Kartu info akses di bawah sidebar --}}
    <div class="mt-auto p-4">
        <div class="rounded-2xl border border-orange-100 bg-orange-50/60 p-4">
            <p class="text-[10px] font-bold uppercase tracking-[.14em] text-orange-600">Akses client</p>
            @if ($clientServiceRunning)
                <p class="mt-2 text-xs leading-5 text-slate-600">Data pengguna dan role hanya menampilkan data
                    perusahaan Anda.</p>
            @else
                <p class="mt-2 text-xs leading-5 text-amber-700">Menu selain Dashboard dikunci sampai layanan berjalan.
                </p>
            @endif
        </div>
    </div>
</aside>