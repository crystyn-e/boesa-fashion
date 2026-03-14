<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catatan_aktivitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pengguna')->nullable()
                ->constrained('pengguna')
                ->nullOnDelete();
            $table->string('aktivitas', 100);
            $table->string('tabel', 50)->nullable();
            $table->integer('id_data')->nullable();
            $table->json('nilai_lama')->nullable();
            $table->json('nilai_baru')->nullable();
            $table->string('alamat_ip', 45)->nullable();
            $table->text('peramban')->nullable();
            $table->timestamps();

            $table->index('id_pengguna');
            $table->index('aktivitas');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catatan_aktivitas');
    }
};
