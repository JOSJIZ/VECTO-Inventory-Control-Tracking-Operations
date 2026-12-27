<x-layouts::dahsboard_admin_serve title="Role Control | VECTO">

    {{-- ============ HEADER HALAMAN ============ --}}
    <section class="mb-8 flex items-center gap-4">
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-orange-500 text-white shadow-lg shadow-orange-500/30">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path d="M12 3 4 6v5c0 5 3.4 8.5 8 10 4.6-1.5 8-5 8-10V6l-8-3Z" />
                <path d="m9 12 2 2 4-4" />
            </svg>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-orange-600">Manajemen</p>
            <h1 class="text-2xl font-bold tracking-tight text-[#0b1b3a] sm:text-3xl">Role Control</h1>
            <p class="mt-0.5 text-sm text-slate-500">Kelola role, prioritas, dan perusahaan pemiliknya.</p>
        </div>
    </section>

    {{-- Komponen Livewire (tabel dan modal ada di role-manager.blade.php) --}}
    <livewire:administrator-serve.role-manager />
</x-layouts::dahsboard_admin_serve>