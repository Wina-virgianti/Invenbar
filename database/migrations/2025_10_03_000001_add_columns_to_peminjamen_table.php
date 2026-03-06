<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('peminjamen', function (Blueprint $table) {
            $table->enum('kondisi_saat_dipinjam', ['baik', 'rusak_ringan', 'rusak_berat'])->after('jumlah');
            $table->enum('status_peminjaman', ['menunggu_persetujuan', 'disetujui', 'sedang_dipinjam', 'dikembalikan', 'hilang'])->default('menunggu_persetujuan')->after('tujuan_peminjaman');
            $table->text('catatan_khusus')->nullable()->after('status_peminjaman');
            $table->string('approved_by')->nullable()->after('catatan_khusus');
            $table->timestamp('approved_at')->nullable()->after('approved_by');
        });
    }

    public function down()
    {
        Schema::table('peminjamen', function (Blueprint $table) {
            $table->dropColumn([
                'kondisi_saat_dipinjam',
                'status_peminjaman',
                'catatan_khusus',
                'approved_by',
                'approved_at'
            ]);
        });
    }
};