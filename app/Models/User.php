<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'id_users';

    protected $fillable = [
        'nama',
        'username',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(CompanyMemberRole::class, 'users_id', 'id_users');
    }

    public function isAdministratorLayanan(): bool
    {
        return $this->memberships()
            ->whereHas('perusahaan', fn ($query) => $query->where('status_layanan', 'administrator'))
            ->exists();
    }
}
