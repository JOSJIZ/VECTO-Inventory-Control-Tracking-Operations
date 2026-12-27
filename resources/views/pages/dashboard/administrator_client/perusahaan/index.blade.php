<x-layouts::dahsboard_admin_client title="Perusahaan | Client VECTO">

    {{-- ============ HEADER HALAMAN ============ --}}
    <section class="mb-8 flex items-center gap-4">
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-orange-500 text-white shadow-lg shadow-orange-500/30">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4" />
                <path d="M8 9v.01M8 12v.01M8 15v.01M8 18v.01M16 14v.01M16 17v.01" />
            </svg>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-orange-600">Client workspace</p>
            <h1 class="text-2xl font-bold tracking-tight text-[#0b1b3a] sm:text-3xl">Perusahaan</h1>
            <p class="mt-0.5 text-sm text-slate-500">Informasi perusahaan yang terhubung dengan akun Anda.</p>
        </div>
    </section>

    {{-- ============ KARTU INFORMASI PERUSAHAAN ============ --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        {{-- Banner navy dengan nama perusahaan --}}
        <div class="relative overflow-hidden bg-[#0b1b3a] px-5 py-6 sm:px-6">
            <div class="pointer-events-none absolute -right-10 -top-10 h-40 w-40 rounded-full bg-orange-500/20 blur-2xl"></div>
            <div class="relative flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-orange-400">Informasi perusahaan</p>
                    <h2 class="mt-1 text-xl font-extrabold text-white sm:text-2xl">{{ $perusahaan->nama_perusahaan }}</h2>
                </div>
                <span class="rounded-full bg-orange-500 px-4 py-1.5 text-xs font-bold capitalize text-white shadow-lg shadow-orange-500/30">{{ str_replace('_', ' ', $perusahaan->status_layanan) }}</span>
            </div>
        </div>

        {{-- Detail perusahaan dalam kotak-kotak --}}
        <dl class="grid gap-px bg-slate-100 sm:grid-cols-2">
            <div class="bg-white p-5 sm:p-6">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Nama perusahaan</dt>
                <dd class="mt-2 text-sm font-semibold text-[#0b1b3a]">{{ $perusahaan->nama_perusahaan }}</dd>
            </div>
            <div class="bg-white p-5 sm:p-6">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Paket layanan</dt>
                <dd class="mt-2">
                    <span class="rounded-full bg-orange-100 px-3 py-1 text-sm font-semibold capitalize text-orange-700">{{ str_replace('_', ' ', $perusahaan->status_layanan) }}</span>
                </dd>
            </div>
            <div class="bg-white p-5 sm:p-6">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Alamat</dt>
                <dd class="mt-2 text-sm text-slate-800">{{ $perusahaan->alamat_perusahaan }}</dd>
            </div>
            <div class="bg-white p-5 sm:p-6">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Nomor telepon</dt>
                <dd class="mt-2 text-sm text-slate-800">{{ $perusahaan->nomor_perusahaan }}</dd>
            </div>
            <div class="bg-white p-5 sm:p-6">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Nomor cadangan</dt>
                <dd class="mt-2 text-sm text-slate-800">{{ $perusahaan->nomor_cadangan ?: '—' }}</dd>
            </div>
            <div class="bg-white p-5 sm:p-6">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Deskripsi</dt>
                <dd class="mt-2 text-sm text-slate-800">{{ $perusahaan->deskripsi_perusahaan ?: '—' }}</dd>
            </div>
        </dl>
    </section>
</x-layouts::dahsboard_admin_client>