<x-layouts::dahsboard_admin_serve title="Perusahaan | VECTO">
    <section class="mb-8">
        <p class="text-sm font-semibold text-orange-600">Manajemen</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Perusahaan</h1>
        <p class="mt-2 text-sm text-slate-500">Kelola data dan status layanan perusahaan.</p>
    </section>

    @if (session('status'))
        <div class="mb-5 rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm text-emerald-700"
            role="status">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
            <h2 class="font-semibold text-slate-900">Daftar perusahaan</h2>
            <p class="mt-1 text-sm text-slate-500">Total {{ number_format($perusahaan->total()) }} perusahaan</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-180 text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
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
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800">{{ $item->nama_perusahaan }}</p>
                                <p class="mt-1 max-w-xs truncate text-xs text-slate-500">{{ $item->alamat_perusahaan }}
                                </p>
                            </td>
                            <td class="px-5 py-4">
                                <span
                                    class="rounded-full bg-orange-50 px-2.5 py-1 text-xs font-semibold capitalize text-orange-700">{{ str_replace('_', ' ', $item->status_layanan) }}</span>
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
                                        class="min-w-0 flex-1 rounded-lg border border-slate-200 bg-white px-2.5 py-2 text-xs text-slate-700 outline-none focus:border-orange-400 focus:ring-4 focus:ring-orange-50">
                                        <option value="dalam_proses" @selected($item->status_operasional === 'dalam_proses')>Dalam proses</option>
                                        <option value="berjalan" @selected($item->status_operasional === 'berjalan')>Berjalan</option>
                                        <option value="ditangguhkan" @selected($item->status_operasional === 'ditangguhkan')>Ditangguhkan</option>
                                    </select>
                                    <button type="submit"
                                        class="shrink-0 rounded-lg bg-orange-500 px-3 py-2 text-xs font-semibold text-white transition hover:bg-orange-600 focus:outline-none focus:ring-4 focus:ring-orange-100">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $item->tanggal_mulai_layanan?->format('d M Y') ?? '—' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $item->tanggal_akhir_layanan?->format('d M Y') ?? '—' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">Rp
                                {{ number_format((float) $item->harga_per_bulan, 0, ',', '.') }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $item->roles_count }}</td>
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
            <div class="border-t border-slate-100 px-5 py-4 sm:px-6">{{ $perusahaan->links() }}</div>
        @endif
    </section>
</x-layouts::dahsboard_admin_serve>
