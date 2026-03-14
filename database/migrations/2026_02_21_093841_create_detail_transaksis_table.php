<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_transaksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_transaksi')
                ->constrained('transaksi')
                ->cascadeOnDelete();
            $table->foreignId('id_barang')
                ->constrained('barang')
                ->cascadeOnDelete();
            $table->integer('jumlah')->default(1);
            $table->decimal('harga', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->string('kondisi_kembali', 20)->default('baik');
            $table->text('catatan_rusak')->nullable();
            $table->timestamp('tanggal_dikembalikan')->nullable();

            $table->index('id_transaksi');
            $table->index('id_barang');
        });

        DB::statement("ALTER TABLE detail_transaksi ADD CONSTRAINT ck_detail_kondisi CHECK (kondisi_kembali IN ('baik', 'rusak', 'hilang'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_transaksi');
    }
};
