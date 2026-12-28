<x-layouts::dashboard_admin_serve title="Dashboard | VECTO">

    {{-- ============ HEADER HALAMAN ============ --}}
    <section class="mb-5 flex items-center gap-3">
        <div
            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-orange-500 text-white shadow-md shadow-orange-500/30">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                aria-hidden="true">
                <rect x="3" y="3" width="8" height="8" rx="2" />
                <rect x="13" y="3" width="8" height="5" rx="2" />
                <rect x="13" y="10" width="8" height="11" rx="2" />
                <rect x="3" y="13" width="8" height="8" rx="2" />
            </svg>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-orange-600">
                {{ now()->translatedFormat('l, d F Y') }}</p>
            <h1 class="text-2xl font-bold tracking-tight text-[#0b1b3a]">Dashboard</h1>
            <p class="text-xs text-slate-500">Ringkasan data administrasi VECTO.</p>
        </div>
    </section>

    {{-- ============ KARTU RINGKASAN ============ --}}
    @include('_components.CardsManagerServe')

    {{-- ============ TABEL PERUSAHAAN TERBARU ============ --}}
    <section class="mt-5 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="text-base font-bold text-[#0b1b3a]">Perusahaan terbaru</h2>
                <p class="text-xs text-slate-500">Lima perusahaan terakhir yang terdaftar.</p>
            </div>
            <a href="{{ route('administrator_serve.perusahaan') }}"
                class="text-sm font-semibold text-orange-600 transition hover:text-orange-700">Lihat semua <span
                    aria-hidden="true">→</span></a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="whitespace-nowrap bg-orange-500 text-xs uppercase tracking-wide text-white">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Perusahaan</th>
                        <th class="px-4 py-3 font-semibold">Layanan</th>
                        <th class="px-4 py-3 font-semibold">Status operasional</th>
                        <th class="px-4 py-3 text-center font-semibold">Role</th>
                        <th class="px-4 py-3 font-semibold">Terdaftar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($perusahaanTerbaru as $item)
                        <tr class="transition hover:bg-orange-50/50">
                            <td class="px-4 py-3.5">
                                <p class="font-semibold text-[#0b1b3a]">{{ $item->nama_perusahaan }}</p>
                                <p class="max-w-56 truncate text-xs text-slate-500"
                                    title="{{ $item->alamat_perusahaan }}">
                                    {{ $item->alamat_perusahaan }}</p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5">
                                <span
                                    class="inline-block rounded-full bg-orange-100 px-2.5 py-1 text-xs font-semibold capitalize text-orange-700">{{ str_replace('_', ' ', $item->status_layanan) }}</span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5">
                                <span @class([
                                    'rounded-full px-2.5 py-1 text-xs font-semibold',
                                    'bg-emerald-100 text-emerald-700' =>
                                        $item->status_operasional === 'berjalan',
                                    'bg-amber-100 text-amber-700' =>
                                        $item->status_operasional === 'dalam_proses',
                                    'bg-red-100 text-red-700' => $item->status_operasional === 'ditangguhkan',
                                ])>
                                    {{ match ($item->status_operasional) {
                                        'berjalan' => 'Berjalan',
                                        'ditangguhkan' => 'Ditangguhkan',
                                        default => 'Dalam proses',
                                    } }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                <span
                                    class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">{{ $item->roles_count }}</span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-slate-600">
                                {{ $item->created_at?->format('d M Y') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">Belum ada data
                                perusahaan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts::dashboard_admin_serve>
