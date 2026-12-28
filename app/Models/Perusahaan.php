<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Perusahaan extends Model
{
    protected $table = 'perusahaan';

    protected $primaryKey = 'id_perusahaan';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'tanggal_mulai_layanan' => 'date',
            'tanggal_akhir_layanan' => 'date',
            'harga_per_bulan' => 'decimal:2',
        ];
    }

    public function roles(): HasMany
    {
        return $this->hasMany(Role::class, 'perusahaan_id', 'id_perusahaan');
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(CompanyMemberRole::class, 'perusahaan_id', 'id_perusahaan');
    }

    public function bisaDibersihkan(): bool
    {
        return $this->status_operasional === 'ditangguhkan'
            && $this->status_layanan !== 'administrator';
    }
}
