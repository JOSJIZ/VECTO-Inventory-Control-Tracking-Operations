<x-layouts::dashboard_admin_client title="Dashboard Client | VECTO">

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
            <p class="text-xs font-semibold uppercase tracking-widest text-orange-600">Client workspace</p>
            <h1 class="text-2xl font-bold tracking-tight text-[#0b1b3a] sm:text-3xl">Dashboard</h1>
            <p class="mt-0.5 text-sm text-slate-500">Ringkasan {{ $perusahaan->nama_perusahaan }}.</p>
        </div>
    </section>

    {{-- ============ KARTU RINGKASAN ============ --}}
    <section class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3" aria-label="Ringkasan perusahaan">

        {{-- Kartu: Pengguna --}}
        <article
            class="group relative flex items-center gap-4 overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-orange-200 hover:shadow-xl hover:shadow-slate-200/70">
            <span class="pointer-events-none absolute -right-6 -top-6 h-24 w-24 rounded-full bg-orange-500/5 transition group-hover:bg-orange-500/10"></span>
            <div class="relative flex size-14 shrink-0 items-center justify-center rounded-2xl bg-orange-100 text-orange-600">
                <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                    <circle cx="10" cy="7" r="4" />
                    <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
            </div>
            <div class="relative min-w-0">
                <p class="truncate text-xs font-semibold uppercase tracking-wide text-slate-500">Pengguna perusahaan</p>
                <p class="text-3xl font-extrabold leading-tight tracking-tight text-[#0b1b3a]">{{ number_format($totalPengguna) }}</p>
            </div>
        </article>

        {{-- Kartu: Role --}}
        <article
            class="group relative flex items-center gap-4 overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-orange-200 hover:shadow-xl hover:shadow-slate-200/70">
            <span class="pointer-events-none absolute -right-6 -top-6 h-24 w-24 rounded-full bg-orange-500/5 transition group-hover:bg-orange-500/10"></span>
            <div class="relative flex size-14 shrink-0 items-center justify-center rounded-2xl bg-orange-100 text-orange-600">
                <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <path d="M12 3 4 6v5c0 5 3.4 8.5 8 10 4.6-1.5 8-5 8-10V6l-8-3Z" />
                    <path d="m9 12 2 2 4-4" />
                </svg>
            </div>
            <div class="relative min-w-0">
                <p class="truncate text-xs font-semibold uppercase tracking-wide text-slate-500">Role perusahaan</p>
                <p class="text-3xl font-extrabold leading-tight tracking-tight text-[#0b1b3a]">{{ number_format($totalRole) }}</p>
            </div>
        </article>

        {{-- Kartu: Status layanan --}}
        <article
            class="group relative flex items-center gap-4 overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-orange-200 hover:shadow-xl hover:shadow-slate-200/70">
            <span class="pointer-events-none absolute -right-6 -top-6 h-24 w-24 rounded-full bg-orange-500/5 transition group-hover:bg-orange-500/10"></span>
            @php
                $serviceStatus = [
                    'berjalan' => ['Berjalan', 'bg-emerald-100 text-emerald-700'],
                    'ditangguhkan' => ['Ditangguhkan', 'bg-red-100 text-red-700'],
                    'dalam_proses' => ['Dalam proses', 'bg-amber-100 text-amber-700'],
                ][$perusahaan->status_operasional] ?? ['Dalam proses', 'bg-amber-100 text-amber-700'];
            @endphp
            <div class="relative flex size-14 shrink-0 items-center justify-center rounded-2xl bg-orange-100 text-orange-600">
                <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <path d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
            <div class="relative min-w-0">
                <p class="truncate text-xs font-semibold uppercase tracking-wide text-slate-500">Status layanan</p>
                <p class="mt-1.5"><span
                        class="rounded-full px-3 py-1.5 text-sm font-semibold {{ $serviceStatus[1] }}">{{ $serviceStatus[0] }}</span>
                </p>
            </div>
        </article>
    </section>

    {{-- ============ INFORMASI LAYANAN ============ --}}
    <section class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center gap-3 bg-[#0b1b3a] px-5 py-4 sm:px-6">
            <span class="h-2.5 w-2.5 rounded-full bg-orange-500"></span>
            <h2 class="font-bold text-white">Informasi layanan</h2>
        </div>
        <dl class="grid gap-px bg-slate-100 sm:grid-cols-2">
            <div class="bg-white p-5 sm:p-6">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Paket</dt>
                <dd class="mt-2">
                    <span class="rounded-full bg-orange-100 px-3 py-1 text-sm font-semibold capitalize text-orange-700">{{ str_replace('_', ' ', $perusahaan->status_layanan) }}</span>
                </dd>
            </div>
            <div class="bg-white p-5 sm:p-6">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Harga per bulan</dt>
                <dd class="mt-2 text-lg font-extrabold text-[#0b1b3a]">Rp
                    {{ number_format((float) $perusahaan->harga_per_bulan, 0, ',', '.') }}</dd>
            </div>
            <div class="bg-white p-5 sm:p-6">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal mulai</dt>
                <dd class="mt-2 text-sm font-semibold text-slate-800">
                    {{ $perusahaan->tanggal_mulai_layanan?->format('d M Y') ?? '—' }}</dd>
            </div>
            <div class="bg-white p-5 sm:p-6">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal akhir</dt>
                <dd class="mt-2 text-sm font-semibold text-slate-800">
                    {{ $perusahaan->tanggal_akhir_layanan?->format('d M Y') ?? 'Belum ditentukan' }}</dd>
            </div>
        </dl>
    </section>
</x-layouts::dashboard_admin_client>