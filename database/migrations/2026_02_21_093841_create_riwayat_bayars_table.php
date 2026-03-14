<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_bayar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_transaksi')
                ->constrained('transaksi')
                ->cascadeOnDelete();
            $table->string('jenis_bayar', 20);
            $table->decimal('jumlah_bayar', 10, 2);
            $table->string('cara_bayar', 20);
            $table->string('nomor_kwitansi', 50)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamp('tanggal_bayar');
            $table->foreignId('diverifikasi_oleh')->nullable()
                ->constrained('pengguna')
                ->nullOnDelete();
            $table->timestamps();

            $table->index('id_transaksi');
            $table->index('tanggal_bayar');
            $table->index('jenis_bayar');
        });

        DB::statement("ALTER TABLE riwayat_bayar ADD CONSTRAINT ck_riwayat_jenis_bayar CHECK (jenis_bayar IN ('sewa', 'deposit', 'denda'))");
        DB::statement("ALTER TABLE riwayat_bayar ADD CONSTRAINT ck_riwayat_cara_bayar CHECK (cara_bayar IN ('tunai', 'transfer', 'kartu_debit', 'kartu_kredit'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_bayar');
    }
};
