<x-layouts::app title="Login">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Barlow+Condensed:wght@600;700&display=swap" rel="stylesheet">

    <main
        class="relative min-h-screen md:h-screen md:min-h-0 flex items-center justify-center overflow-x-hidden md:overflow-hidden bg-stone-100 bg-cover bg-center px-5 py-6 md:p-8"
        style="background-image: linear-gradient(90deg, rgba(255,255,255,.83), rgba(255,255,255,.68), rgba(255,255,255,.82)), url('https://i.pinimg.com/736x/66/53/72/6653722f4e07565e9a954d3b4b696455.jpg');"
    >

        {{-- Background overlay --}}
        <div class="absolute inset-0 bg-gradient-to-br from-orange-50/30 via-transparent to-stone-200/30 pointer-events-none"></div>


        {{-- Main container --}}
        <div class="relative z-10 w-full max-w-5xl grid md:grid-cols-2 gap-8 md:gap-14 items-center">

            {{-- LEFT: BRANDING --}}
            <section class="hidden md:flex flex-col justify-center text-stone-800">

                {{-- Brand --}}
                <div class="mb-10">

                    <h1
                        class="text-5xl font-bold tracking-[.15em] text-stone-900"
                        style="font-family: 'Barlow Condensed', sans-serif;"
                    >
                        VECTO<span class="text-orange-500">.</span>
                    </h1>

                    <p class="text-stone-500 text-xs tracking-[.2em] uppercase mt-1">
                        Warehouse Management System
                    </p>

                </div>


                {{-- Introduction --}}
                <div class="max-w-md">

                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-8 h-[2px] bg-orange-500"></div>

                        <p class="text-orange-600 text-xs font-semibold tracking-[.18em] uppercase">
                            Manage Your Warehouse
                        </p>
                    </div>

                    <h2 class="text-4xl lg:text-5xl font-semibold leading-tight tracking-tight text-stone-900">
                        Kelola gudang,<br>
                        lebih mudah.
                    </h2>

                    <p class="text-stone-600 text-sm leading-7 mt-5 max-w-sm">
                        Pantau inventaris, kelola stok, dan kontrol
                        aktivitas gudang melalui satu sistem yang
                        sederhana dan terintegrasi.
                    </p>


                    {{-- Features --}}
                    <div class="flex items-center gap-6 mt-7">

                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-lg bg-white border border-orange-100 flex items-center justify-center shadow-sm">
                                <svg class="w-4 h-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                                </svg>
                            </div>

                            <span class="text-xs font-medium text-stone-700">
                                Inventory
                            </span>
                        </div>


                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-lg bg-white border border-orange-100 flex items-center justify-center shadow-sm">
                                <svg class="w-4 h-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5 2a8 8 0 11-16 0 8 8 0 0116 0z"/>
                                </svg>
                            </div>

                            <span class="text-xs font-medium text-stone-700">
                                Tracking
                            </span>
                        </div>

                    </div>

                </div>


                {{-- Bottom text --}}
                <div class="mt-14 flex items-center gap-2 text-stone-500 text-xs">
                    <span class="w-2 h-2 rounded-full bg-green-500"></span>
                    Warehouse management made simple.
                </div>

            </section>


            {{-- RIGHT: LOGIN --}}
            <section class="w-full max-w-[410px] mx-auto">

                {{-- Mobile branding --}}
                <div class="md:hidden text-center mb-5">

                    <h1
                        class="text-4xl font-bold tracking-[.15em] text-stone-900"
                        style="font-family: 'Barlow Condensed', sans-serif;"
                    >
                        VECTO<span class="text-orange-500">.</span>
                    </h1>

                    <p class="text-stone-500 text-[10px] tracking-[.2em] uppercase mt-1">
                        Warehouse Management System
                    </p>

                </div>


                {{-- Login card --}}
                <div class="bg-white/95 backdrop-blur-sm border border-stone-200 rounded-2xl p-6 sm:p-7 shadow-xl shadow-stone-900/10">

                    {{-- Orange accent --}}
                    <div class="w-12 h-1 bg-orange-500 rounded-full mb-5"></div>


                    {{-- Header --}}
                    <div class="mb-5">

                        <div class="w-10 h-10 rounded-xl bg-orange-50 border border-orange-100 flex items-center justify-center mb-4">

                            <svg class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a3 3 0 11-6 0 3 3 0 016 0zM5 21v-2a7 7 0 0114 0v2"/>
                            </svg>

                        </div>

                        <p class="text-orange-600 text-[11px] font-semibold tracking-widest mb-1.5">
                            WELCOME BACK
                        </p>

                        <h2 class="text-2xl font-semibold text-stone-900">
                            Masuk ke akun
                        </h2>

                        <p class="text-stone-500 text-sm mt-1.5">
                            Silakan masuk untuk melanjutkan.
                        </p>

                    </div>


                    {{-- Error --}}
                    @if ($errors->any())

                        <div
                            class="flex items-start gap-3 bg-red-50 border border-red-200 text-red-600 rounded-lg px-4 py-3 mb-4 text-sm"
                            role="alert"
                        >

                            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>

                            <span>{{ $errors->first() }}</span>

                        </div>

                    @endif


                    {{-- Login form --}}
                    <form method="POST" action="{{ route('login') }}" class="space-y-4">

                        @csrf


                        {{-- Username --}}
                        <div>

                            <label
                                for="username"
                                class="block text-sm font-medium text-stone-700 mb-1.5"
                            >
                                Username
                            </label>

                            <input
                                type="text"
                                name="username"
                                id="username"
                                value="{{ old('username') }}"
                                autocomplete="username"
                                required
                                autofocus
                                placeholder="Masukkan username"
                                class="w-full rounded-lg bg-stone-50 border border-stone-200 px-4 py-2.5 text-sm text-stone-800 placeholder-stone-400 focus:outline-none focus:border-orange-400 focus:ring-2 focus:ring-orange-100 transition"
                            >

                        </div>


                        {{-- Password --}}
                        <div>

                            <label
                                for="password"
                                class="block text-sm font-medium text-stone-700 mb-1.5"
                            >
                                Password
                            </label>

                            <div class="relative">

                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    autocomplete="current-password"
                                    required
                                    placeholder="Masukkan password"
                                    class="w-full rounded-lg bg-stone-50 border border-stone-200 px-4 py-2.5 pr-12 text-sm text-stone-800 placeholder-stone-400 focus:outline-none focus:border-orange-400 focus:ring-2 focus:ring-orange-100 transition"
                                >

                                {{-- Toggle password --}}
                                <button
                                    type="button"
                                    id="togglePassword"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-stone-400 hover:text-orange-500 transition"
                                    aria-label="Tampilkan password"
                                >

                                    <svg
                                        id="eyeOpen"
                                        class="w-5 h-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                    >
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>

                                    <svg
                                        id="eyeClosed"
                                        class="w-5 h-5 hidden"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                    >
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 10.6a2 2 0 002.8 2.8M9.9 5.2A10.7 10.7 0 0112 5c6.5 0 10 7 10 7a15 15 0 01-4 4.8M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7c1.1 0 2.1-.2 3-.5"/>
                                    </svg>

                                </button>

                            </div>

                        </div>


                        {{-- Remember --}}
                        <div class="flex items-center justify-between pt-1">

                            <label class="flex items-center gap-2.5 cursor-pointer select-none">

                                <input
                                    type="checkbox"
                                    name="remember"
                                    value="1"
                                    class="w-4 h-4 rounded border-stone-300 bg-white text-orange-500 focus:ring-orange-400 focus:ring-offset-0"
                                >

                                <span class="text-xs text-stone-500">
                                    Ingat saya
                                </span>

                            </label>


                            @if (Route::has('password.request'))

                                <a
                                    href="{{ route('password.request') }}"
                                    class="text-xs text-orange-600 hover:text-orange-700 transition"
                                >
                                    Lupa password?
                                </a>

                            @endif

                        </div>


                        {{-- Submit --}}
                        <button
                            type="submit"
                            class="w-full flex items-center justify-center gap-2 rounded-lg bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm py-3 transition duration-200 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2"
                        >

                            Masuk

                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/>
                            </svg>

                        </button>

                    </form>


                    {{-- Card footer --}}
                    <div class="border-t border-stone-100 mt-5 pt-4 flex items-center justify-between">

                        <span class="text-[10px] text-stone-400 tracking-wider">
                            SECURE ACCESS
                        </span>

                        <div class="flex items-center gap-1.5">

                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>

                            <span class="text-[10px] text-stone-500">
                                Protected Login
                            </span>

                        </div>

                    </div>

                </div>


                {{-- Copyright --}}
                <p class="text-center text-stone-500 text-[10px] mt-4 tracking-wide">
                    &copy; {{ date('Y') }} VECTO · Warehouse System
                </p>

            </section>

        </div>

    </main>


    {{-- Password toggle --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const password = document.getElementById('password');
            const toggle = document.getElementById('togglePassword');
            const eyeOpen = document.getElementById('eyeOpen');
            const eyeClosed = document.getElementById('eyeClosed');

            if (!password || !toggle) return;

            toggle.addEventListener('click', function () {

                const visible = password.type === 'password';

                password.type = visible ? 'text' : 'password';

                eyeOpen.classList.toggle('hidden', visible);
                eyeClosed.classList.toggle('hidden', !visible);

                toggle.setAttribute(
                    'aria-label',
                    visible ? 'Sembunyikan password' : 'Tampilkan password'
                );

            });

        });
    </script>

</x-layouts::app>
