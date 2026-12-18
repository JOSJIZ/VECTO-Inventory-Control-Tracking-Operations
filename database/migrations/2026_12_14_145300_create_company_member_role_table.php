<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_member_role', function (Blueprint $table) {
            $table->id();
            $table->foreignId('users_id')->constrained('users', 'id_users')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('perusahaan_id')->constrained('perusahaan', 'id_perusahaan')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('role_id')->constrained('role', 'id_role')->cascadeOnUpdate()->restrictOnDelete();
            $table->timestamps();

            $table->unique(['users_id', 'perusahaan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_member_role');
    }
};
