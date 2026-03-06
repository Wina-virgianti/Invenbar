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
        Schema::create('peminjamen', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('barang_id');
            $table->integer('jumlah');
            $table->string('merek');
            $table->string('kode_inventaris');
            $table->string('nama_peminjam');
            $table->string('devisi_unit');
            $table->date('tanggal_peminjaman');
            $table->date('tanggal_pengembalian');
            $table->text('tujuan_peminjaman');
            $table->string('tanda_tangan_peminjam')->nullable();
            $table->string('tanda_tangan_petugas')->nullable();
            $table->timestamps();

            $table->foreign('barang_id')->references('id')->on('barangs')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjamen');
    }
};
