<x-layouts::app title="Login">

    <style>
        .wave {
            width: 200%;
            animation: geser linear infinite;
        }

        .muncul {
            animation: muncul .7s cubic-bezier(.2, .8, .2, 1) backwards;
        }

        @keyframes geser {
            to {
                transform: translateX(-50%);
            }
        }

        @keyframes muncul {
            from {
                opacity: 0;
                transform: translateY(24px) scale(.97);
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .wave,
            .muncul {
                animation: none;
            }
        }
    </style>

    {{-- Latar navy dengan ombak oranye --}}
    <main class="fixed inset-0 z-50 flex overflow-y-auto overflow-x-hidden bg-[#0b1b3a] p-5">

        {{-- Cahaya oranye di pojok --}}
        <div class="pointer-events-none fixed -right-24 -top-24 h-96 w-96 rounded-full bg-orange-500/20 blur-3xl"
            aria-hidden="true"></div>

        {{-- Background wave --}}
        <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
            <svg class="wave absolute bottom-0 left-0 h-1/2" style="animation-duration: 24s" viewBox="0 0 2880 400"
                preserveAspectRatio="none">
                <path fill="#f97316" fill-opacity=".12" d="M0 160C240 60 480 60 720 160s480 100 720 0v240H0Z" />
                <path fill="#f97316" fill-opacity=".12" d="M0 160C240 60 480 60 720 160s480 100 720 0v240H0Z"
                    transform="translate(1440)" />
            </svg>
            <svg class="wave absolute bottom-0 left-0 h-1/2" style="animation-duration: 17s" viewBox="0 0 2880 400"
                preserveAspectRatio="none">
                <path fill="#f97316" fill-opacity=".28" d="M0 250C240 340 480 340 720 250s480-90 720 0v150H0Z" />
                <path fill="#f97316" fill-opacity=".28" d="M0 250C240 340 480 340 720 250s480-90 720 0v150H0Z"
                    transform="translate(1440)" />
            </svg>
            <svg class="wave absolute bottom-0 left-0 h-1/2" style="animation-duration: 12s" viewBox="0 0 2880 400"
                preserveAspectRatio="none">
                <path fill="#ea580c" d="M0 330C240 270 480 270 720 330s480 60 720 0v70H0Z" />
                <path fill="#ea580c" d="M0 330C240 270 480 270 720 330s480 60 720 0v70H0Z"
                    transform="translate(1440)" />
            </svg>
        </div>

        <div class="relative m-auto grid w-full max-w-5xl items-center gap-12 md:grid-cols-2">

            {{-- Brand --}}
            <section class="muncul text-center text-white md:text-left">
                <p class="text-3xl font-bold tracking-widest">VECTO<span class="text-orange-500">.</span></p>
                <h1
                    class="mt-3 text-lg font-medium text-orange-400 md:mt-8 md:text-4xl md:font-semibold md:leading-tight md:text-white">
                    Inventory Control &amp; <span class="md:text-orange-500">Tracking Operations</span>
                </h1>
                <p class="mt-4 hidden max-w-md text-slate-300 md:block">
                    Layanan website untuk perusahaan yang ingin mengelola stok, melacak barang, dan menjalankan
                    operasional gudang dalam satu tempat.
                </p>
            </section>

            {{-- Form --}}
            <section
                class="muncul mx-auto w-full max-w-sm rounded-3xl border border-white/10 bg-white p-8 shadow-2xl shadow-black/40"
                style="animation-delay: .15s">
                <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-500 text-white shadow-lg shadow-orange-500/30">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        aria-hidden="true">
                        <path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z" />
                        <path d="m4.5 7.8 7.5 4.3 7.5-4.3M12 12v9" />
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-[#0b1b3a]">Selamat datang</h2>
                <p class="mb-6 mt-1 text-sm text-slate-500">Masuk ke akun perusahaan kamu.</p>

                @if (session('status'))
                    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-2.5 text-sm text-red-600" role="alert">
                        {{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="username" class="mb-1.5 block text-sm font-medium text-slate-700">Username</label>
                        <input type="text" name="username" id="username" value="{{ old('username') }}"
                            autocomplete="username" required autofocus
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 focus:border-orange-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-orange-100">
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Password</label>
                        <div class="relative">
                            <input type="password" name="password" id="password" autocomplete="current-password"
                                required
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-4 pr-28 text-sm text-slate-800 focus:border-orange-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-orange-100">
                            <button type="button"
                                class="absolute inset-y-0 right-4 text-xs font-medium text-slate-500 hover:text-orange-600"
                                onclick="const p = document.getElementById('password'); const show = p.type === 'password'; p.type = show ? 'text' : 'password'; this.textContent = show ? 'Sembunyikan' : 'Lihat';">Lihat</button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <label class="flex cursor-pointer items-center gap-2 text-slate-600">
                            <input type="checkbox" name="remember" value="1"
                                class="h-4 w-4 rounded border-slate-300 text-orange-500 focus:ring-orange-400">
                            Ingat saya
                        </label>
                    </div>

                    <button type="submit"
                        class="w-full rounded-xl bg-orange-500 py-3 text-sm font-semibold text-white shadow-lg shadow-orange-500/30 transition hover:bg-orange-600 focus:outline-none focus:ring-4 focus:ring-orange-200">
                        Masuk
                    </button>

                    <button type="button" class="text-sm text-orange-600 hover:text-orange-700">Lupa password?</button>
                </form>

                <p class="mt-5 text-center text-sm text-slate-500">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-semibold text-orange-600 hover:text-orange-700">Daftar
                        perusahaan</a>
                </p>
            </section>
        </div>
    </main>

</x-layouts::app>