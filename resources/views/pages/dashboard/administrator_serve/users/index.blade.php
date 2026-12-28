<x-layouts::dashboard_admin_serve title="Pengguna | VECTO">
    <section class="mb-8 flex items-center gap-4">
        <div
            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-orange-500 text-white shadow-lg shadow-orange-500/30">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
            </svg>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-orange-600">Manajemen</p>
            <h1 class="text-2xl font-bold tracking-tight text-[#0b1b3a] sm:text-3xl">Pengguna</h1>
            <p class="mt-0.5 text-sm text-slate-500">Kelola akun pengguna yang terdaftar di sistem.</p>
        </div>
    </section>

    <livewire:administrator-serve.user-manager/>
</x-layouts::dashboard_admin_serve>
