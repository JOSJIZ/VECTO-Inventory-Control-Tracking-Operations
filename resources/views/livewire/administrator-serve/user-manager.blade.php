<div>
    @if (session('status'))
        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700"
            role="status">
            {{ session('status') }}
        </div>
    @endif

    @error('user')
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700"
            role="alert">
            {{ $message }}
        </div>
    @enderror

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="text-base font-bold text-[#0b1b3a]">Daftar pengguna</h2>
                <p class="text-xs text-slate-500">Total {{ number_format($users->total()) }} pengguna.</p>
            </div>
            <button type="button" wire:click="createUser"
                class="rounded-lg bg-orange-500 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-600">
                + Tambah pengguna
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="whitespace-nowrap bg-orange-500 text-xs uppercase tracking-wide text-white">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Nama</th>
                        <th class="px-4 py-3 font-semibold">Username</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 text-center font-semibold">Perusahaan</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $item)
                        @php
                            $memberCount = (int) ($membershipCounts[$item->id_users] ?? 0);
                            $isCurrentUser = auth()->id() === $item->id_users;
                        @endphp
                        <tr wire:key="user-{{ $item->id_users }}" class="hover:bg-orange-50/50">
                            <td class="whitespace-nowrap px-4 py-3.5 font-semibold text-[#0b1b3a]">
                                {{ $item->nama }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-slate-700">
                                {{ $item->username }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-slate-600">
                                {{ $item->email }}</td>
                            <td class="px-4 py-3.5 text-center text-slate-600">{{ $memberCount }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                <button type="button" wire:click="editUser({{ $item->id_users }})"
                                    class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-200">
                                    Edit
                                </button>

                                @if (auth()->user()?->isAdministratorLayanan() &&
                                        !$isCurrentUser &&
                                        $item->memberships->every(fn($m) => (bool) $m->perusahaan?->bisaDibersihkan()))
                                    <button type="button" wire:click="deleteUser({{ $item->id_users }})"
                                        wire:confirm="Hapus pengguna {{ $item->nama }}?"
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
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">{{ $users->links() }}</div>
        @endif
    </section>

    {{-- Modal tambah / edit --}}
    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/40 p-4">
            <form wire:submit="saveUser"
                class="max-h-full w-full max-w-md space-y-4 overflow-y-auto rounded-xl bg-white p-5 shadow-xl">
                <h3 class="text-lg font-bold text-[#0b1b3a]">{{ $userId ? 'Edit pengguna' : 'Tambah pengguna' }}</h3>

                <label class="block text-sm font-medium text-slate-700">
                    Nama
                    <input type="text" wire:model="nama"
                        class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2">
                    @error('nama')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </label>

                <label class="block text-sm font-medium text-slate-700">
                    Username
                    <input type="text" wire:model="username"
                        class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2">
                    @error('username')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </label>

                <label class="block text-sm font-medium text-slate-700">
                    Email
                    <input type="email" wire:model="email"
                        class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2">
                    @error('email')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </label>

                <label class="block text-sm font-medium text-slate-700">
                    Password
                    @if ($userId)
                        <span class="text-xs font-normal text-slate-400">(kosongkan jika tidak diubah)</span>
                    @endif
                    <input type="password" wire:model="password"
                        class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2">
                    @error('password')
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
