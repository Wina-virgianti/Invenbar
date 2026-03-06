<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Tambahkan kolom baru satu per satu
        try {
            if (!Schema::hasColumn('peminjamen', 'kondisi_saat_dipinjam')) {
                DB::statement("ALTER TABLE `peminjamen` ADD COLUMN `kondisi_saat_dipinjam` ENUM('baik', 'rusak_ringan', 'rusak_berat') NOT NULL AFTER `jumlah`");
            }
        } catch (\Exception $e) {
            // Jika error, lewati
        }

        try {
            if (!Schema::hasColumn('peminjamen', 'kontak')) {
                DB::statement("ALTER TABLE `peminjamen` ADD COLUMN `kontak` VARCHAR(20) NOT NULL AFTER `nama_peminjam`");
            }
        } catch (\Exception $e) {
            // Jika error, lewati
        }

        try {
            if (!Schema::hasColumn('peminjamen', 'catatan_khusus')) {
                DB::statement("ALTER TABLE `peminjamen` ADD COLUMN `catatan_khusus` TEXT NULL AFTER `tujuan_peminjaman`");
            }
        } catch (\Exception $e) {
            // Jika error, lewati
        }
    }

    public function down()
    {
        // Hapus kolom jika ada
        Schema::table('peminjamen', function (Blueprint $table) {
            $columns = ['kondisi_saat_dipinjam', 'kontak', 'catatan_khusus'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('peminjamen', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};