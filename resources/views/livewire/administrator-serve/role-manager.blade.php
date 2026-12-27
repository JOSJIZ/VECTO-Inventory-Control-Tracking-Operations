<div>
    {{-- ============ NOTIFIKASI SUKSES ============ --}}
    @if (session('status'))
        <div class="mb-5 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700"
            role="status">
            <span class="h-2 w-2 shrink-0 rounded-full bg-emerald-500"></span>
            {{ session('status') }}
        </div>
    @endif

    {{-- ============ NOTIFIKASI ERROR ============ --}}
    @error('role')
        <div class="mb-5 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700" role="alert">
            <span class="h-2 w-2 shrink-0 rounded-full bg-red-500"></span>
            {{ $message }}
        </div>
    @enderror

    {{-- ============ KARTU TABEL ROLE ============ --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 px-5 py-4 sm:px-6">
            <div>
                <h2 class="font-bold text-[#0b1b3a]">Daftar role</h2>
                <p class="mt-1 text-sm text-slate-500">Total <span class="font-semibold text-orange-600">{{ number_format($roles->total()) }}</span> role</p>
            </div>
            <button type="button" wire:click="createRole"
                class="inline-flex items-center gap-2 rounded-xl bg-orange-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-orange-500/30 transition hover:bg-orange-600 focus:outline-none focus:ring-4 focus:ring-orange-200">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                Tambah role
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-200 text-left text-sm">
                <thead class="bg-[#0b1b3a] text-xs uppercase tracking-wide text-slate-300">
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
                        <tr wire:key="role-{{ $item->id_role }}" class="transition hover:bg-orange-50/50">
                            <td class="px-5 py-4">
                                <span class="rounded-full bg-orange-100 px-2.5 py-1 text-xs font-semibold capitalize text-orange-700">{{ $item->nama_role }}</span>
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ $item->perusahaan?->nama_perusahaan ?? '—' }}</td>
                            <td class="px-5 py-4">
                                <span class="rounded-md bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-700">{{ $item->level_prioritas }}</span>
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ $item->memberships_count }}</td>
                            <td class="max-w-sm px-5 py-4 text-slate-600">{{ $item->deskripsi ?: '—' }}</td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center gap-2">
                                    <button type="button" wire:click="editRole({{ $item->id_role }})"
                                        class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-orange-300 hover:bg-orange-50 hover:text-orange-600">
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
                                        <span class="rounded-md bg-[#0b1b3a] px-2 py-1 text-[10px] font-bold uppercase tracking-wide text-orange-400">Inti</span>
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
            <div class="border-t border-slate-100 bg-slate-50/60 px-5 py-4 sm:px-6">{{ $roles->links() }}</div>
        @endif
    </section>

    {{-- ============ MODAL TAMBAH / EDIT ROLE ============ --}}
    @if ($showModal)
        <div class="fixed inset-0 z-100 flex items-center justify-center overflow-y-auto bg-[#0b1b3a]/70 p-4 backdrop-blur-sm"
            wire:click.self="closeModal" wire:keydown.escape.window="closeModal">
            <section role="dialog" aria-modal="true" aria-labelledby="roleModalTitle"
                class="my-auto w-full max-w-xl overflow-hidden rounded-3xl bg-white shadow-2xl shadow-black/40">

                {{-- Header modal navy --}}
                <div class="flex items-start justify-between bg-[#0b1b3a] px-6 py-5">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-orange-500 text-white shadow-lg shadow-orange-500/30">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M12 3 4 6v5c0 5 3.4 8.5 8 10 4.6-1.5 8-5 8-10V6l-8-3Z" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                        </span>
                        <div>
                            <h2 id="roleModalTitle" class="text-lg font-bold text-white">
                                {{ $roleId ? 'Edit role' : 'Tambah role' }}
                            </h2>
                            <p class="mt-0.5 text-sm text-slate-300">Atur nama, perusahaan, prioritas, dan deskripsi role.</p>
                        </div>
                    </div>
                    <button type="button" wire:click="closeModal" aria-label="Tutup modal"
                        class="rounded-lg p-2 text-2xl leading-none text-slate-400 transition hover:bg-white/10 hover:text-white">&times;</button>
                </div>

                <form wire:submit="saveRole" class="space-y-4 px-6 py-5">
                    <div>
                        <label for="roleCompany"
                            class="mb-1.5 block text-sm font-medium text-slate-700">Perusahaan</label>
                        <select id="roleCompany" wire:model="perusahaanId"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-100">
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
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-100 disabled:bg-slate-100 disabled:text-slate-500">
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
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-100">
                            @error('levelPrioritas')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="roleDescription" class="mb-1.5 block text-sm font-medium text-slate-700">Deskripsi
                            <span class="font-normal text-slate-400">(opsional)</span></label>
                        <textarea id="roleDescription" wire:model="deskripsi" rows="3"
                            class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-100"></textarea>
                        @error('deskripsi')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">
                        <button type="button" wire:click="closeModal"
                            class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="saveRole"
                            class="rounded-xl bg-orange-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-orange-500/30 transition hover:bg-orange-600 disabled:opacity-60">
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