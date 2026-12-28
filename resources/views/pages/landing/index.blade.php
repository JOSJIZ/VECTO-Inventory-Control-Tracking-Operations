<x-layouts::app title="VECTO - Website Manajemen Gudang">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @php
        $foto = fn ($id, $w = 800) => "https://images.pexels.com/photos/$id/pexels-photo-$id.jpeg?auto=compress&cs=tinysrgb&w=$w";
        $paket = [
            ['Normal', 'Rp 99.000', ['Manajemen stok dasar', 'Laporan transaksi', '1 akun administrator', 'Dukungan email']],
            ['Premium', 'Rp 249.000', ['Semua fitur Normal', 'Laporan lanjutan', 'Kelola banyak akun', 'Dukungan prioritas']],
            ['Super Premium', 'Rp 499.000', ['Semua fitur Premium', 'Akses analitik lengkap', 'Integrasi khusus', 'Dukungan teknis prioritas']],
        ];
        $langkah = [
            ['Daftarkan perusahaan', 'Buat akun dan pilih paket akses sesuai kebutuhan tim.', 4484075],
            ['Catat barang', 'Masukkan data stok gudang dengan rapi dan terstruktur.', 4484150],
            ['Pantau stok', 'Lihat pergerakan barang dan laporan secara real-time.', 4487359],
        ];
        $keunggulan = [
            [
                'judul' => 'Terhubung',
                'isi' => 'Data operasional tersaji dalam satu tempat sehingga koordinasi antar tim jadi lebih cepat.',
                'ikon' => 'M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1',
            ],
            [
                'judul' => 'Skalabel',
                'isi' => 'Paket fleksibel yang mudah menyesuaikan pertumbuhan dan kebutuhan perusahaan Anda.',
                'ikon' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6',
            ],
            [
                'judul' => 'Dukungan responsif',
                'isi' => 'Tim teknis kami siap membantu dengan cepat kapan pun perusahaan Anda mengalami kendala.',
                'ikon' => 'M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z',
            ],
        ];
    @endphp

    <main class="min-h-screen overflow-x-clip scroll-smooth bg-white font-['Plus_Jakarta_Sans',sans-serif] text-[#17132b] selection:bg-[#ff5a30]/15 selection:text-[#ff5a30]">
        {{-- Navbar Sticky --}}
        <nav class="sticky top-0 z-50 border-b border-gray-100/80 bg-white/85 backdrop-blur-md">
            <div class="mx-auto flex h-20 max-w-6xl items-center justify-between px-5 sm:px-8">
                <a href="{{ url('/') }}" class="flex items-center gap-2 text-xl font-extrabold tracking-tight">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#ff5a30] text-sm font-black text-white shadow-sm shadow-orange-500/30">V</span>
                    <span>VECTO<span class="text-[#ff5a30]">.</span></span>
                </a>
                <div class="hidden items-center gap-8 text-sm font-semibold text-gray-600 md:flex">
                    <a href="#paket" class="transition hover:text-[#ff5a30]">Paket</a>
                    <a href="#cara" class="transition hover:text-[#ff5a30]">Cara kerja</a>
                    <a href="#keunggulan" class="transition hover:text-[#ff5a30]">Keunggulan</a>
                </div>
                <div class="flex items-center gap-2 text-sm font-bold sm:gap-3">
                    <a href="{{ route('login') }}" class="rounded-lg px-4 py-2.5 text-gray-700 transition hover:bg-gray-50 hover:text-[#ff5a30]">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-[#ff5a30] px-5 py-2.5 text-white shadow-sm shadow-orange-500/25 transition hover:-translate-y-0.5 hover:bg-[#e6471f] hover:shadow-md hover:shadow-orange-500/30">Daftar</a>
                </div>
            </div>
        </nav>

        {{-- Hero + Bar Pilihan --}}
        <header class="relative overflow-hidden bg-gradient-to-b from-[#fff7f5] via-white to-white pb-10 pt-12 sm:pt-16">
            {{-- Dekorasi Latar Lembut --}}
            <div class="pointer-events-none absolute -top-24 left-1/2 h-96 w-[48rem] -translate-x-1/2 rounded-full bg-[#ff5a30]/[0.07] blur-3xl"></div>

            <div class="relative mx-auto max-w-6xl px-5 sm:px-8">
                <div class="mx-auto max-w-3xl text-center">
                    <span class="inline-flex items-center gap-2 rounded-full border border-[#ff5a30]/20 bg-[#fff0ec] px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-[#d63f18]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#ff5a30]"></span>
                        Platform Manajemen Gudang Modern
                    </span>
                    <h1 class="mt-6 text-4xl font-extrabold leading-[1.12] tracking-tight text-[#17132b] sm:text-5xl lg:text-6xl">
                        Website untuk mengelola gudang <span class="text-[#ff5a30]">perusahaan Anda</span>
                    </h1>
                    <p class="mx-auto mt-5 max-w-xl text-base leading-relaxed text-gray-600 sm:text-lg">
                        Dapatkan akses ke VECTO untuk mencatat, melacak, dan memantau barang di gudang secara terpusat dan akurat.
                    </p>
                </div>

                {{-- Hero Image --}}
                <div class="relative mt-10 overflow-hidden rounded-3xl shadow-2xl shadow-gray-900/10 ring-1 ring-gray-900/5 sm:mt-12">
                    <img src="{{ $foto(4484154, 1600) }}" alt="Petugas memeriksa stok di gudang" class="h-72 w-full object-cover sm:h-[28rem]">
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#17132b]/40 via-transparent to-transparent"></div>
                </div>

                {{-- Floating Form Bar --}}
                <form action="{{ route('register') }}" method="get" class="relative z-10 mx-auto -mt-10 grid max-w-4xl gap-5 rounded-2xl border border-gray-100 bg-white p-5 shadow-xl shadow-gray-900/10 sm:-mt-12 sm:grid-cols-[1fr_1fr_auto] sm:items-end sm:p-6">
                    <label class="block">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Kebutuhan</span>
                        <select name="kebutuhan" class="mt-2 w-full rounded-xl border border-gray-200 bg-gray-50/70 px-3.5 py-3 text-sm font-semibold text-[#17132b] transition focus:border-[#ff5a30] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#ff5a30]/20">
                            <option>Manajemen stok</option>
                            <option>Laporan transaksi</option>
                            <option>Analitik</option>
                        </select>
                    </label>
                    <label class="block">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Paket</span>
                        <select name="paket" class="mt-2 w-full rounded-xl border border-gray-200 bg-gray-50/70 px-3.5 py-3 text-sm font-semibold text-[#17132b] transition focus:border-[#ff5a30] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#ff5a30]/20">
                            @foreach ($paket as [$nama])
                                <option>{{ $nama }}</option>
                            @endforeach
                        </select>
                    </label>
                    <button type="submit" class="inline-flex h-[46px] items-center justify-center gap-2 rounded-xl bg-[#ff5a30] px-8 text-sm font-bold text-white shadow-md shadow-orange-500/25 transition hover:-translate-y-0.5 hover:bg-[#e6471f] hover:shadow-lg hover:shadow-orange-500/30">
                        <span>Mulai</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </button>
                </form>
            </div>
        </header>

        {{-- Section Paket --}}
        <section id="paket" class="mx-auto max-w-6xl px-5 py-20 sm:px-8 lg:py-24">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-xs font-bold uppercase tracking-widest text-[#ff5a30]">Harga Transparan</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-[#17132b] sm:text-4xl">Paket akses VECTO</h2>
                <p class="mt-3 text-sm text-gray-600 sm:text-base">Pilih paket yang paling sesuai dengan skala operasional gudang perusahaan Anda.</p>
            </div>

            <div class="mt-12 grid items-stretch gap-6 md:grid-cols-3 lg:gap-8">
                @foreach ($paket as [$nama, $harga, $fitur])
                    @php $utama = $loop->index === 1; @endphp
                    <article class="relative flex flex-col rounded-3xl p-8 transition duration-300 {{ $utama ? 'bg-[#ff5a30] text-white shadow-2xl shadow-orange-500/30 ring-2 ring-[#ff5a30] md:-translate-y-2' : 'bg-white text-[#17132b] shadow-lg shadow-gray-200/60 ring-1 ring-gray-100 hover:-translate-y-1 hover:shadow-xl' }}">
                        @if ($utama)
                            <span class="absolute -top-3.5 left-1/2 -translate-x-1/2 rounded-full bg-[#17132b] px-4 py-1 text-[11px] font-bold uppercase tracking-wider text-white shadow-md">
                                Paling Populer
                            </span>
                        @endif

                        <h3 class="text-lg font-bold {{ $utama ? 'text-white' : 'text-[#17132b]' }}">{{ $nama }}</h3>
                        <p class="mt-3 flex items-baseline gap-1">
                            <span class="text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $harga }}</span>
                            <span class="text-sm font-medium {{ $utama ? 'text-white/80' : 'text-gray-500' }}">/bulan</span>
                        </p>

                        <hr class="my-6 {{ $utama ? 'border-white/20' : 'border-gray-100' }}">

                        <ul class="mb-8 space-y-3.5 text-sm font-medium">
                            @foreach ($fitur as $item)
                                <li class="flex items-start gap-3">
                                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full {{ $utama ? 'bg-white/20 text-white' : 'bg-[#fff0ec] text-[#ff5a30]' }}">
                                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </span>
                                    <span class="{{ $utama ? 'text-white/95' : 'text-gray-600' }}">{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <a href="{{ route('register') }}" class="mt-auto rounded-xl py-3.5 text-center text-sm font-bold transition {{ $utama ? 'bg-white text-[#ff5a30] shadow-md hover:bg-orange-50' : 'bg-[#fff0ec] text-[#d63f18] hover:bg-[#ff5a30] hover:text-white' }}">
                            Pilih paket
                        </a>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- Section Cara Kerja --}}
        <section id="cara" class="border-y border-orange-100/60 bg-[#fff9f7] py-20 lg:py-24">
            <div class="mx-auto max-w-6xl px-5 text-center sm:px-8">
                <p class="text-xs font-bold uppercase tracking-widest text-[#ff5a30]">Alur Sederhana</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-[#17132b] sm:text-4xl">Bagaimana cara kerjanya?</h2>
                <p class="mx-auto mt-3 max-w-xl text-sm text-gray-600 sm:text-base">Mulai kelola gudang Anda hanya dalam tiga langkah praktis tanpa proses rumit.</p>

                <ol class="mt-12 grid gap-8 md:grid-cols-3">
                    @foreach ($langkah as [$judul, $isi, $id])
                        <li class="group relative rounded-3xl bg-white p-8 shadow-sm ring-1 ring-orange-100/80 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-orange-500/5">
                            <span class="absolute right-6 top-6 text-xs font-extrabold tracking-widest text-[#ff5a30]/50">0{{ $loop->iteration }}</span>
                            <div class="relative mx-auto h-36 w-36 overflow-hidden rounded-full ring-4 ring-[#fff0ec] transition duration-300 group-hover:ring-[#ff5a30]/20">
                                <img src="{{ $foto($id, 400) }}" alt="{{ $judul }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            </div>
                            <h3 class="mt-6 text-lg font-bold text-[#17132b]">{{ $judul }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-gray-600">{{ $isi }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- Section Keunggulan --}}
        <section id="keunggulan" class="mx-auto max-w-6xl px-5 py-20 sm:px-8 lg:py-24">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-xs font-bold uppercase tracking-widest text-[#ff5a30]">Nilai Lebih</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-[#17132b] sm:text-4xl">Kenapa VECTO</h2>
                <p class="mt-3 text-sm text-gray-600 sm:text-base">Dirancang khusus untuk mempermudah operasional gudang perusahaan Anda setiap hari.</p>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-2 lg:gap-8">
                <article class="group flex flex-col overflow-hidden rounded-3xl bg-white shadow-lg shadow-gray-200/50 ring-1 ring-gray-100 md:row-span-3">
                    <div class="overflow-hidden">
                        <img src="{{ $foto(4484042) }}" alt="Mudah digunakan" loading="lazy" class="h-72 w-full object-cover transition duration-500 group-hover:scale-105 lg:h-80">
                    </div>
                    <div class="flex flex-1 flex-col justify-center p-8">
                        <span class="inline-flex w-fit rounded-lg bg-[#fff0ec] px-3 py-1 text-xs font-bold text-[#ff5a30]">Ramah Pengguna</span>
                        <h3 class="mt-4 text-2xl font-extrabold text-[#17132b]">Mudah digunakan</h3>
                        <p class="mt-2 text-sm leading-relaxed text-gray-600 sm:text-base">Antarmuka sederhana dan intuitif sehingga tim gudang maupun manajemen bisa langsung bekerja tanpa pelatihan panjang.</p>
                    </div>
                </article>

                @foreach ($keunggulan as $item)
                    <article class="flex items-start gap-5 rounded-3xl bg-white p-7 shadow-sm ring-1 ring-gray-100 transition duration-300 hover:border-orange-200 hover:shadow-lg hover:shadow-gray-200/50">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#fff0ec] text-[#ff5a30]">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['ikon'] }}" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-[#17132b]">{{ $item['judul'] }}</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-gray-600">{{ $item['isi'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- Section CTA --}}
        <section class="mx-auto max-w-6xl px-5 pb-20 sm:px-8 lg:pb-24">
            <div class="relative overflow-hidden rounded-3xl shadow-2xl shadow-gray-900/10">
                <img src="{{ $foto(4484078, 1600) }}" alt="Petugas gudang dengan tablet di dekat rak" loading="lazy" class="h-80 w-full object-cover sm:h-96">
                <div class="absolute inset-0 bg-gradient-to-t from-[#17132b]/70 via-[#17132b]/20 to-transparent"></div>
            </div>
            <div class="relative z-10 mx-4 -mt-16 flex flex-col items-start justify-between gap-6 rounded-2xl border border-gray-100 bg-white p-7 shadow-xl shadow-gray-900/10 sm:mx-10 sm:flex-row sm:items-center sm:p-9">
                <div>
                    <h2 class="text-2xl font-extrabold tracking-tight text-[#17132b]">Siap mengelola gudang dengan VECTO?</h2>
                    <p class="mt-1.5 text-sm text-gray-600">Daftarkan perusahaan Anda dan mulai gunakan websitenya hari ini.</p>
                </div>
                <a href="{{ route('register') }}" class="inline-flex shrink-0 items-center gap-2 rounded-xl bg-[#ff5a30] px-7 py-3.5 text-sm font-bold text-white shadow-md shadow-orange-500/25 transition hover:-translate-y-0.5 hover:bg-[#e6471f] hover:shadow-lg hover:shadow-orange-500/30">
                    <span>Daftar sekarang</span>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
            </div>
        </section>

        {{-- Footer --}}
        <footer class="bg-[#17132b] text-sm text-gray-300">
            <div class="mx-auto grid max-w-6xl gap-10 px-5 py-14 sm:px-8 md:grid-cols-3">
                <div>
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-lg font-extrabold text-white">
                        <span class="flex h-7 w-7 items-center justify-center rounded-md bg-[#ff5a30] text-xs font-black text-white">V</span>
                        <span>VECTO<span class="text-[#ff5a30]">.</span></span>
                    </a>
                    <p class="mt-4 max-w-xs leading-relaxed text-gray-400">Layanan akses website manajemen gudang terpadu untuk perusahaan modern.</p>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-white">Navigasi</p>
                    <div class="mt-4 flex flex-col gap-2.5 text-gray-400">
                        <a href="#paket" class="w-fit transition hover:text-[#ff5a30]">Paket</a>
                        <a href="#cara" class="w-fit transition hover:text-[#ff5a30]">Cara kerja</a>
                        <a href="#keunggulan" class="w-fit transition hover:text-[#ff5a30]">Keunggulan</a>
                    </div>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-white">Tentang Pengembang</p>
                    <p class="mt-4 leading-relaxed text-gray-400">Dikembangkan oleh <span class="font-semibold text-white">NEXORA Labs</span>, layanan software untuk UKM dan perusahaan Indonesia.</p>
                </div>
            </div>
            <div class="border-t border-white/10">
                <p class="mx-auto max-w-6xl px-5 py-6 text-center text-xs text-gray-500 sm:px-8">© {{ date('Y') }} NEXORA Labs. Seluruh hak cipta dilindungi.</p>
            </div>
        </footer>
    </main>
</x-layouts::app>