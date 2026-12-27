<x-layouts::dahsboard_admin_serve title="Perusahaan | VECTO">
    {{-- ============ HEADER HALAMAN ============ --}}
    <section class="mb-8 flex items-center gap-4">
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-orange-500 text-white shadow-lg shadow-orange-500/30">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
            </svg>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-orange-600">Manajemen</p>
            <h1 class="text-2xl font-bold tracking-tight text-[#0b1b3a] sm:text-3xl">Perusahaan</h1>
            <p class="mt-0.5 text-sm text-slate-500">Kelola data dan status layanan perusahaan.</p>
        </div>
    </section>

    {{-- ============ NOTIFIKASI SUKSES ============ --}}
    @if (session('status'))
        <div class="mb-5 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700"
            role="status">
            <span class="h-2 w-2 shrink-0 rounded-full bg-emerald-500"></span>
            {{ session('status') }}
        </div>
    @endif

    {{-- ============ NOTIFIKASI ERROR ============ --}}
    @if ($errors->any())
        <div class="mb-5 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700"
            role="alert">
            <span class="h-2 w-2 shrink-0 rounded-full bg-red-500"></span>
            {{ $errors->first() }}
        </div>
    @endif

    {{-- ============ KARTU TABEL ============ --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
            <div>
                <h2 class="font-bold text-[#0b1b3a]">Daftar perusahaan</h2>
                <p class="mt-1 text-sm text-slate-500">Semua perusahaan yang terdaftar di sistem.</p>
            </div>
            <span class="rounded-full bg-[#0b1b3a] px-4 py-1.5 text-xs font-semibold text-white">
                Total <span class="text-orange-400">{{ number_format($perusahaan->total()) }}</span> perusahaan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-180 text-left text-sm">
                <thead class="bg-[#0b1b3a] text-xs uppercase tracking-wide text-slate-300">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Perusahaan</th>
                        <th class="px-5 py-3 font-semibold">Layanan</th>
                        <th class="px-5 py-3 font-semibold">Atur status layanan</th>
                        <th class="px-5 py-3 font-semibold">Mulai</th>
                        <th class="px-5 py-3 font-semibold">Berakhir</th>
                        <th class="px-5 py-3 font-semibold">Harga / bulan</th>
                        <th class="px-5 py-3 font-semibold">Jumlah role</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($perusahaan as $item)
                        <tr class="transition hover:bg-orange-50/50">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-[#0b1b3a]">{{ $item->nama_perusahaan }}</p>
                                <p class="mt-1 max-w-xs truncate text-xs text-slate-500">{{ $item->alamat_perusahaan }}
                                </p>
                            </td>
                            <td class="px-5 py-4">
                                <span
                                    class="rounded-full bg-orange-100 px-2.5 py-1 text-xs font-semibold capitalize text-orange-700">{{ str_replace('_', ' ', $item->status_layanan) }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <form method="POST"
                                    action="{{ route('administrator_serve.perusahaan.status', $item->id_perusahaan) }}"
                                    class="flex min-w-56 items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <label class="sr-only" for="status_operasional_{{ $item->id_perusahaan }}">Status
                                        layanan {{ $item->nama_perusahaan }}</label>
                                    <select id="status_operasional_{{ $item->id_perusahaan }}" name="status_operasional"
                                        class="min-w-0 flex-1 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-2 text-xs font-medium text-slate-700 outline-none transition focus:border-orange-400 focus:bg-white focus:ring-4 focus:ring-orange-100">
                                        <option value="dalam_proses" @selected($item->status_operasional === 'dalam_proses')>Dalam proses</option>
                                        <option value="berjalan" @selected($item->status_operasional === 'berjalan')>Berjalan</option>
                                        <option value="ditangguhkan" @selected($item->status_operasional === 'ditangguhkan')>Ditangguhkan</option>
                                    </select>
                                    <button type="submit"
                                        class="shrink-0 rounded-lg bg-orange-500 px-3.5 py-2 text-xs font-semibold text-white shadow-sm shadow-orange-500/30 transition hover:bg-orange-600 focus:outline-none focus:ring-4 focus:ring-orange-200">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $item->tanggal_mulai_layanan?->format('d M Y') ?? '—' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $item->tanggal_akhir_layanan?->format('d M Y') ?? '—' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#0b1b3a]">Rp
                                {{ number_format((float) $item->harga_per_bulan, 0, ',', '.') }}</td>
                            <td class="px-5 py-4">
                                <span class="rounded-md bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-700">{{ $item->roles_count }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-sm text-slate-500">Belum ada data
                                perusahaan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($perusahaan->hasPages())
            <div class="border-t border-slate-100 bg-slate-50/60 px-5 py-4 sm:px-6">{{ $perusahaan->links() }}</div>
        @endif
    </section>
</x-layouts::dahsboard_admin_serve>