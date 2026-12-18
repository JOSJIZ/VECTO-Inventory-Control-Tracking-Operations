<div>
    @if (session('status'))
        <div class="mb-5 rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm text-emerald-700"
            role="status">
            {{ session('status') }}
        </div>
    @endif

    @error('role')
        <div class="mb-5 rounded-xl border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
            {{ $message }}
        </div>
    @enderror

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 px-5 py-4 sm:px-6">
            <div>
                <h2 class="font-semibold text-slate-900">Daftar role</h2>
                <p class="mt-1 text-sm text-slate-500">Total {{ number_format($roles->total()) }} role</p>
            </div>
            <button type="button" wire:click="createRole"
                class="rounded-xl bg-orange-500 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-orange-600 focus:outline-none focus:ring-4 focus:ring-orange-100">
                Tambah role
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama role</th>
                        <th class="px-5 py-3 font-semibold">Perusahaan</th>
                        <th class="px-5 py-3 font-semibold">Prioritas</th>
                        <th class="px-5 py-3 font-semibold">Pengguna</th>
                        <th class="px-5 py-3 font-semibold">Deskripsi</th>
                        <th class="px-5 py-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($roles as $item)
                        <tr wire:key="role-{{ $item->id_role }}" class="hover:bg-slate-50/70">
                            <td class="px-5 py-4 font-semibold capitalize text-slate-800">{{ $item->nama_role }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $item->perusahaan?->nama_perusahaan ?? '—' }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $item->level_prioritas }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $item->memberships_count }}</td>
                            <td class="max-w-sm px-5 py-4 text-slate-600">{{ $item->deskripsi ?: '—' }}</td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center gap-2">
                                    <button type="button" wire:click="editRole({{ $item->id_role }})"
                                        class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">
                                        Edit
                                    </button>
                                    @if ($item->nama_role !== 'administrator')
                                        <button type="button" wire:click="deleteRole({{ $item->id_role }})"
                                            wire:confirm="Hapus role ini? Role yang masih digunakan tidak dapat dihapus."
                                            @disabled($item->memberships_count > 0)
                                            class="rounded-lg border border-red-100 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50 disabled:cursor-not-allowed disabled:opacity-40"
                                            title="{{ $item->memberships_count > 0 ? 'Role masih digunakan pengguna' : 'Hapus role' }}">
                                            Hapus
                                        </button>
                                    @else
                                        <span class="text-xs text-slate-400">Inti</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-sm text-slate-500">Belum ada data
                                role.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($roles->hasPages())
            <div class="border-t border-slate-100 px-5 py-4 sm:px-6">{{ $roles->links() }}</div>
        @endif
    </section>

    @if ($showModal)
        <div class="fixed inset-0 z-100 flex items-center justify-center overflow-y-auto bg-slate-950/50 p-4"
            wire:click.self="closeModal" wire:keydown.escape.window="closeModal">
            <section role="dialog" aria-modal="true" aria-labelledby="roleModalTitle"
                class="my-auto w-full max-w-xl rounded-2xl bg-white shadow-2xl">
                <div class="flex items-start justify-between border-b border-slate-100 px-6 py-5">
                    <div>
                        <h2 id="roleModalTitle" class="text-lg font-bold text-slate-900">
                            {{ $roleId ? 'Edit role' : 'Tambah role' }}
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">Atur nama, perusahaan, prioritas, dan deskripsi role.</p>
                    </div>
                    <button type="button" wire:click="closeModal" aria-label="Tutup modal"
                        class="rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700">&times;</button>
                </div>

                <form wire:submit="saveRole" class="space-y-4 px-6 py-5">
                    <div>
                        <label for="roleCompany"
                            class="mb-1.5 block text-sm font-medium text-slate-700">Perusahaan</label>
                        <select id="roleCompany" wire:model="perusahaanId"
                            class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-orange-400 focus:ring-4 focus:ring-orange-50">
                            <option value="">Pilih perusahaan</option>
                            @foreach ($perusahaanList as $perusahaan)
                                <option value="{{ $perusahaan->id_perusahaan }}">{{ $perusahaan->nama_perusahaan }}
                                </option>
                            @endforeach
                        </select>
                        @error('perusahaanId')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="roleName" class="mb-1.5 block text-sm font-medium text-slate-700">Nama
                                role</label>
                            <input id="roleName" type="text" wire:model="namaRole" maxlength="100"
                                @disabled($roleId && $namaRole === 'administrator')
                                class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-orange-400 focus:ring-4 focus:ring-orange-50 disabled:bg-slate-100 disabled:text-slate-500">
                            @error('namaRole')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                            @if ($roleId && $namaRole === 'administrator')
                                <p class="mt-1 text-xs text-slate-400">Nama administrator inti dilindungi.</p>
                            @endif
                        </div>
                        <div>
                            <label for="rolePriority"
                                class="mb-1.5 block text-sm font-medium text-slate-700">Prioritas</label>
                            <input id="rolePriority" type="number" wire:model="levelPrioritas" min="1"
                                class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-orange-400 focus:ring-4 focus:ring-orange-50">
                            @error('levelPrioritas')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="roleDescription" class="mb-1.5 block text-sm font-medium text-slate-700">Deskripsi
                            <span class="font-normal text-slate-400">(opsional)</span></label>
                        <textarea id="roleDescription" wire:model="deskripsi" rows="3"
                            class="w-full resize-y rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-orange-400 focus:ring-4 focus:ring-orange-50"></textarea>
                        @error('deskripsi')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">
                        <button type="button" wire:click="closeModal"
                            class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="saveRole"
                            class="rounded-xl bg-orange-500 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-orange-600 disabled:opacity-60">
                            <span wire:loading.remove
                                wire:target="saveRole">{{ $roleId ? 'Simpan perubahan' : 'Simpan role' }}</span>
                            <span wire:loading wire:target="saveRole">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </section>
        </div>
    @endif
</div>
