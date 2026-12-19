<x-layouts::dahsboard_admin_client title="Role | Client VECTO">
    <section class="mb-8">
        <p class="text-sm font-semibold text-orange-600">Client workspace</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Role</h1>
        <p class="mt-2 text-sm text-slate-500">Daftar role yang tersedia di perusahaan Anda.</p>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
            <h2 class="font-semibold text-slate-900">Role perusahaan</h2>
            <p class="mt-1 text-sm text-slate-500">Total {{ number_format($roles->total()) }} role</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-140 text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama role</th>
                        <th class="px-5 py-3 font-semibold">Prioritas</th>
                        <th class="px-5 py-3 font-semibold">Jumlah pengguna</th>
                        <th class="px-5 py-3 font-semibold">Deskripsi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($roles as $item)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4 font-semibold capitalize text-slate-800">{{ $item->nama_role }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $item->level_prioritas }}</td>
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
            <div class="border-t border-slate-100 px-5 py-4 sm:px-6">{{ $roles->links() }}</div>
        @endif
    </section>
</x-layouts::dahsboard_admin_client>
