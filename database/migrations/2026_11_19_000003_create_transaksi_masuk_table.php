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
        Schema::create('transaksi_masuk', function (Blueprint $table) {
            $table->id('id_masuk');
            $table->foreignId('id_buku')
                ->constrained('buku', 'id_buku')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('id_user')
                ->constrained('users', 'id_user')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->string('no_faktur', 60);
            $table->string('nama_supplier', 150);
            $table->unsignedInteger('jumlah_masuk');
            $table->dateTime('tanggal_masuk')->index();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_masuk');
    }
};
