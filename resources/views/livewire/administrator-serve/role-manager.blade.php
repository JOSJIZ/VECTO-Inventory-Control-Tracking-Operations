<div>
    @if (session('status'))
        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700"
            role="status">
            {{ session('status') }}
        </div>
    @endif

    @error('role')
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700"
            role="alert">
            {{ $message }}
        </div>
    @enderror

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="text-base font-bold text-[#0b1b3a]">Daftar role</h2>
                <p class="text-xs text-slate-500">Total {{ number_format($roles->total()) }} role.</p>
            </div>
            <button type="button" wire:click="createRole"
                class="rounded-lg bg-orange-500 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-600">
                + Tambah role
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="whitespace-nowrap bg-orange-500 text-xs uppercase tracking-wide text-white">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Nama role</th>
                        <th class="px-4 py-3 font-semibold">Perusahaan</th>
                        <th class="px-4 py-3 text-center font-semibold">Prioritas</th>
                        <th class="px-4 py-3 text-center font-semibold">Pengguna</th>
                        <th class="px-4 py-3 font-semibold">Deskripsi</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($roles as $item)
                        <tr wire:key="role-{{ $item->id_role }}" class="hover:bg-orange-50/50">
                            <td class="whitespace-nowrap px-4 py-3.5 font-semibold capitalize text-[#0b1b3a]">
                                {{ $item->nama_role }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-slate-700">
                                {{ $item->perusahaan?->nama_perusahaan ?? '—' }}</td>
                            <td class="px-4 py-3.5 text-center text-slate-600">{{ $item->level_prioritas }}</td>
                            <td class="px-4 py-3.5 text-center text-slate-600">{{ $item->memberships_count }}</td>
                            <td class="px-4 py-3.5 text-slate-600">{{ $item->deskripsi ?: '—' }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                <button type="button" wire:click="editRole({{ $item->id_role }})"
                                    class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-200">
                                    Edit
                                </button>

                                @if (auth()->user()?->isAdministratorLayanan() && $item->perusahaan?->bisaDibersihkan() && $item->memberships_count == 0)
                                    <button type="button" wire:click="deleteRole({{ $item->id_role }})"
                                        wire:confirm="Hapus role {{ $item->nama_role }}?"
                                        class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-100">
                                        Hapus
                                    </button>
                                @else
                                    <button type="button" disabled title="Tidak memenuhi syarat hapus"
                                        class="cursor-not-allowed rounded-lg bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-300">
                                        Hapus
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada role.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($roles->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">{{ $roles->links() }}</div>
        @endif
    </section>

    {{-- Modal tambah / edit --}}
    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/40 p-4">
            <form wire:submit="saveRole"
                class="max-h-full w-full max-w-md space-y-4 overflow-y-auto rounded-xl bg-white p-5 shadow-xl">
                <h3 class="text-lg font-bold text-[#0b1b3a]">{{ $roleId ? 'Edit role' : 'Tambah role' }}</h3>

                <label class="block text-sm font-medium text-slate-700">
                    Perusahaan
                    <select wire:model="perusahaanId" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2">
                        <option value="">Pilih perusahaan</option>
                        @foreach ($perusahaanList as $perusahaan)
                            <option value="{{ $perusahaan->id_perusahaan }}">{{ $perusahaan->nama_perusahaan }}
                            </option>
                        @endforeach
                    </select>
                    @error('perusahaanId')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </label>

                <label class="block text-sm font-medium text-slate-700">
                    Nama role
                    <input type="text" wire:model="namaRole"
                        class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2">
                    @error('namaRole')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </label>

                <label class="block text-sm font-medium text-slate-700">
                    Prioritas
                    <input type="number" min="1" wire:model="levelPrioritas"
                        class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2">
                    @error('levelPrioritas')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </label>

                <label class="block text-sm font-medium text-slate-700">
                    Deskripsi
                    <textarea wire:model="deskripsi" rows="3" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"></textarea>
                    @error('deskripsi')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </label>

                <div class="flex justify-end gap-2">
                    <button type="button" wire:click="closeModal"
                        class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700">Batal</button>
                    <button type="submit" wire:loading.attr="disabled"
                        class="rounded-lg bg-orange-500 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-600">Simpan</button>
                </div>
            </form>
        </div>
    @endif
</div>
