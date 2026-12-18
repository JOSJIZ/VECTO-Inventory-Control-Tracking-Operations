<x-layouts::app title="VECTO - Website Manajemen Gudang">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">

    @php
        $foto = fn ($id, $w = 800) => "https://images.pexels.com/photos/$id/pexels-photo-$id.jpeg?auto=compress&cs=tinysrgb&w=$w";
        $paket = [
            ['Normal', 'Rp 99.000', ['Manajemen stok dasar', 'Laporan transaksi', '1 akun administrator', 'Dukungan email']],
            ['Premium', 'Rp 249.000', ['Semua fitur Normal', 'Laporan lanjutan', 'Kelola banyak akun', 'Dukungan prioritas']],
            ['Super Premium', 'Rp 499.000', ['Semua fitur Premium', 'Akses analitik lengkap', 'Integrasi khusus', 'Dukungan teknis prioritas']],
        ];
        $langkah = [
            ['Daftarkan perusahaan', 'Buat akun dan pilih paket akses.', 4484075],
            ['Catat barang', 'Masukkan data stok gudang.', 4484150],
            ['Pantau stok', 'Lihat pergerakan barang.', 4487359],
        ];
    @endphp

    <main class="min-h-screen overflow-x-clip scroll-smooth bg-white font-['Plus_Jakarta_Sans',sans-serif] text-[#17132b]">
        <nav class="mx-auto flex h-20 max-w-6xl items-center justify-between px-5">
            <a href="{{ url('/') }}" class="text-xl font-extrabold">VECTO<span class="text-[#ff5a30]">.</span></a>
            <div class="hidden gap-8 text-sm font-medium md:flex">
                <a href="#paket" class="hover:text-[#ff5a30]">Paket</a>
                <a href="#cara" class="hover:text-[#ff5a30]">Cara kerja</a>
                <a href="#keunggulan" class="hover:text-[#ff5a30]">Keunggulan</a>
            </div>
            <div class="flex items-center gap-2 text-sm font-bold">
                <a href="{{ route('login') }}" class="px-3 py-2 hover:text-[#ff5a30]">Masuk</a>
                <a href="{{ route('register') }}" class="rounded-lg bg-[#ff5a30] px-5 py-2.5 text-white hover:bg-[#e6471f]">Daftar</a>
            </div>
        </nav>

        {{-- Hero + bar pilihan --}}
        <header class="mx-auto max-w-6xl px-5">
            <h1 class="mx-auto max-w-2xl pt-8 text-center text-4xl font-extrabold leading-tight sm:text-6xl">Website untuk mengelola gudang perusahaan Anda</h1>
            <p class="mx-auto max-w-xl pb-8 pt-4 text-center text-gray-600">Dapatkan akses ke VECTO untuk mencatat, melacak, dan memantau barang di gudang secara terpusat.</p>
            <img src="{{ $foto(4484154, 1600) }}" alt="Petugas memeriksa stok di gudang" class="h-72 w-full rounded-2xl object-cover sm:h-[28rem]">
            <form action="{{ route('register') }}" method="get" class="relative mx-auto -mt-12 grid max-w-4xl gap-4 rounded-2xl bg-white p-5 shadow-xl sm:grid-cols-[1fr_1fr_auto] sm:items-end">
                <label class="text-xs font-bold text-gray-500">Kebutuhan
                    <select name="kebutuhan" class="mt-1 w-full border-0 border-b border-gray-200 bg-white px-0 text-sm text-[#17132b]">
                        <option>Manajemen stok</option><option>Laporan transaksi</option><option>Analitik</option>
                    </select>
                </label>
                <label class="text-xs font-bold text-gray-500">Paket
                    <select name="paket" class="mt-1 w-full border-0 border-b border-gray-200 bg-white px-0 text-sm text-[#17132b]">
                        @foreach ($paket as [$nama]) <option>{{ $nama }}</option> @endforeach
                    </select>
                </label>
                <button class="rounded-lg bg-[#ff5a30] px-8 py-3 text-sm font-bold text-white hover:bg-[#e6471f]">Mulai</button>
            </form>
        </header>

        <section id="paket" class="mx-auto max-w-6xl px-5 py-20">
            <h2 class="text-3xl font-extrabold">Paket akses VECTO</h2>
            <div class="mt-8 grid gap-6 md:grid-cols-3">
                @foreach ($paket as [$nama, $harga, $fitur])
                    @php $utama = $loop->index === 1; @endphp
                    <article class="flex flex-col rounded-2xl p-7 {{ $utama ? 'bg-[#ff5a30] text-white shadow-xl shadow-orange-200' : 'bg-white shadow-lg shadow-gray-100 ring-1 ring-gray-100' }}">
                        <h3 class="font-bold">{{ $nama }}</h3>
                        <p class="mt-2 text-3xl font-extrabold">{{ $harga }}<span class="text-sm font-medium opacity-70"> /bulan</span></p>
                        <ul class="mb-8 mt-5 space-y-2 text-sm">
                            @foreach ($fitur as $item) <li>{{ $item }}</li> @endforeach
                        </ul>
                        <a href="{{ route('register') }}" class="mt-auto rounded-lg py-3 text-center text-sm font-bold {{ $utama ? 'bg-white text-[#ff5a30]' : 'bg-[#fff0ec] text-[#d63f18] hover:bg-[#ffe2da]' }}">Pilih paket</a>
                    </article>
                @endforeach
            </div>
        </section>

        <section id="cara" class="mx-auto max-w-6xl px-5 pb-20 text-center">
            <h2 class="text-3xl font-extrabold">Bagaimana cara kerjanya?</h2>
            <ol class="mt-8 grid gap-6 md:grid-cols-3">
                @foreach ($langkah as [$judul, $isi, $id])
                    <li class="rounded-2xl bg-[#fff0ec] p-8">
                        <img src="{{ $foto($id, 400) }}" alt="" loading="lazy" class="mx-auto h-36 w-36 rounded-full object-cover">
                        <h3 class="mt-6 text-lg font-bold">{{ $judul }}</h3>
                        <p class="mt-1 text-sm text-gray-600">{{ $isi }}</p>
                    </li>
                @endforeach
            </ol>
        </section>

        <section class="mx-auto max-w-6xl px-5 pb-20">
            <img src="{{ $foto(4484078, 1600) }}" alt="Petugas gudang dengan tablet di dekat rak" loading="lazy" class="h-80 w-full rounded-2xl object-cover">
            <div class="relative mx-4 -mt-16 flex flex-col items-start justify-between gap-5 rounded-2xl bg-white p-7 shadow-xl sm:mx-12 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-2xl font-extrabold">Siap mengelola gudang dengan VECTO?</h2>
                    <p class="mt-1 text-sm text-gray-600">Daftarkan perusahaan Anda dan mulai gunakan websitenya.</p>
                </div>
                <a href="{{ route('register') }}" class="rounded-lg bg-[#ff5a30] px-6 py-3 text-sm font-bold text-white hover:bg-[#e6471f]">Daftar sekarang</a>
            </div>
        </section>

        <section id="keunggulan" class="mx-auto max-w-6xl px-5 pb-20">
            <h2 class="text-center text-3xl font-extrabold">Kenapa VECTO</h2>
            <div class="mt-8 grid gap-6 md:grid-cols-2">
                <article class="overflow-hidden rounded-2xl shadow-lg ring-1 ring-gray-100 md:row-span-3">
                    <img src="{{ $foto(4484042) }}" alt="" loading="lazy" class="h-72 w-full object-cover">
                    <div class="p-6">
                        <h3 class="text-lg font-bold">Mudah digunakan</h3>
                        <p class="mt-1 text-sm text-gray-600">Antarmuka sederhana sehingga tim bisa langsung bekerja.</p>
                    </div>
                </article>
                @foreach (['Terhubung' => 'Data operasional tersaji dalam satu tempat.', 'Skalabel' => 'Paket menyesuaikan kebutuhan perusahaan.', 'Dukungan responsif' => 'Tim siap membantu saat ada kendala.'] as $judul => $isi)
                        <article class="rounded-2xl p-6 shadow-lg ring-1 ring-gray-100">
                            <h3 class="text-lg font-bold">{{ $judul }}</h3>
                            <p class="mt-1 text-sm text-gray-600">{{ $isi }}</p>
                        </article>
                @endforeach
            </div>
        </section>

        <footer class="bg-[#17132b] text-sm text-gray-300">
            <div class="mx-auto grid max-w-6xl gap-8 px-5 py-12 md:grid-cols-3">
                <div>
                    <p class="text-lg font-extrabold text-white">VECTO<span class="text-[#ff5a30]">.</span></p>
                    <p class="mt-3">Layanan akses website manajemen gudang untuk perusahaan.</p>
                </div>
                <div class="flex flex-col gap-2">
                    <a href="#paket">Paket</a><a href="#cara">Cara kerja</a><a href="#keunggulan">Keunggulan</a>
                </div>
                <p>Dikembangkan oleh NEXORA Labs, layanan software untuk UKM dan perusahaan Indonesia.</p>
            </div>
            <p class="border-t border-white/10 py-5 text-center text-xs">© {{ date('Y') }} NEXORA Labs</p>
        </footer>
    </main>
</x-layouts::app>