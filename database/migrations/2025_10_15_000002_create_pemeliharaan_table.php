<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemeliharaan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('barang_id');
            $table->enum('jenis_pemeliharaan', ['perbaikan', 'perawatan']);
            $table->string('jenis_kerusakan')->nullable();
            $table->integer('jumlah_dipelihara');
            $table->date('tanggal_kirim');
            $table->text('deskripsi_kerusakan')->nullable();
            $table->string('nama_vendor');
            $table->string('kontak_vendor');
            $table->string('estimasi_biaya');
            $table->string('pic_vendor');
            $table->date('tanggal_selesai');
            $table->text('alamat_vendor');
            $table->timestamps();

            $table->foreign('barang_id')->references('id')->on('barangs')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemeliharaan');
    }
};