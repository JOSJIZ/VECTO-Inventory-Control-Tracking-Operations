<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perusahaan', function (Blueprint $table) {
            $table->id('id_perusahaan');
            $table->string('nama_perusahaan', 150)->unique();
            $table->text('deskripsi_perusahaan')->nullable();
            $table->text('alamat_perusahaan');
            $table->string('nomor_perusahaan', 20);
            $table->string('nomor_cadangan', 20)->nullable();
            $table->enum('status_layanan', ['normal', 'premium', 'super_premium', 'administrator'])->default('normal');
            $table->date('tanggal_mulai_layanan');
            $table->date('tanggal_akhir_layanan')->nullable();
            $table->decimal('harga_per_bulan', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perusahaan');
    }
};
