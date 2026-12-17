<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaksi_keluar', function (Blueprint $table) {
            $table->id('id_keluar');
            $table->foreignId('id_buku')
                ->constrained('buku', 'id_buku')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('id_user')
                ->constrained('users', 'id_user')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->string('no_referensi', 60);
            $table->enum('jenis_keluar', ['penjualan', 'retur', 'rusak']);
            $table->unsignedInteger('jumlah_keluar');
            $table->dateTime('tanggal_keluar')->index();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_keluar');
    }
};
