<x-layouts::dahsboard_admin_client title="Perusahaan | Client VECTO">
    <section class="mb-8">
        <p class="text-sm font-semibold text-orange-600">Client workspace</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Perusahaan</h1>
        <p class="mt-2 text-sm text-slate-500">Informasi perusahaan yang terhubung dengan akun Anda.</p>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <h2 class="font-semibold text-slate-900">Informasi perusahaan</h2>
        <dl class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <dt class="text-xs font-medium text-slate-500">Nama perusahaan</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-800">{{ $perusahaan->nama_perusahaan }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-slate-500">Paket layanan</dt>
                <dd class="mt-1 text-sm font-semibold capitalize text-slate-800">
                    {{ str_replace('_', ' ', $perusahaan->status_layanan) }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-slate-500">Alamat</dt>
                <dd class="mt-1 text-sm text-slate-800">{{ $perusahaan->alamat_perusahaan }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-slate-500">Nomor telepon</dt>
                <dd class="mt-1 text-sm text-slate-800">{{ $perusahaan->nomor_perusahaan }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-slate-500">Nomor cadangan</dt>
                <dd class="mt-1 text-sm text-slate-800">{{ $perusahaan->nomor_cadangan ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-slate-500">Deskripsi</dt>
                <dd class="mt-1 text-sm text-slate-800">{{ $perusahaan->deskripsi_perusahaan ?: '—' }}</dd>
            </div>
        </dl>
    </section>
</x-layouts::dahsboard_admin_client>
