<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang', 20)->unique();
            $table->string('nama_barang', 100);
            $table->foreignId('id_kategori')->nullable()
                ->constrained('kategori')
                ->nullOnDelete();
            $table->string('ukuran', 20)->nullable();
            $table->string('warna', 50)->nullable();
            $table->string('bahan', 100)->nullable();
            $table->text('deskripsi')->nullable();
            $table->decimal('harga_sewa', 10, 2);
            $table->decimal('harga_deposit', 10, 2);
            $table->string('status', 20)->default('tersedia');
            $table->string('kondisi', 20)->default('baik');
            $table->json('foto')->nullable();
            $table->text('catatan')->nullable();
            $table->foreignId('dibuat_oleh')->nullable()
                ->constrained('pengguna')
                ->nullOnDelete();
            $table->timestamps();

            $table->index('status');
            $table->index('id_kategori');
            $table->index('kode_barang');
        });

        DB::statement("ALTER TABLE barang ADD CONSTRAINT ck_barang_status CHECK (status IN ('tersedia', 'disewa', 'perawatan', 'hilang'))");
        DB::statement("ALTER TABLE barang ADD CONSTRAINT ck_barang_kondisi CHECK (kondisi IN ('sangat_baik', 'baik', 'cukup', 'buruk'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};
