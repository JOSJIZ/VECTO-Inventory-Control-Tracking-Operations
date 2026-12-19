<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::transaction(function () {
            $now = now();

            DB::table('perusahaan')->updateOrInsert(
                ['nama_perusahaan' => 'Vector Website Service'],
                [
                    'deskripsi_perusahaan' => 'Perusahaan utama pemilik dan pengelola website.',
                    'alamat_perusahaan' => 'Jl. Contoh No. 1, Jakarta',
                    'nomor_perusahaan' => '02112345678',
                    'nomor_cadangan' => null,
                    'status_layanan' => 'administrator',
                    'status_operasional' => 'berjalan',
                    'tanggal_mulai_layanan' => $now->toDateString(),
                    'tanggal_akhir_layanan' => null,
                    'harga_per_bulan' => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            $perusahaanId = DB::table('perusahaan')
                ->where('nama_perusahaan', 'Vector Website Service')
                ->value('id_perusahaan');

            DB::table('role')->updateOrInsert(
                [
                    'perusahaan_id' => $perusahaanId,
                    'nama_role' => 'administrator',
                ],
                [
                    'level_prioritas' => 1,
                    'deskripsi' => 'Administrator utama dengan akses penuh terhadap website.',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            $roleId = DB::table('role')
                ->where('perusahaan_id', $perusahaanId)
                ->where('nama_role', 'administrator')
                ->value('id_role');

            DB::table('users')->updateOrInsert(
                ['username' => 'admin'],
                [
                    'nama' => 'Ridhwan',
                    'email' => 'admin@gmail.com',
                    'password' => Hash::make('admin123'),
                    'remember_token' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            $userId = DB::table('users')
                ->where('username', 'admin')
                ->value('id_users');

            DB::table('company_member_role')->updateOrInsert(
                [
                    'users_id' => $userId,
                    'perusahaan_id' => $perusahaanId,
                ],
                [
                    'role_id' => $roleId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            DB::table('perusahaan')->updateOrInsert(
                ['nama_perusahaan' => 'Contoh Perusahaan Client'],
                [
                    'deskripsi_perusahaan' => 'Akun contoh untuk menguji dashboard client.',
                    'alamat_perusahaan' => 'Jl. Client No. 10, Jakarta',
                    'nomor_perusahaan' => '081234567890',
                    'nomor_cadangan' => null,
                    'status_layanan' => 'premium',
                    'status_operasional' => 'berjalan',
                    'tanggal_mulai_layanan' => $now->toDateString(),
                    'tanggal_akhir_layanan' => null,
                    'harga_per_bulan' => 249000,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            $clientCompanyId = DB::table('perusahaan')
                ->where('nama_perusahaan', 'Contoh Perusahaan Client')
                ->value('id_perusahaan');

            DB::table('role')->updateOrInsert(
                [
                    'perusahaan_id' => $clientCompanyId,
                    'nama_role' => 'administrator',
                ],
                [
                    'level_prioritas' => 1,
                    'deskripsi' => 'Administrator utama perusahaan client.',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            $clientRoleId = DB::table('role')
                ->where('perusahaan_id', $clientCompanyId)
                ->where('nama_role', 'administrator')
                ->value('id_role');

            DB::table('users')->updateOrInsert(
                ['username' => 'client'],
                [
                    'nama' => 'Administrator Client',
                    'email' => 'client@vecto.test',
                    'password' => Hash::make('client123'),
                    'remember_token' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            $clientUserId = DB::table('users')
                ->where('username', 'client')
                ->value('id_users');

            DB::table('company_member_role')->updateOrInsert(
                [
                    'users_id' => $clientUserId,
                    'perusahaan_id' => $clientCompanyId,
                ],
                [
                    'role_id' => $clientRoleId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        });
    }
}
