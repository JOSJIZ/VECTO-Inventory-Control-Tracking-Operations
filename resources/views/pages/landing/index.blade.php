<x-layouts::app title="VECTO - Warehouse Management System">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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

    <style>
        * {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .vecto-sidebar {
            background: #071e3d;
        }

        .vecto-orange {
            background: #ff6b0b;
        }

        .vecto-orange-text {
            color: #ff6b0b;
        }

        .vecto-menu {
            transition: all .2s ease;
        }

        .vecto-menu:hover,
        .vecto-menu.active {
            background: #ff6b0b;
            color: white;
        }

        .vecto-card {
            border: 1px solid #edf0f4;
            background: white;
            box-shadow: 0 3px 15px rgba(15, 35, 65, .045);
            transition: all .25s ease;
        }

        .vecto-card:hover {
            border-color: #ffd0b3;
            box-shadow: 0 8px 25px rgba(15, 35, 65, .09);
            transform: translateY(-3px);
        }

        .vecto-button {
            background: #ff6b0b;
            transition: all .2s ease;
        }

        .vecto-button:hover {
            background: #e95700;
        }

        .section-label {
            color: #ff6b0b;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .15em;
        }

        @media(max-width: 767px) {
            .vecto-sidebar {
                display: none;
            }

            .vecto-mobile-nav {
                display: flex;
            }

            .vecto-content {
                margin-left: 0 !important;
            }
        }

        @media(min-width: 768px) {
            .vecto-mobile-nav {
                display: none;
            }
        }
    </style>

    <main class="min-h-screen bg-[#f4f6f9] text-[#17243a]">

        {{-- SIDEBAR DESKTOP --}}
        <aside class="vecto-sidebar fixed left-0 top-0 z-50 hidden h-screen w-[250px] flex-col px-5 py-6 md:flex">

            {{-- BRAND --}}
            <a href="{{ url('/') }}" class="mb-10 flex items-center gap-3 px-1">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#ff6b0b] text-2xl font-extrabold text-white">
                    V
                </div>
                <div>
                    <h1 class="text-xl font-extrabold tracking-tight text-white">
                        VECTO<span class="text-[#ff6b0b]">.</span>
                    </h1>
                    <p class="text-[9px] tracking-[.18em] text-gray-400">WAREHOUSE SYSTEM</p>
                </div>
            </a>

            <p class="mb-3 px-3 text-[10px] font-bold tracking-[.16em] text-slate-500">
                MAIN MENU
            </p>

            <nav class="flex flex-col gap-2 text-[13px] font-semibold text-slate-300">

                <a href="{{ url('/') }}" class="vecto-menu active flex items-center gap-3 rounded-lg px-4 py-3">
                    <span>▦</span> Overview
                </a>

                <a href="#paket" class="vecto-menu flex items-center gap-3 rounded-lg px-4 py-3">
                    <span>▤</span> Paket Layanan
                </a>

                <a href="#cara" class="vecto-menu flex items-center gap-3 rounded-lg px-4 py-3">
                    <span>⇄</span> Cara Kerja
                </a>

                <a href="#keunggulan" class="vecto-menu flex items-center gap-3 rounded-lg px-4 py-3">
                    <span>◈</span> Keunggulan
                </a>

            </nav>

            <div class="mt-10 border-t border-white/10 pt-7">
                <p class="mb-3 px-3 text-[10px] font-bold tracking-[.16em] text-slate-500">
                    ACCOUNT
                </p>

                <nav class="flex flex-col gap-2 text-[13px] font-semibold text-slate-300">
                    <a href="{{ route('login') }}" class="vecto-menu flex items-center gap-3 rounded-lg px-4 py-3">
                        <span>♙</span> Masuk
                    </a>

                    <a href="{{ route('register') }}" class="vecto-menu flex items-center gap-3 rounded-lg px-4 py-3">
                        <span>＋</span> Daftar
                    </a>
                </nav>
            </div>

            {{-- SIDEBAR BANNER --}}
            <div class="mt-auto overflow-hidden rounded-xl border border-white/10 bg-[#102c50] p-4">
                <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-[#ff6b0b] text-2xl text-white">
                    ◈
                </div>

                <h3 class="text-sm font-bold text-white">
                    Manage Smarter.
                </h3>

                <h3 class="mt-1 text-sm font-bold text-[#ff8738]">
                    Work Better.
                </h3>

                <p class="mt-3 text-[10px] leading-5 text-slate-400">
                    Kelola aktivitas gudang dalam satu sistem yang terintegrasi.
                </p>
            </div>

            <div class="mt-5 border-t border-white/10 pt-4 text-center text-[9px] text-slate-500">
                © {{ date('Y') }} NEXORA Labs
            </div>

        </aside>


        {{-- MOBILE NAVIGATION --}}
        <header class="vecto-mobile-nav sticky top-0 z-40 flex items-center justify-between border-b border-gray-200 bg-white px-5 py-4">
            <a href="{{ url('/') }}" class="text-xl font-extrabold text-[#071e3d]">
                VECTO<span class="text-[#ff6b0b]">.</span>
            </a>

            <div class="flex items-center gap-3 text-xs font-bold">
                <a href="{{ route('login') }}" class="text-[#071e3d]">Masuk</a>
                <a href="{{ route('register') }}" class="vecto-button rounded-lg px-4 py-2 text-white">Daftar</a>
            </div>
        </header>


        {{-- MAIN CONTENT --}}
        <div class="vecto-content min-h-screen md:ml-[250px]">

            {{-- TOP HEADER --}}
            <header class="sticky top-0 z-30 hidden h-[76px] items-center justify-between border-b border-gray-200 bg-white px-8 md:flex">

                <div>
                    <h2 class="text-lg font-extrabold text-[#17243a]">
                        VECTO Overview
                    </h2>
                    <p class="mt-1 text-[10px] text-gray-500">
                        Welcome to VECTO. Your warehouse management solution.
                    </p>
                </div>

                <div class="flex items-center gap-5">

                    <div class="hidden items-center gap-2 rounded-lg border border-gray-200 bg-[#f8fafc] px-4 py-2 lg:flex">
                        <span class="text-gray-400">⌕</span>
                        <span class="text-[11px] text-gray-400">Warehouse Management</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-[#fff0e7] text-[#ff6b0b]">
                            ♙
                        </div>
                        <div>
                            <p class="text-xs font-bold">Guest User</p>
                            <p class="text-[10px] text-gray-400">Welcome to VECTO</p>
                        </div>
                    </div>

                </div>
            </header>


            {{-- HERO --}}
            <section class="px-5 pb-10 pt-9 md:px-8 md:pt-10">

                <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <span class="section-label">WAREHOUSE MANAGEMENT PLATFORM</span>

                        <h1 class="mt-3 max-w-2xl text-3xl font-extrabold leading-tight text-[#10233f] sm:text-4xl">
                            Website untuk Mengelola Gudang Perusahaan Anda
                        </h1>

                        <p class="mt-3 max-w-xl text-xs leading-6 text-gray-500 sm:text-sm">
                            Dapatkan akses ke VECTO untuk mencatat, melacak, dan memantau barang di gudang secara terpusat.
                        </p>
                    </div>

                    <a href="{{ route('register') }}" class="vecto-button inline-flex w-fit items-center gap-2 rounded-lg px-6 py-3 text-xs font-bold text-white shadow-md shadow-orange-200">
                        Mulai Sekarang <span>→</span>
                    </a>
                </div>

                {{-- HERO IMAGE --}}
                <div class="relative overflow-hidden rounded-xl bg-[#071e3d]">
                    <img
                        src="{{ $foto(4484154, 1600) }}"
                        alt="Petugas memeriksa stok di gudang"
                        class="h-[260px] w-full object-cover sm:h-[350px]"
                    >

                    <div class="absolute inset-0 bg-gradient-to-r from-[#071e3d]/90 via-[#071e3d]/45 to-transparent"></div>

                    <div class="absolute inset-0 flex flex-col items-start justify-center p-6 sm:p-10">
                        <span class="rounded-md bg-[#ff6b0b] px-3 py-1.5 text-[9px] font-bold tracking-widest text-white">
                            SMART WAREHOUSE SOLUTION
                        </span>

                        <h2 class="mt-5 max-w-lg text-2xl font-extrabold leading-tight text-white sm:text-4xl">
                            Manage Your Inventory.
                            <span class="text-[#ff8738]">Simplify Your Operations.</span>
                        </h2>

                        <p class="mt-4 max-w-md text-xs leading-6 text-gray-200">
                            Solusi digital untuk membantu perusahaan mengelola aktivitas gudang dengan lebih terstruktur.
                        </p>
                    </div>
                </div>

                {{-- QUICK SELECTION FORM --}}
                <form action="{{ route('register') }}" method="get"
                    class="relative z-10 -mt-5 mx-3 grid gap-5 rounded-xl border border-gray-100 bg-white p-5 shadow-lg sm:mx-8 sm:grid-cols-[1fr_1fr_auto] sm:items-end md:mx-12">

                    <label class="text-[11px] font-bold text-gray-600">
                        Kebutuhan
                        <select name="kebutuhan" class="mt-2 block w-full border-0 border-b border-gray-200 bg-white px-0 pb-3 text-xs text-[#17243a] focus:border-[#ff6b0b] focus:ring-0">
                            <option>Manajemen stok</option>
                            <option>Laporan transaksi</option>
                            <option>Analitik</option>
                        </select>
                    </label>

                    <label class="text-[11px] font-bold text-gray-600">
                        Paket
                        <select name="paket" class="mt-2 block w-full border-0 border-b border-gray-200 bg-white px-0 pb-3 text-xs text-[#17243a] focus:border-[#ff6b0b] focus:ring-0">
                            @foreach ($paket as [$nama])
                                <option>{{ $nama }}</option>
                            @endforeach
                        </select>
                    </label>

                    <button type="submit" class="vecto-button rounded-lg px-8 py-3 text-xs font-bold text-white">
                        Mulai Sekarang →
                    </button>

                </form>

            </section>


            {{-- PACKAGE SECTION --}}
            <section id="paket" class="scroll-mt-24 px-5 pb-16 md:px-8">

                <div class="mb-7 flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <span class="section-label">SUBSCRIPTION PLANS</span>
                        <h2 class="mt-2 text-2xl font-extrabold text-[#10233f]">
                            Paket Akses VECTO
                        </h2>
                        <p class="mt-2 text-xs text-gray-500">
                            Pilih paket sesuai kebutuhan perusahaan Anda.
                        </p>
                    </div>

                    <span class="rounded-md bg-[#fff0e7] px-3 py-2 text-[10px] font-bold text-[#e85b08]">
                        3 AVAILABLE PLANS
                    </span>
                </div>

                <div class="grid gap-5 md:grid-cols-3">

                    @foreach ($paket as [$nama, $harga, $fitur])
                        @php $utama = $loop->index === 1; @endphp

                        <article class="vecto-card flex flex-col overflow-hidden rounded-xl">

                            <div class="h-1.5 {{ $utama ? 'bg-[#ff6b0b]' : 'bg-[#071e3d]' }}"></div>

                            <div class="flex flex-1 flex-col p-6">

                                <div class="flex items-center justify-between">
                                    <h3 class="text-base font-extrabold text-[#10233f]">
                                        {{ $nama }}
                                    </h3>

                                    @if ($utama)
                                        <span class="rounded-md bg-[#fff0e7] px-2 py-1 text-[9px] font-bold text-[#ff6b0b]">
                                            POPULAR
                                        </span>
                                    @endif
                                </div>

                                <p class="mt-5 text-2xl font-extrabold text-[#10233f]">
                                    {{ $harga }}
                                </p>

                                <span class="mt-1 text-[10px] text-gray-400">/ bulan</span>

                                <div class="my-5 border-t border-gray-100"></div>

                                <p class="mb-4 text-[10px] font-bold tracking-wider text-gray-500">
                                    FITUR PAKET
                                </p>

                                <ul class="mb-7 space-y-3">
                                    @foreach ($fitur as $item)
                                        <li class="flex items-start gap-2 text-[11px] leading-5 text-gray-600">
                                            <span class="font-bold text-[#ff6b0b]">✓</span>
                                            {{ $item }}
                                        </li>
                                    @endforeach
                                </ul>

                                <a href="{{ route('register') }}"
                                    class="mt-auto rounded-lg py-3 text-center text-[11px] font-bold transition
                                    {{ $utama
                                        ? 'vecto-button text-white shadow-md shadow-orange-100'
                                        : 'border border-gray-200 bg-white text-[#10233f] hover:border-[#ff6b0b] hover:text-[#ff6b0b]' }}">
                                    Pilih Paket
                                </a>

                            </div>
                        </article>
                    @endforeach

                </div>
            </section>


            {{-- HOW IT WORKS --}}
            <section id="cara" class="scroll-mt-24 border-y border-gray-200 bg-white px-5 py-16 md:px-8">

                <div class="mb-8 text-center">
                    <span class="section-label">WORKFLOW</span>
                    <h2 class="mt-2 text-2xl font-extrabold text-[#10233f]">
                        Bagaimana Cara Kerjanya?
                    </h2>
                    <p class="mt-2 text-xs text-gray-500">
                        Tiga langkah mudah untuk mulai menggunakan VECTO.
                    </p>
                </div>

                <ol class="grid gap-5 md:grid-cols-3">

                    @foreach ($langkah as [$judul, $isi, $id])
                        <li class="vecto-card overflow-hidden rounded-xl">

                            <div class="relative">
                                <img
                                    src="{{ $foto($id, 600) }}"
                                    alt="{{ $judul }}"
                                    loading="lazy"
                                    class="h-44 w-full object-cover"
                                >

                                <span class="absolute left-4 top-4 rounded-md bg-[#ff6b0b] px-3 py-1.5 text-[10px] font-extrabold text-white">
                                    STEP 0{{ $loop->iteration }}
                                </span>
                            </div>

                            <div class="p-6">
                                <h3 class="text-sm font-extrabold text-[#10233f]">
                                    {{ $judul }}
                                </h3>

                                <p class="mt-2 text-xs leading-6 text-gray-500">
                                    {{ $isi }}
                                </p>
                            </div>

                        </li>
                    @endforeach

                </ol>
            </section>


            {{-- CTA --}}
            <section class="px-5 py-16 md:px-8">

                <div class="relative overflow-hidden rounded-xl bg-[#071e3d]">

                    <div class="grid md:grid-cols-2">

                        <div class="flex flex-col justify-center p-7 sm:p-10">

                            <span class="text-[10px] font-bold tracking-widest text-[#ff8738]">
                                GET STARTED WITH VECTO
                            </span>

                            <h2 class="mt-4 text-2xl font-extrabold leading-tight text-white sm:text-3xl">
                                Siap Mengelola Gudang dengan VECTO?
                            </h2>

                            <p class="mt-4 text-xs leading-7 text-gray-300">
                                Daftarkan perusahaan Anda dan mulai gunakan website manajemen gudang untuk mendukung aktivitas operasional.
                            </p>

                            <a href="{{ route('register') }}"
                                class="vecto-button mt-7 inline-flex w-fit items-center gap-3 rounded-lg px-6 py-3 text-xs font-bold text-white">
                                Daftar Sekarang <span>→</span>
                            </a>

                        </div>

                        <div class="relative min-h-[230px]">
                            <img
                                src="{{ $foto(4484078, 900) }}"
                                alt="Petugas gudang dengan tablet di dekat rak"
                                loading="lazy"
                                class="absolute inset-0 h-full w-full object-cover"
                            >
                            <div class="absolute inset-0 bg-gradient-to-r from-[#071e3d] via-[#071e3d]/20 to-transparent"></div>
                        </div>

                    </div>
                </div>

            </section>


            {{-- ADVANTAGES --}}
            <section id="keunggulan" class="scroll-mt-24 px-5 pb-16 md:px-8">

                <div class="mb-8 text-center">
                    <span class="section-label">WHY CHOOSE VECTO</span>
                    <h2 class="mt-2 text-2xl font-extrabold text-[#10233f]">
                        Kenapa VECTO?
                    </h2>
                    <p class="mt-2 text-xs text-gray-500">
                        Dirancang untuk membantu pengelolaan gudang menjadi lebih efisien.
                    </p>
                </div>

                <div class="grid gap-5 md:grid-cols-2">

                    <article class="vecto-card overflow-hidden rounded-xl md:row-span-3">

                        <img
                            src="{{ $foto(4484042, 1000) }}"
                            alt="Aktivitas operasional gudang"
                            loading="lazy"
                            class="h-64 w-full object-cover"
                        >

                        <div class="p-7">
                            <span class="text-[10px] font-bold tracking-widest text-[#ff6b0b]">
                                USER FRIENDLY
                            </span>

                            <h3 class="mt-2 text-lg font-extrabold text-[#10233f]">
                                Mudah Digunakan
                            </h3>

                            <p class="mt-2 text-xs leading-6 text-gray-500">
                                Antarmuka sederhana sehingga tim bisa langsung bekerja dan mengelola aktivitas gudang dengan lebih mudah.
                            </p>
                        </div>

                    </article>

                    @foreach ([
                        'Terhubung' => 'Data operasional tersaji dalam satu tempat.',
                        'Skalabel' => 'Paket menyesuaikan kebutuhan perusahaan.',
                        'Dukungan responsif' => 'Tim siap membantu saat ada kendala.'
                    ] as $judul => $isi)

                        <article class="vecto-card flex items-center gap-5 rounded-xl p-5">

                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#fff0e7] text-xl text-[#ff6b0b]">
                                ◈
                            </div>

                            <div>
                                <h3 class="text-sm font-extrabold text-[#10233f]">
                                    {{ $judul }}
                                </h3>

                                <p class="mt-2 text-[11px] leading-5 text-gray-500">
                                    {{ $isi }}
                                </p>
                            </div>

                        </article>

                    @endforeach

                </div>
            </section>


            {{-- FOOTER --}}
            <footer class="bg-[#071e3d] text-white">

                <div class="grid gap-10 px-6 py-12 md:grid-cols-3 md:px-8">

                    <div>
                        <h2 class="text-2xl font-extrabold">
                            VECTO<span class="text-[#ff6b0b]">.</span>
                        </h2>

                        <p class="mt-4 max-w-xs text-[11px] leading-7 text-slate-400">
                            Layanan akses website manajemen gudang untuk perusahaan.
                        </p>

                        <p class="mt-5 text-[10px] font-bold tracking-widest text-[#ff8738]">
                            POWERED BY NEXORA LABS
                        </p>
                    </div>

                    <div>
                        <h3 class="text-xs font-extrabold tracking-widest text-white">
                            QUICK LINKS
                        </h3>

                        <div class="mt-5 flex flex-col gap-4 text-[11px] text-slate-400">
                            <a href="#paket" class="hover:text-[#ff8738]">Paket</a>
                            <a href="#cara" class="hover:text-[#ff8738]">Cara Kerja</a>
                            <a href="#keunggulan" class="hover:text-[#ff8738]">Keunggulan</a>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-xs font-extrabold tracking-widest text-white">
                            ABOUT US
                        </h3>

                        <p class="mt-5 text-[11px] leading-7 text-slate-400">
                            Dikembangkan oleh NEXORA Labs, layanan software untuk UKM dan perusahaan Indonesia.
                        </p>

                        <a href="{{ route('register') }}"
                            class="mt-5 inline-block rounded-lg bg-[#ff6b0b] px-5 py-3 text-[10px] font-bold text-white hover:bg-[#e95700]">
                            Daftar Sekarang →
                        </a>
                    </div>

                </div>

                <div class="border-t border-white/10 px-5 py-5 text-center text-[10px] text-slate-400">
                    © {{ date('Y') }} NEXORA Labs. All Rights Reserved.
                </div>

            </footer>

        </div>
    </main>
</x-layouts::app>