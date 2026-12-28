<?php

namespace App\Http\Controllers;

use App\Models\Perusahaan;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class Administrator_Serve_Controller extends Controller
{
    public function index_home()
    {
        return view('pages.dashboard.administrator_serve.home.index', [
            'totalPerusahaan' => Perusahaan::count(),
            'totalPengguna' => User::count(),
            'totalRole' => Role::count(),
            'layananBerjalan' => Perusahaan::where('status_operasional', 'berjalan')->count(),
            'layananDalamProses' => Perusahaan::where('status_operasional', 'dalam_proses')->count(),
            'layananDitangguhkan' => Perusahaan::where('status_operasional', 'ditangguhkan')->count(),
            'perusahaanTerbaru' => Perusahaan::withCount('roles')
                ->latest('created_at')
                ->take(5)
                ->get(),
        ]);
    }

    public function index_perusahaan()
    {
        return view('pages.dashboard.administrator_serve.perusahaan.index', [
            'perusahaan' => Perusahaan::withCount('roles')
                ->latest('created_at')
                ->paginate(10),
        ]);
    }

    public function update_status_operasional(Request $request, Perusahaan $perusahaan): RedirectResponse
    {
        $validated = $request->validate([
            'status_operasional' => ['required', Rule::in(['dalam_proses', 'berjalan', 'ditangguhkan'])],
        ]);

        $perusahaan->update([
            'status_operasional' => $validated['status_operasional'],
        ]);

        return back()->with('status', 'Status layanan '.$perusahaan->nama_perusahaan.' berhasil diperbarui.');
    }

    public function index_user()
    {
        return view('pages.dashboard.administrator_serve.users.index', [
            'totalPerusahaan' => Perusahaan::count(),
            'totalPengguna' => User::count(),
            'totalRole' => Role::count(),
            'layananBerjalan' => Perusahaan::where('status_operasional', 'berjalan')->count(),
            'layananDalamProses' => Perusahaan::where('status_operasional', 'dalam_proses')->count(),
            'layananDitangguhkan' => Perusahaan::where('status_operasional', 'ditangguhkan')->count(),
            'perusahaanTerbaru' => Perusahaan::withCount('roles')
                ->latest('created_at')
                ->take(5)
                ->get(),
            'pengguna' => User::with([
                'memberships.perusahaan:id_perusahaan,nama_perusahaan',
                'memberships.role:id_role,nama_role',
            ])
                ->latest('created_at')
                ->paginate(10),
        ]);
    }

    public function index_role()
    {
        return view('pages.dashboard.administrator_serve.role.index');
    }
}
