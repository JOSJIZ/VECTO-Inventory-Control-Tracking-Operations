<?php

namespace App\Http\Controllers;

use App\Models\Perusahaan;
use App\Models\User;
use App\Services\AdministratorClientAccess;
use App\Services\AdministratorServeAccess;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function index_login(AdministratorServeAccess $access, AdministratorClientAccess $clientAccess): View|RedirectResponse
    {
        $user = Auth::user();

        if ($user) {
            if ($access->allows($user->getAuthIdentifier())) {
                return to_route('administrator_serve.home');
            }

            if ($clientAccess->companyFor($user)) {
                return to_route('administrator_client.home');
            }
        }

        return view('pages.auth.login');
    }

    public function index_register(AdministratorServeAccess $access, AdministratorClientAccess $clientAccess): View|RedirectResponse
    {
        $user = Auth::user();

        if ($user) {
            if ($access->allows($user->getAuthIdentifier())) {
                return to_route('administrator_serve.home');
            }

            if ($clientAccess->companyFor($user)) {
                return to_route('administrator_client.home');
            }
        }

        return view('pages.auth.register');
    }

    public function store_register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:150', 'unique:perusahaan,nama_perusahaan'],
            'deskripsi_perusahaan' => ['nullable', 'string'],
            'alamat_perusahaan' => ['required', 'string'],
            'nomor_perusahaan' => ['required', 'string', 'max:20'],
            'nomor_cadangan' => ['nullable', 'string', 'max:20'],
            'status_layanan' => ['required', Rule::in(['normal', 'premium', 'super_premium'])],
            'tanggal_mulai_layanan' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'nama' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:100', 'unique:users,username'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $hargaPaket = [
            'normal' => 99000,
            'premium' => 249000,
            'super_premium' => 499000,
        ];

        DB::transaction(function () use ($validated, $hargaPaket): void {
            $perusahaan = Perusahaan::create([
                'nama_perusahaan' => $validated['nama_perusahaan'],
                'deskripsi_perusahaan' => $validated['deskripsi_perusahaan'] ?? null,
                'alamat_perusahaan' => $validated['alamat_perusahaan'],
                'nomor_perusahaan' => $validated['nomor_perusahaan'],
                'nomor_cadangan' => $validated['nomor_cadangan'] ?? null,
                'status_layanan' => $validated['status_layanan'],
                'status_operasional' => 'dalam_proses',
                'tanggal_mulai_layanan' => $validated['tanggal_mulai_layanan'],
                'tanggal_akhir_layanan' => null,
                'harga_per_bulan' => $hargaPaket[$validated['status_layanan']],
            ]);

            $role = $perusahaan->roles()->create([
                'nama_role' => 'administrator',
                'level_prioritas' => 1,
                'deskripsi' => 'Administrator utama untuk perusahaan ini.',
            ]);

            $user = User::create([
                'nama' => $validated['nama'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => $validated['password'],
            ]);

            $user->memberships()->create([
                'perusahaan_id' => $perusahaan->id_perusahaan,
                'role_id' => $role->id_role,
            ]);
        });

        return to_route('login')
            ->with('status', 'Pendaftaran berhasil. Silakan masuk menggunakan akun administrator perusahaan Anda.');
    }

    public function store_login(Request $request, AdministratorServeAccess $access, AdministratorClientAccess $clientAccess): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
            'remember' => ['sometimes', 'boolean'],
        ]);

        if (! Auth::attempt([
            'username' => $credentials['username'],
            'password' => $credentials['password'],
        ], $request->boolean('remember'))) {
            return back()
                ->withErrors(['username' => 'Username atau password salah.'])
                ->onlyInput('username');
        }

        $request->session()->regenerate();

        if ($access->allows(Auth::id())) {
            return redirect()->intended(route('administrator_serve.home'));
        }

        if ($clientAccess->companyFor(Auth::user())) {
            return redirect()->intended(route('administrator_client.home'));
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('login')->withErrors([
            'username' => 'Akun ini tidak memiliki akses ke dashboard yang tersedia.',
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home');
    }
}
