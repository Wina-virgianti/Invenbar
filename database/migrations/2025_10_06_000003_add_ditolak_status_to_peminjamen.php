<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Hapus enum lama dan buat yang baru dengan nilai yang diperbarui
        DB::statement("ALTER TABLE peminjamen MODIFY COLUMN status_peminjaman ENUM('menunggu_persetujuan', 'disetujui', 'sedang_dipinjam', 'dikembalikan', 'hilang', 'ditolak') DEFAULT 'menunggu_persetujuan'");
    }

    public function down()
    {
        // Kembalikan ke enum yang lama
        DB::statement("ALTER TABLE peminjamen MODIFY COLUMN status_peminjaman ENUM('menunggu_persetujuan', 'disetujui', 'sedang_dipinjam', 'dikembalikan', 'hilang') DEFAULT 'menunggu_persetujuan'");
    }
};