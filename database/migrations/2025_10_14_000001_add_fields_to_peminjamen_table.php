<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjamen', function (Blueprint $table) {
            // Tambahkan kolom devisi_unit jika belum ada
            if (!Schema::hasColumn('peminjamen', 'devisi_unit')) {
                $table->string('devisi_unit')->nullable();
            }
            // Tambahkan kolom merek jika belum ada
            if (!Schema::hasColumn('peminjamen', 'merek')) {
                $table->string('merek')->nullable();
            }
            // Tambahkan kolom yang belum ada
            if (!Schema::hasColumn('peminjamen', 'status_peminjaman')) {
                $table->string('status_peminjaman')->default('menunggu');
            }
            if (!Schema::hasColumn('peminjamen', 'kondisi_saat_dipinjam')) {
                $table->string('kondisi_saat_dipinjam')->nullable();
            }
            if (!Schema::hasColumn('peminjamen', 'catatan_khusus')) {
                $table->text('catatan_khusus')->nullable();
            }
            if (!Schema::hasColumn('peminjamen', 'approved_by')) {
                $table->string('approved_by')->nullable();
            }
            if (!Schema::hasColumn('peminjamen', 'approved_at')) {
                $table->timestamp('approved_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('peminjamen', function (Blueprint $table) {
            $table->dropColumn([
                'kontak',
                'status_peminjaman',
                'kondisi_saat_dipinjam',
                'catatan_khusus',
                'approved_by',
                'approved_at',
            ]);
        });
    }
};