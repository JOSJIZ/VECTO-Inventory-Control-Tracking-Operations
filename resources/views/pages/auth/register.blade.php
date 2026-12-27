<x-layouts::app title="Daftar Akun">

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

        .step-panel {
            display: none;
        }

        .step-panel.active {
            display: block;
            animation: muncul .35s ease-out;
        }

        .package-option input:checked+span {
            border-color: #f97316;
            background: #fff7ed;
            box-shadow: 0 0 0 4px #ffedd5;
        }

        @media (prefers-reduced-motion: reduce) {

            .wave,
            .muncul,
            .step-panel.active {
                animation: none;
            }
        }
    </style>

    {{-- Latar navy dengan ombak oranye --}}
    <main class="fixed inset-0 z-50 overflow-y-auto bg-[#0b1b3a] p-5">
        <div class="pointer-events-none fixed -right-24 -top-24 h-96 w-96 rounded-full bg-orange-500/20 blur-3xl"
            aria-hidden="true"></div>

        <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
            <svg class="wave absolute bottom-0 left-0 h-1/2" style="animation-duration:24s" viewBox="0 0 2880 400"
                preserveAspectRatio="none">
                <path fill="#f97316" fill-opacity=".12" d="M0 160C240 60 480 60 720 160s480 100 720 0v240H0Z" />
                <path fill="#f97316" fill-opacity=".12" d="M0 160C240 60 480 60 720 160s480 100 720 0v240H0Z"
                    transform="translate(1440)" />
            </svg>
            <svg class="wave absolute bottom-0 left-0 h-1/2" style="animation-duration:17s" viewBox="0 0 2880 400"
                preserveAspectRatio="none">
                <path fill="#f97316" fill-opacity=".28" d="M0 250C240 340 480 340 720 250s480-90 720 0v150H0Z" />
                <path fill="#f97316" fill-opacity=".28" d="M0 250C240 340 480 340 720 250s480-90 720 0v150H0Z"
                    transform="translate(1440)" />
            </svg>
            <svg class="wave absolute bottom-0 left-0 h-1/2" style="animation-duration:12s" viewBox="0 0 2880 400"
                preserveAspectRatio="none">
                <path fill="#ea580c" d="M0 330C240 270 480 270 720 330s480 60 720 0v70H0Z" />
                <path fill="#ea580c" d="M0 330C240 270 480 270 720 330s480 60 720 0v70H0Z"
                    transform="translate(1440)" />
            </svg>
        </div>

        <div class="relative mx-auto flex min-h-full w-full max-w-5xl items-center py-8">
            <section class="muncul grid w-full items-center gap-8 md:grid-cols-[300px_minmax(0,1fr)]">

                {{-- Panel kiri: brand + daftar langkah --}}
                <aside class="hidden md:block">
                    <p class="text-3xl font-bold tracking-widest text-white">VECTO<span
                            class="text-orange-500">.</span></p>
                    <h1 class="mt-6 text-3xl font-semibold leading-tight text-white">Mulai kelola <span
                            class="text-orange-500">operasional</span> perusahaan.</h1>
                    <p class="mt-4 text-sm leading-6 text-slate-300">Daftarkan perusahaan, pilih layanan, lalu buat akun
                        administrator utama dalam tiga langkah.</p>

                    <ol class="mt-8 space-y-3">
                        <li class="step-label flex items-center gap-3 text-sm font-semibold text-orange-400"
                            data-step-label="1">
                            <span
                                class="flex h-8 w-8 items-center justify-center rounded-full bg-orange-500 text-white">1</span>
                            Perusahaan
                        </li>
                        <li class="step-label flex items-center gap-3 text-sm font-medium text-slate-500"
                            data-step-label="2">
                            <span
                                class="flex h-8 w-8 items-center justify-center rounded-full border border-white/20 bg-white/5 text-slate-400">2</span>
                            Pilih layanan
                        </li>
                        <li class="step-label flex items-center gap-3 text-sm font-medium text-slate-500"
                            data-step-label="3">
                            <span
                                class="flex h-8 w-8 items-center justify-center rounded-full border border-white/20 bg-white/5 text-slate-400">3</span>
                            Akun pengguna
                        </li>
                    </ol>
                </aside>

                {{-- Kartu form --}}
                <div class="muncul mx-auto w-full max-w-2xl rounded-3xl border border-white/10 bg-white p-6 shadow-2xl shadow-black/40 sm:p-8"
                    style="animation-delay:.15s">
                    <div class="mb-6 flex items-center justify-between md:hidden">
                        <p class="text-xl font-bold tracking-widest text-[#0b1b3a]">VECTO<span
                                class="text-orange-500">.</span></p>
                        <span id="mobileStep"
                            class="rounded-full bg-orange-50 px-3 py-1 text-xs font-semibold text-orange-600">Langkah 1
                            dari 3</span>
                    </div>

                    <form id="registerForm" method="POST" action="{{ route('register.store') }}" class="relative"
                        novalidate>
                        @csrf

                        @if ($errors->any())
                            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                                <p class="font-semibold">Periksa kembali data registrasi:</p>
                                <ul class="mt-1 list-inside list-disc">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- ===== LANGKAH 1: Informasi perusahaan ===== --}}
                        <section class="step-panel active" data-step="1">
                            <h2 class="text-2xl font-bold text-[#0b1b3a]">Informasi perusahaan</h2>
                            <p class="mb-6 mt-1 text-sm text-slate-500">Masukkan data dasar perusahaan kamu.</p>

                            <div class="space-y-4">
                                <div>
                                    <label for="nama_perusahaan"
                                        class="mb-1.5 block text-sm font-medium text-slate-700">Nama perusahaan</label>
                                    <input id="nama_perusahaan" name="nama_perusahaan" type="text" required
                                        value="{{ old('nama_perusahaan') }}"
                                        placeholder="Contoh: Vector Website Service"
                                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-100">
                                </div>
                                <div>
                                    <label for="deskripsi_perusahaan"
                                        class="mb-1.5 block text-sm font-medium text-slate-700">Deskripsi</label>
                                    <textarea id="deskripsi_perusahaan" name="deskripsi_perusahaan" rows="3"
                                        placeholder="Cerita singkat tentang perusahaan"
                                        class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-100">{{ old('deskripsi_perusahaan') }}</textarea>
                                </div>
                                <div>
                                    <label for="alamat_perusahaan"
                                        class="mb-1.5 block text-sm font-medium text-slate-700">Alamat
                                        perusahaan</label>
                                    <textarea id="alamat_perusahaan" name="alamat_perusahaan" rows="2" required
                                        placeholder="Alamat lengkap perusahaan"
                                        class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-100">{{ old('alamat_perusahaan') }}</textarea>
                                </div>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="nomor_perusahaan"
                                            class="mb-1.5 block text-sm font-medium text-slate-700">Nomor
                                            perusahaan</label>
                                        <input id="nomor_perusahaan" name="nomor_perusahaan" type="tel"
                                            maxlength="20" required placeholder="Nomor telepon utama"
                                            value="{{ old('nomor_perusahaan') }}"
                                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-100">
                                    </div>
                                    <div>
                                        <label for="nomor_cadangan"
                                            class="mb-1.5 block text-sm font-medium text-slate-700">Nomor cadangan <span
                                                class="font-normal text-slate-400">(opsional)</span></label>
                                        <input id="nomor_cadangan" name="nomor_cadangan" type="tel"
                                            maxlength="20" placeholder="Nomor telepon alternatif"
                                            value="{{ old('nomor_cadangan') }}"
                                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-100">
                                    </div>
                                </div>
                            </div>
                        </section>

                        {{-- ===== LANGKAH 2: Pilih paket ===== --}}
                        <section class="step-panel" data-step="2">
                            <h2 class="text-2xl font-bold text-[#0b1b3a]">Pilih paket layanan</h2>
                            <p class="mb-6 mt-1 text-sm text-slate-500">Pilih paket yang sesuai kebutuhan.</p>

                            <div class="grid gap-3 sm:grid-cols-3">
                                @foreach ([['normal', 'Normal', 'Rp 99.000', 'Fitur operasional dasar'], ['premium', 'Premium', 'Rp 249.000', 'Laporan & fitur lengkap'], ['super_premium', 'Super Premium', 'Rp 499.000', 'Akses prioritas penuh']] as $paket)
                                    <label class="package-option cursor-pointer">
                                        <input class="sr-only" type="radio" name="status_layanan"
                                            value="{{ $paket[0] }}" @checked(old('status_layanan', 'premium') === $paket[0]) required>
                                        <span
                                            class="block h-full rounded-2xl border border-slate-200 p-4 transition hover:border-orange-300">
                                            <span
                                                class="block text-sm font-semibold text-[#0b1b3a]">{{ $paket[1] }}</span>
                                            <span
                                                class="mt-2 block text-lg font-bold text-orange-600">{{ $paket[2] }}</span>
                                            <span
                                                class="mt-1 block text-xs leading-5 text-slate-500">{{ $paket[3] }}</span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>

                            <div class="mt-4 max-w-sm">
                                <div>
                                    <label for="tanggal_mulai_layanan"
                                        class="mb-1.5 block text-sm font-medium text-slate-700">Tanggal mulai</label>
                                    <input id="tanggal_mulai_layanan" name="tanggal_mulai_layanan" type="date"
                                        value="{{ old('tanggal_mulai_layanan', date('Y-m-d')) }}"
                                        min="{{ date('Y-m-d') }}" required
                                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-100">
                                </div>
                            </div>
                        </section>

                        {{-- ===== LANGKAH 3: Akun administrator ===== --}}
                        <section class="step-panel" data-step="3">
                            <h2 class="text-2xl font-bold text-[#0b1b3a]">Buat akun administrator</h2>
                            <p class="mb-6 mt-1 text-sm text-slate-500">Akun ini menjadi pengelola utama perusahaan.
                            </p>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div class="sm:col-span-2">
                                    <label for="nama" class="mb-1.5 block text-sm font-medium text-slate-700">Nama
                                        lengkap</label>
                                    <input id="nama" name="nama" type="text" required autocomplete="name"
                                        value="{{ old('nama') }}"
                                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-100">
                                </div>
                                <div>
                                    <label for="username"
                                        class="mb-1.5 block text-sm font-medium text-slate-700">Username</label>
                                    <input id="username" name="username" type="text" required
                                        autocomplete="username" value="{{ old('username') }}"
                                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-100">
                                </div>
                                <div>
                                    <label for="email"
                                        class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
                                    <input id="email" name="email" type="email" required
                                        autocomplete="email" value="{{ old('email') }}"
                                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-100">
                                </div>
                                <div>
                                    <label for="password"
                                        class="mb-1.5 block text-sm font-medium text-slate-700">Password</label>
                                    <input id="password" name="password" type="password" minlength="8" required
                                        autocomplete="new-password"
                                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-100">
                                </div>
                                <div>
                                    <label for="password_confirmation"
                                        class="mb-1.5 block text-sm font-medium text-slate-700">Konfirmasi
                                        password</label>
                                    <input id="password_confirmation" name="password_confirmation" type="password"
                                        minlength="8" required autocomplete="new-password"
                                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-orange-500 focus:bg-white focus:ring-4 focus:ring-orange-100">
                                </div>
                            </div>
                        </section>

                        {{-- Tombol navigasi langkah --}}
                        <div class="mt-7 flex items-center justify-between gap-3">
                            <button id="prevButton" type="button"
                                class="hidden rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:border-orange-300 hover:text-orange-600">Kembali</button>
                            <button id="nextButton" type="button"
                                class="ml-auto rounded-xl bg-orange-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-orange-500/30 transition hover:bg-orange-600 focus:outline-none focus:ring-4 focus:ring-orange-200">Lanjutkan</button>
                            <button id="submitButton" type="submit"
                                class="ml-auto hidden rounded-xl bg-orange-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-orange-500/30 transition hover:bg-orange-600 focus:outline-none focus:ring-4 focus:ring-orange-200">Buat
                                akun</button>
                        </div>

                        <p class="mt-5 text-center text-sm text-slate-500">Sudah punya akun? <a
                                href="{{ route('login') }}"
                                class="font-semibold text-orange-600 hover:text-orange-700">Masuk</a></p>
                    </form>
                </div>
            </section>
        </div>
    </main>

    @php
        $registerErrorStep = $errors->hasAny([
            'nama_perusahaan',
            'deskripsi_perusahaan',
            'alamat_perusahaan',
            'nomor_perusahaan',
            'nomor_cadangan',
        ])
            ? 1
            : ($errors->hasAny(['status_layanan', 'tanggal_mulai_layanan'])
                ? 2
                : ($errors->hasAny(['nama', 'username', 'email', 'password', 'password_confirmation'])
                    ? 3
                    : 1));
    @endphp

    <script>
        window.addEventListener('load', function() {
            const $ = window.jQuery;
            const $panels = $('.step-panel');
            const $labels = $('.step-label');
            const $prevButton = $('#prevButton');
            const $nextButton = $('#nextButton');
            const $submitButton = $('#submitButton');
            const currentStep = @json($registerErrorStep);
            let activeStep = currentStep;

            function showStep(step) {
                activeStep = step;
                $panels.each(function() {
                    $(this).toggleClass('active', Number($(this).data('step')) === step);
                });

                $labels.each(function() {
                    const $label = $(this);
                    const labelStep = Number($label.data('step-label'));
                    const active = labelStep === step;
                    const complete = labelStep < step;

                    // Warna teks label disesuaikan dengan latar navy
                    $label.attr('class',
                        `step-label flex items-center gap-3 text-sm ${active ? 'font-semibold text-orange-400' : complete ? 'font-semibold text-white' : 'font-medium text-slate-500'}`
                    );
                    $label.find('span').attr('class', active || complete ?
                        'flex h-8 w-8 items-center justify-center rounded-full bg-orange-500 text-white' :
                        'flex h-8 w-8 items-center justify-center rounded-full border border-white/20 bg-white/5 text-slate-400'
                    );
                });

                $prevButton.toggleClass('hidden', step === 1);
                $nextButton.toggleClass('hidden', step === 3);
                $submitButton.toggleClass('hidden', step !== 3);
                $('#mobileStep').text(`Langkah ${step} dari 3`);
            }

            $nextButton.on('click', function() {
                const $panel = $panels.filter(function() {
                    return Number($(this).data('step')) === activeStep;
                });
                let valid = true;

                $panel.find('input[required], textarea[required], select[required]').each(function() {
                    if (!this.reportValidity()) {
                        valid = false;
                        return false;
                    }
                });

                if (valid) showStep(activeStep + 1);
            });

            $prevButton.on('click', function() {
                showStep(activeStep - 1);
            });

            $('#password_confirmation').on('input', function() {
                const password = $('#password').val();
                this.setCustomValidity(this.value && this.value !== password ? 'Password tidak sama' : '');
            });

            $('#registerForm').on('submit', function(event) {
                const password = $('#password').val();
                const confirmation = $('#password_confirmation').get(0);
                if (password !== confirmation.value) {
                    event.preventDefault();
                    showStep(3);
                    confirmation.setCustomValidity('Password tidak sama');
                    confirmation.reportValidity();
                    return;
                }

                confirmation.setCustomValidity('');
            });

            showStep(activeStep);
        });
    </script>

</x-layouts::app>