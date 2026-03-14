<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pengguna', 50)->unique();
            $table->string('kata_sandi', 255);
            $table->string('email', 100)->nullable()->unique();
            $table->string('nomor_telepon', 20)->nullable();
            $table->string('nama_lengkap', 100);
            $table->string('peran', 20)->default('pelanggan');
            $table->string('nomor_ktp', 50)->nullable();
            $table->text('alamat')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamp('terakhir_masuk')->nullable();
            $table->timestamps();

            $table->index('peran');
            $table->index('nomor_telepon');
        });

        DB::statement("ALTER TABLE pengguna ADD CONSTRAINT ck_pengguna_peran CHECK (peran IN ('pemilik', 'karyawan', 'pelanggan'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('pengguna');
    }
};
