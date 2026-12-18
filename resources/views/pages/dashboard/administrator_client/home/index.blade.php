<x-layouts::dahsboard_admin_client title="Dashboard Client | VECTO">
    <section class="mb-8">
        <p class="text-sm font-semibold text-orange-600">Client workspace</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Dashboard</h1>
        <p class="mt-2 text-sm text-slate-500">Ringkasan {{ $perusahaan->nama_perusahaan }}.</p>
    </section>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3" aria-label="Ringkasan perusahaan">
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Pengguna perusahaan</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ number_format($totalPengguna) }}</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Role perusahaan</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ number_format($totalRole) }}</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Status layanan</p>
            @php
                $serviceStatus = [
                    'berjalan' => ['Berjalan', 'bg-emerald-50 text-emerald-700'],
                    'ditangguhkan' => ['Ditangguhkan', 'bg-red-50 text-red-700'],
                    'dalam_proses' => ['Dalam proses', 'bg-amber-50 text-amber-700'],
                ][$perusahaan->status_operasional] ?? ['Dalam proses', 'bg-amber-50 text-amber-700'];
            @endphp
            <p class="mt-4"><span
                    class="rounded-full px-3 py-1.5 text-sm font-semibold {{ $serviceStatus[1] }}">{{ $serviceStatus[0] }}</span>
            </p>
        </article>
    </section>

    <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <h2 class="font-semibold text-slate-900">Informasi layanan</h2>
        <dl class="mt-4 grid gap-4 sm:grid-cols-2">
            <div>
                <dt class="text-xs font-medium text-slate-500">Paket</dt>
                <dd class="mt-1 text-sm font-semibold capitalize text-slate-800">
                    {{ str_replace('_', ' ', $perusahaan->status_layanan) }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-slate-500">Harga per bulan</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-800">Rp
                    {{ number_format((float) $perusahaan->harga_per_bulan, 0, ',', '.') }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-slate-500">Tanggal mulai</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-800">
                    {{ $perusahaan->tanggal_mulai_layanan?->format('d M Y') ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-slate-500">Tanggal akhir</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-800">
                    {{ $perusahaan->tanggal_akhir_layanan?->format('d M Y') ?? 'Belum ditentukan' }}</dd>
            </div>
        </dl>
    </section>
</x-layouts::dahsboard_admin_client>
