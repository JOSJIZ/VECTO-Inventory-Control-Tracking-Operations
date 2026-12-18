<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('perusahaan', function (Blueprint $table): void {
            $table->enum('status_operasional', ['dalam_proses', 'berjalan', 'ditangguhkan'])
                ->default('dalam_proses')
                ->after('status_layanan');
        });
    }

    public function down(): void
    {
        Schema::table('perusahaan', function (Blueprint $table): void {
            $table->dropColumn('status_operasional');
        });
    }
};
