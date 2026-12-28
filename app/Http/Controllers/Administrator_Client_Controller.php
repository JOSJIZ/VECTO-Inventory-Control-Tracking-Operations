<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class Administrator_Client_Controller extends Controller
{
    public function index_home(Request $request)
    {
        $perusahaan = $request->attributes->get('client_company');

        return view('pages.dashboard.administrator_client.home.index', [
            'perusahaan' => $perusahaan,
            'totalPengguna' => User::whereHas('memberships', fn ($query) => $query->where('perusahaan_id', $perusahaan->id_perusahaan))->count(),
            'totalRole' => Role::where('perusahaan_id', $perusahaan->id_perusahaan)->count(),
        ]);
    }

    public function index_perusahaan(Request $request)
    {
        return view('pages.dashboard.administrator_client.perusahaan.index', [
            'perusahaan' => $request->attributes->get('client_company'),
        ]);
    }

    public function index_user(Request $request)
    {
        $companyId = $request->attributes->get('client_company')->id_perusahaan;

        return view('pages.dashboard.administrator_client.users.index', [
            'pengguna' => User::query()
                ->whereHas('memberships', fn ($query) => $query->where('perusahaan_id', $companyId))
                ->with(['memberships' => fn ($query) => $query->where('perusahaan_id', $companyId)->with('role:id_role,nama_role')])
                ->orderBy('nama')
                ->paginate(10),
        ]);
    }

    public function index_role(Request $request)
    {
        $companyId = $request->attributes->get('client_company')->id_perusahaan;

        return view('pages.dashboard.administrator_client.role.index', [
            'roles' => Role::query()
                ->where('perusahaan_id', $companyId)
                ->withCount('memberships')
                ->orderBy('level_prioritas')
                ->paginate(10),
        ]);
    }

    public function in_index_inventory()
    {
        return view('pages.dashboard.administrator_client.inventory.in_index');
    }

    public function out_index_inventory()
    {
        return view('pages.dashboard.administrator_client.inventory.out_index');
    }

    public function index_accounting()
    {
        return view('pages.dashboard.administrator_client.accounting.index');
    }
}
