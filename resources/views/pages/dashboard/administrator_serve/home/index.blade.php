@php
    $cards = [
        [
            'label' => 'Total perusahaan',
            'value' => $totalPerusahaan,
            'desc' => 'Terdaftar di sistem',
            'icon' => 'M2.25 21h19.5M3.75 3v18m16.5-18v18M6.75 6.75h3m-3 3.75h3m-3 3.75h3m4.5-7.5h3m-3 3.75h3m-3 3.75h3',
            'iconBg' => 'bg-orange-100 text-orange-600',
            'valueColor' => 'text-[#0b1b3a]',
        ],
        [
            'label' => 'Total pengguna',
            'value' => $totalPengguna,
            'desc' => 'Akun yang terdaftar',
            'icon' => 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z',
            'iconBg' => 'bg-orange-100 text-orange-600',
            'valueColor' => 'text-[#0b1b3a]',
        ],
        [
            'label' => 'Total role',
            'value' => $totalRole,
            'desc' => 'Role seluruh perusahaan',
            'icon' => 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z',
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

<x-layouts::dahsboard_admin_serve title="Dashboard | VECTO">

    {{-- ============ HEADER HALAMAN ============ --}}
    <section class="mb-8 flex items-center gap-4">
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-orange-500 text-white shadow-lg shadow-orange-500/30">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <rect x="3" y="3" width="8" height="8" rx="2" />
                <rect x="13" y="3" width="8" height="5" rx="2" />
                <rect x="13" y="10" width="8" height="11" rx="2" />
                <rect x="3" y="13" width="8" height="8" rx="2" />
            </svg>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-orange-600">{{ now()->translatedFormat('l, d F Y') }}</p>
            <h1 class="text-2xl font-bold tracking-tight text-[#0b1b3a] sm:text-3xl">Dashboard</h1>
            <p class="mt-0.5 text-sm text-slate-500">Ringkasan data administrasi VECTO.</p>
        </div>
    </section>

    {{-- ============ KARTU RINGKASAN: ikon di kiri, teks di kanan ============ --}}
    <section class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3" aria-label="Ringkasan data">
        @foreach ($cards as $card)
            <article
                class="group relative flex items-center gap-4 overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-orange-200 hover:shadow-xl hover:shadow-slate-200/70">
                {{-- Lingkaran dekorasi di pojok kartu --}}
                <span class="pointer-events-none absolute -right-6 -top-6 h-24 w-24 rounded-full bg-orange-500/5 transition group-hover:bg-orange-500/10"></span>

                <div class="relative flex size-14 shrink-0 items-center justify-center rounded-2xl {{ $card['iconBg'] }}">
                    <svg class="size-7" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}" />
                    </svg>
                </div>
                <div class="relative min-w-0">
                    <p class="truncate text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $card['label'] }}</p>
                    <p class="text-3xl font-extrabold leading-tight tracking-tight {{ $card['valueColor'] }}">
                        {{ number_format($card['value']) }}</p>
                    <p class="truncate text-xs text-slate-400">{{ $card['desc'] }}</p>
                </div>
            </article>
        @endforeach
    </section>

    {{-- ============ TABEL PERUSAHAAN TERBARU ============ --}}
    <section class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
            <div>
                <h2 class="font-bold text-[#0b1b3a]">Perusahaan terbaru</h2>
                <p class="mt-1 text-sm text-slate-500">Lima perusahaan terakhir yang terdaftar.</p>
            </div>
            <a href="{{ route('administrator_serve.perusahaan') }}"
                class="text-sm font-semibold text-orange-600 transition hover:text-orange-700">Lihat semua <span
                    aria-hidden="true">→</span></a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-140 text-left text-sm">
                <thead class="bg-[#0b1b3a] text-xs uppercase tracking-wide text-slate-300">
                    <tr>
                        <th class="px-5 py-3 font-semibold sm:px-6">Perusahaan</th>
                        <th class="px-5 py-3 font-semibold">Layanan</th>
                        <th class="px-5 py-3 font-semibold">Status operasional</th>
                        <th class="px-5 py-3 font-semibold">Jumlah role</th>
                        <th class="px-5 py-3 font-semibold">Terdaftar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($perusahaanTerbaru as $item)
                        <tr class="transition hover:bg-orange-50/50">
                            <td class="px-5 py-4 sm:px-6">
                                <p class="font-semibold text-[#0b1b3a]">{{ $item->nama_perusahaan }}</p>
                                <p class="mt-1 max-w-xs truncate text-xs text-slate-500">{{ $item->alamat_perusahaan }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <span
                                    class="rounded-full bg-orange-100 px-2.5 py-1 text-xs font-semibold capitalize text-orange-700">{{ str_replace('_', ' ', $item->status_layanan) }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <span @class([
                                    'rounded-full px-2.5 py-1 text-xs font-semibold',
                                    'bg-emerald-100 text-emerald-700' => $item->status_operasional === 'berjalan',
                                    'bg-amber-100 text-amber-700' => $item->status_operasional === 'dalam_proses',
                                    'bg-red-100 text-red-700' => $item->status_operasional === 'ditangguhkan',
                                ])>
                                    {{ match ($item->status_operasional) {
                                        'berjalan' => 'Berjalan',
                                        'ditangguhkan' => 'Ditangguhkan',
                                        default => 'Dalam proses',
                                    } }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="rounded-md bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-700">{{ $item->roles_count }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $item->created_at?->format('d M Y') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-sm text-slate-500">Belum ada data
                                perusahaan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts::dahsboard_admin_serve>