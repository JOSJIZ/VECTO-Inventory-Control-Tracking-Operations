@php
    $cards = [
        [
            'label' => 'Total perusahaan',
            'value' => $totalPerusahaan,
            'desc' => 'Terdaftar di sistem',
            'icon' =>
                'M2.25 21h19.5M3.75 3v18m16.5-18v18M6.75 6.75h3m-3 3.75h3m-3 3.75h3m4.5-7.5h3m-3 3.75h3m-3 3.75h3',
            'iconBg' => 'bg-orange-100 text-orange-600',
            'valueColor' => 'text-[#0b1b3a]',
        ],
        [
            'label' => 'Total pengguna',
            'value' => $totalPengguna,
            'desc' => 'Akun yang terdaftar',
            'icon' =>
                'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z',
            'iconBg' => 'bg-orange-100 text-orange-600',
            'valueColor' => 'text-[#0b1b3a]',
        ],
        [
            'label' => 'Total role',
            'value' => $totalRole,
            'desc' => 'Role seluruh perusahaan',
            'icon' =>
                'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z',
            'iconBg' => 'bg-orange-100 text-orange-600',
            'valueColor' => 'text-[#0b1b3a]',
        ],
        [
            'label' => 'Layanan berjalan',
            'value' => $layananBerjalan,
            'desc' => 'Perusahaan yang sudah aktif',
            'icon' => 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
            'iconBg' => 'bg-emerald-100 text-emerald-600',
            'valueColor' => 'text-emerald-700',
        ],
        [
            'label' => 'Dalam proses',
            'value' => $layananDalamProses,
            'desc' => 'Menunggu layanan berjalan',
            'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
            'iconBg' => 'bg-amber-100 text-amber-600',
            'valueColor' => 'text-amber-600',
        ],
        [
            'label' => 'Ditangguhkan',
            'value' => $layananDitangguhkan,
            'desc' => 'Layanan yang sedang ditangguhkan',
            'icon' => 'M14.25 9v6m-4.5 0V9M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
            'iconBg' => 'bg-red-100 text-red-600',
            'valueColor' => 'text-red-600',
        ],
    ];
@endphp

{{-- ============ KARTU RINGKASAN: ikon di kiri, teks di kanan ============ --}}
<section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3" aria-label="Ringkasan data">
    @foreach ($cards as $card)
        <article
            class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-orange-200 hover:shadow-md">
            <div class="flex size-12 shrink-0 items-center justify-center rounded-xl {{ $card['iconBg'] }}">
                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="truncate text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $card['label'] }}
                </p>
                <p class="text-2xl font-extrabold leading-tight {{ $card['valueColor'] }}">
                    {{ number_format($card['value']) }}</p>
                <p class="truncate text-xs text-slate-400">{{ $card['desc'] }}</p>
            </div>
        </article>
    @endforeach
</section>
