<x-layouts::dashboard_admin_client title="Inventory | Client VECTO">

    {{-- ============ HEADER HALAMAN ============ --}}
    <section class="mb-8 flex items-center gap-4">
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-orange-500 text-white shadow-lg shadow-orange-500/30">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path d="m12 3 9 5-9 5-9-5 9-5ZM3 12l9 5 9-5M3 16l9 5 9-5" />
            </svg>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-orange-600">Client workspace</p>
            <h1 class="text-2xl font-bold tracking-tight text-[#0b1b3a] sm:text-3xl">Inventory</h1>
            <p class="mt-0.5 text-sm text-slate-500">Ruang kerja inventaris perusahaan Anda.</p>
        </div>
    </section>

    {{-- ============ KARTU KOSONG (konten menyusul) ============ --}}
    <section class="relative overflow-hidden rounded-3xl bg-[#0b1b3a] px-6 py-16 text-center shadow-xl shadow-slate-900/10">
        <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-orange-500/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-20 -left-16 h-64 w-64 rounded-full bg-blue-500/10 blur-3xl"></div>

        <div class="relative">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-orange-500 text-white shadow-lg shadow-orange-500/30">
                <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    aria-hidden="true">
                    <path d="m12 3 9 5-9 5-9-5 9-5ZM3 12l9 5 9-5M3 16l9 5 9-5" />
                </svg>
            </div>
            <h2 class="mt-5 text-xl font-extrabold text-white">Inventory siap digunakan</h2>
            <p class="mx-auto mt-2 max-w-md text-sm text-slate-300">Konten inventaris akan ditambahkan nanti.</p>
        </div>
    </section>
</x-layouts::dashboard_admin_client>