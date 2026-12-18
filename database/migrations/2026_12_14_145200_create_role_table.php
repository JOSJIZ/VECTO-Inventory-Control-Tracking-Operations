<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('role', function (Blueprint $table) {
            $table->id('id_role');
            $table->foreignId('perusahaan_id')->constrained('perusahaan', 'id_perusahaan')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('nama_role', 100);
            $table->unsignedInteger('level_prioritas')->default(1);
            $table->text('deskripsi')->nullable();
            $table->timestamps();

            $table->unique(['perusahaan_id', 'nama_role']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('role');
    }
};
