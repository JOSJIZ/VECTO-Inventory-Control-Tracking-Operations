<x-layouts::dahsboard_admin_client title="Pengguna | Client VECTO">

    {{-- ============ HEADER HALAMAN ============ --}}
    <section class="mb-8 flex items-center gap-4">
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-orange-500 text-white shadow-lg shadow-orange-500/30">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                <circle cx="10" cy="7" r="4" />
                <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
            </svg>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-orange-600">Client workspace</p>
            <h1 class="text-2xl font-bold tracking-tight text-[#0b1b3a] sm:text-3xl">Pengguna</h1>
            <p class="mt-0.5 text-sm text-slate-500">Daftar pengguna yang tergabung di perusahaan Anda.</p>
        </div>
    </section>

    {{-- ============ KARTU TABEL ============ --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
            <div>
                <h2 class="font-bold text-[#0b1b3a]">Pengguna perusahaan</h2>
                <p class="mt-1 text-sm text-slate-500">Semua akun yang tergabung di perusahaan ini.</p>
            </div>
            <span class="rounded-full bg-[#0b1b3a] px-4 py-1.5 text-xs font-semibold text-white">
                Total <span class="text-orange-400">{{ number_format($pengguna->total()) }}</span> pengguna
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-140 text-left text-sm">
                <thead class="bg-[#0b1b3a] text-xs uppercase tracking-wide text-slate-300">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama</th>
                        <th class="px-5 py-3 font-semibold">Username</th>
                        <th class="px-5 py-3 font-semibold">Email</th>
                        <th class="px-5 py-3 font-semibold">Role</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($pengguna as $item)
                        <tr class="transition hover:bg-orange-50/50">
                            {{-- Nama dengan avatar huruf pertama --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-orange-100 text-xs font-bold uppercase text-orange-700">{{ mb_substr($item->nama, 0, 1) }}</span>
                                    <span class="font-semibold text-[#0b1b3a]">{{ $item->nama }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4 font-mono text-xs text-slate-600">{{ $item->username }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $item->email }}</td>
                            <td class="px-5 py-4">
                                @forelse ($item->memberships as $membership)
                                    <span
                                        class="rounded-full bg-orange-100 px-2.5 py-1 text-xs font-semibold capitalize text-orange-700">{{ $membership->role?->nama_role ?? '—' }}</span>
                                @empty
                                    <span class="text-slate-400">—</span>
                                @endforelse
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center text-sm text-slate-500">Belum ada pengguna
                                di perusahaan ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pengguna->hasPages())
            <div class="border-t border-slate-100 bg-slate-50/60 px-5 py-4 sm:px-6">{{ $pengguna->links() }}</div>
        @endif
    </section>
</x-layouts::dahsboard_admin_client>