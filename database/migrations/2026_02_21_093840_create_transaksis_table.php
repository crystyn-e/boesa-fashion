<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_faktur', 30)->unique();
            $table->foreignId('id_pelanggan')
                ->constrained('pengguna')
                ->cascadeOnDelete();
            $table->foreignId('id_karyawan')
                ->constrained('pengguna')
                ->cascadeOnDelete();
            $table->decimal('total_harga', 10, 2);
            $table->decimal('jumlah_dibayar', 10, 2)->default(0);
            $table->string('cara_bayar', 20)->default('tunai');
            $table->string('status_bayar', 20)->default('belum_bayar');

            // Jaminan
            $table->string('jenis_jaminan', 20);
            $table->decimal('nilai_jaminan', 10, 2)->default(0);
            $table->string('nomor_ktp_jaminan', 50)->nullable();
            $table->timestamp('jaminan_diterima')->nullable();
            $table->timestamp('jaminan_dikembalikan')->nullable();

            // Waktu
            $table->date('tanggal_sewa');
            $table->date('tanggal_kembali');
            $table->date('tanggal_dikembalikan')->nullable();

            // Denda
            $table->integer('hari_telat')->default(0);
            $table->decimal('total_denda', 10, 2)->default(0);
            $table->boolean('denda_dibayar')->default(false);
            $table->timestamp('denda_dibayar_tanggal')->nullable();

            // Status transaksi
            $table->string('status', 20)->default('draf');

            $table->text('catatan')->nullable();
            $table->string('lokasi_kwitansi', 255)->nullable();
            $table->timestamps();

            $table->index('id_pelanggan');
            $table->index('id_karyawan');
            $table->index('status');
            $table->index('tanggal_sewa');
            $table->index('tanggal_kembali');
        });

        DB::statement("ALTER TABLE transaksi ADD CONSTRAINT ck_transaksi_cara_bayar CHECK (cara_bayar IN ('tunai', 'transfer', 'kartu_debit', 'kartu_kredit'))");
        DB::statement("ALTER TABLE transaksi ADD CONSTRAINT ck_transaksi_status_bayar CHECK (status_bayar IN ('belum_bayar', 'lunas', 'sebagian'))");
        DB::statement("ALTER TABLE transaksi ADD CONSTRAINT ck_transaksi_jenis_jaminan CHECK (jenis_jaminan IN ('ktp', 'deposit'))");
        DB::statement("ALTER TABLE transaksi ADD CONSTRAINT ck_transaksi_status CHECK (status IN ('draf', 'berjalan', 'selesai', 'telat', 'batal'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
