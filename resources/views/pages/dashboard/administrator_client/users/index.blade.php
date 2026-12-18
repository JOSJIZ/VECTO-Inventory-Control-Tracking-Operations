<x-layouts::dahsboard_admin_client title="Pengguna | Client VECTO">
    <section class="mb-8">
        <p class="text-sm font-semibold text-orange-600">Client workspace</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Pengguna</h1>
        <p class="mt-2 text-sm text-slate-500">Daftar pengguna yang tergabung di perusahaan Anda.</p>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
            <h2 class="font-semibold text-slate-900">Pengguna perusahaan</h2>
            <p class="mt-1 text-sm text-slate-500">Total {{ number_format($pengguna->total()) }} pengguna</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-140 text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama</th>
                        <th class="px-5 py-3 font-semibold">Username</th>
                        <th class="px-5 py-3 font-semibold">Email</th>
                        <th class="px-5 py-3 font-semibold">Role</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($pengguna as $item)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4 font-semibold text-slate-800">{{ $item->nama }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $item->username }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $item->email }}</td>
                            <td class="px-5 py-4">
                                @forelse ($item->memberships as $membership)
                                    <span
                                        class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium capitalize text-slate-700">{{ $membership->role?->nama_role ?? '—' }}</span>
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
            <div class="border-t border-slate-100 px-5 py-4 sm:px-6">{{ $pengguna->links() }}</div>
        @endif
    </section>
</x-layouts::dahsboard_admin_client>
