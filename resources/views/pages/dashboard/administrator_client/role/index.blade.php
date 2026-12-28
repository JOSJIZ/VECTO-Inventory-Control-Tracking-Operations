<x-layouts::dashboard_admin_client title="Role | Client VECTO">

    {{-- ============ HEADER HALAMAN ============ --}}
    <section class="mb-8 flex items-center gap-4">
        <div
            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-orange-500 text-white shadow-lg shadow-orange-500/30">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                aria-hidden="true">
                <path d="M12 3 4 6v5c0 5 3.4 8.5 8 10 4.6-1.5 8-5 8-10V6l-8-3Z" />
                <path d="m9 12 2 2 4-4" />
            </svg>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-orange-600">Client workspace</p>
            <h1 class="text-2xl font-bold tracking-tight text-[#0b1b3a] sm:text-3xl">Role</h1>
            <p class="mt-0.5 text-sm text-slate-500">Daftar role yang tersedia di perusahaan Anda.</p>
        </div>
    </section>

    {{-- ============ KARTU TABEL ============ --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
            <div>
                <h2 class="font-bold text-[#0b1b3a]">Role perusahaan</h2>
                <p class="mt-1 text-sm text-slate-500">Semua role yang tersedia di perusahaan ini.</p>
            </div>
            <span class="rounded-full bg-[#0b1b3a] px-4 py-1.5 text-xs font-semibold text-white">
                Total <span class="text-orange-400">{{ number_format($roles->total()) }}</span> role
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-140 text-left text-sm">
                <thead class="bg-orange-500 text-xs uppercase tracking-wide text-white">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama role</th>
                        <th class="px-5 py-3 font-semibold">Prioritas</th>
                        <th class="px-5 py-3 font-semibold">Jumlah pengguna</th>
                        <th class="px-5 py-3 font-semibold">Deskripsi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($roles as $item)
                        <tr class="transition hover:bg-orange-50/50">
                            <td class="px-5 py-4">
                                <span
                                    class="rounded-full bg-orange-100 px-2.5 py-1 text-xs font-semibold capitalize text-orange-700">{{ $item->nama_role }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <span
                                    class="rounded-md bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-700">{{ $item->level_prioritas }}</span>
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ $item->memberships_count }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $item->deskripsi ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center text-sm text-slate-500">Belum ada role di
                                perusahaan ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($roles->hasPages())
            <div class="border-t border-slate-100 bg-slate-50/60 px-5 py-4 sm:px-6">{{ $roles->links() }}</div>
        @endif
    </section>
</x-layouts::dashboard_admin_client>
