<div>
    @if (session('status'))
        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700"
            role="status">
            {{ session('status') }}
        </div>
    @endif

    @error('perusahaan')
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700"
            role="alert">
            {{ $message }}
        </div>
    @enderror

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="text-base font-bold text-[#0b1b3a]">Daftar perusahaan</h2>
                <p class="text-xs text-slate-500">Total {{ number_format($perusahaan->total()) }} perusahaan.</p>
            </div>
            <button type="button" wire:click="createPerusahaan"
                class="rounded-lg bg-orange-500 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-600">
                + Tambah perusahaan
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="whitespace-nowrap bg-orange-500 text-xs uppercase tracking-wide text-white">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Perusahaan</th>
                        <th class="px-4 py-3 font-semibold">Layanan</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Masa layanan</th>
                        <th class="px-4 py-3 font-semibold">Harga / bulan</th>
                        <th class="px-4 py-3 text-center font-semibold">Role</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($perusahaan as $item)
                        <tr wire:key="perusahaan-{{ $item->id_perusahaan }}" class="hover:bg-orange-50/50">
                            <td class="px-4 py-3.5">
                                <div class="font-semibold text-[#0b1b3a]">{{ $item->nama_perusahaan }}</div>
                                <div class="max-w-56 truncate text-xs text-slate-500"
                                    title="{{ $item->alamat_perusahaan }}">
                                    {{ $item->alamat_perusahaan }}
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5">
                                <span
                                    class="inline-block rounded-full bg-orange-100 px-2.5 py-1 text-xs font-semibold capitalize text-orange-700">
                                    {{ str_replace('_', ' ', $item->status_layanan) }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 capitalize text-slate-700">
                                {{ str_replace('_', ' ', $item->status_operasional) }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-slate-600">
                                {{ $item->tanggal_mulai_layanan ? \Illuminate\Support\Carbon::parse($item->tanggal_mulai_layanan)->format('d M Y') : '—' }}
                                <span class="text-slate-400">s/d</span>
                                {{ $item->tanggal_akhir_layanan ? \Illuminate\Support\Carbon::parse($item->tanggal_akhir_layanan)->format('d M Y') : '—' }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 font-semibold text-[#0b1b3a]">
                                Rp {{ number_format((float) $item->harga_per_bulan, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3.5 text-center text-slate-600">{{ $item->roles_count }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                <button type="button" wire:click="editPerusahaan({{ $item->id_perusahaan }})"
                                    class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-200">
                                    Edit
                                </button>

                                @if (auth()->user()?->isAdministratorLayanan() && $item->bisaDibersihkan() && $item->roles_count == 0)
                                    <button type="button" wire:click="deletePerusahaan({{ $item->id_perusahaan }})"
                                        wire:confirm="Hapus perusahaan {{ $item->nama_perusahaan }}?"
                                        class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-100">
                                        Hapus
                                    </button>
                                @else
                                    <button type="button" disabled
                                        title="Tidak memenuhi syarat hapus"
                                        class="cursor-not-allowed rounded-lg bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-300">
                                        Hapus
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada perusahaan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($perusahaan->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">{{ $perusahaan->links() }}</div>
        @endif
    </section>

    {{-- Modal tambah / edit --}}
    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/40 p-4">
            <form wire:submit="savePerusahaan"
                class="max-h-full w-full max-w-lg space-y-4 overflow-y-auto rounded-xl bg-white p-5 shadow-xl">
                <h3 class="text-lg font-bold text-[#0b1b3a]">
                    {{ $perusahaanId ? 'Edit perusahaan' : 'Tambah perusahaan' }}
                </h3>

                <label class="block text-sm font-medium text-slate-700">
                    Nama perusahaan
                    <input type="text" wire:model="namaPerusahaan"
                        class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2">
                    @error('namaPerusahaan')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </label>

                <label class="block text-sm font-medium text-slate-700">
                    Alamat perusahaan
                    <textarea wire:model="alamatPerusahaan" rows="2"
                        class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"></textarea>
                    @error('alamatPerusahaan')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </label>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <label class="block text-sm font-medium text-slate-700">
                        Nomor perusahaan
                        <input type="text" wire:model="nomorPerusahaan"
                            class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2">
                        @error('nomorPerusahaan')
                            <span class="text-xs text-red-600">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="block text-sm font-medium text-slate-700">
                        Nomor cadangan
                        <input type="text" wire:model="nomorCadangan"
                            class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2">
                        @error('nomorCadangan')
                            <span class="text-xs text-red-600">{{ $message }}</span>
                        @enderror
                    </label>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <label class="block text-sm font-medium text-slate-700">
                        Status layanan
                        <select wire:model="statusLayanan"
                            class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2">
                            <option value="normal">Normal</option>
                            <option value="premium">Premium</option>
                            <option value="super_premium">Super premium</option>
                            <option value="administrator">Administrator</option>
                        </select>
                        @error('statusLayanan')
                            <span class="text-xs text-red-600">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="block text-sm font-medium text-slate-700">
                        Status operasional
                        <select wire:model="statusOperasional"
                            class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2">
                            <option value="dalam_proses">Dalam proses</option>
                            <option value="berjalan">Berjalan</option>
                            <option value="ditangguhkan">Ditangguhkan</option>
                        </select>
                        @error('statusOperasional')
                            <span class="text-xs text-red-600">{{ $message }}</span>
                        @enderror
                    </label>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <label class="block text-sm font-medium text-slate-700">
                        Tanggal mulai layanan
                        <input type="date" wire:model="tanggalMulaiLayanan"
                            class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2">
                        @error('tanggalMulaiLayanan')
                            <span class="text-xs text-red-600">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="block text-sm font-medium text-slate-700">
                        Tanggal akhir layanan
                        <input type="date" wire:model="tanggalAkhirLayanan"
                            class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2">
                        @error('tanggalAkhirLayanan')
                            <span class="text-xs text-red-600">{{ $message }}</span>
                        @enderror
                    </label>
                </div>

                <label class="block text-sm font-medium text-slate-700">
                    Harga per bulan
                    <input type="number" min="0" step="0.01" wire:model="hargaPerBulan"
                        class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2">
                    @error('hargaPerBulan')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </label>

                <label class="block text-sm font-medium text-slate-700">
                    Deskripsi
                    <textarea wire:model="deskripsiPerusahaan" rows="3"
                        class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"></textarea>
                    @error('deskripsiPerusahaan')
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