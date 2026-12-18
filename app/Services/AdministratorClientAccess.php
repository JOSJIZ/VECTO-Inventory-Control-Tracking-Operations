<?php

namespace App\Services;

use App\Models\Perusahaan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdministratorClientAccess
{
    public function companyFor(User $user): ?Perusahaan
    {
        $companyId = DB::table('company_member_role as membership')
            ->join('role', function ($join): void {
                $join->on('role.id_role', '=', 'membership.role_id')
                    ->on('role.perusahaan_id', '=', 'membership.perusahaan_id');
            })
            ->join('perusahaan', 'perusahaan.id_perusahaan', '=', 'membership.perusahaan_id')
            ->where('membership.users_id', $user->getAuthIdentifier())
            ->where('role.nama_role', 'administrator')
            ->whereIn('perusahaan.status_layanan', ['normal', 'premium', 'super_premium'])
            ->value('perusahaan.id_perusahaan');

        return $companyId ? Perusahaan::find($companyId) : null;
    }
}
