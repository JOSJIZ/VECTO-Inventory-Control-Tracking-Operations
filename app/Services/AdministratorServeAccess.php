<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class AdministratorServeAccess
{
    public function allows(int|string $userId): bool
    {
        return DB::table('company_member_role as membership')
            ->join('role', function ($join): void {
                $join->on('role.id_role', '=', 'membership.role_id')
                    ->on('role.perusahaan_id', '=', 'membership.perusahaan_id');
            })
            ->join('perusahaan', 'perusahaan.id_perusahaan', '=', 'membership.perusahaan_id')
            ->where('membership.users_id', $userId)
            ->where('role.nama_role', 'administrator')
            ->where('perusahaan.status_layanan', 'administrator')
            ->exists();
    }
}