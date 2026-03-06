<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update existing records with random sumber_dana values
        $sumberDanaOptions = ['anggaran_pemerintah', 'swadaya', 'donatur'];
        
        $barangs = DB::table('barangs')->get();
        
        foreach ($barangs as $barang) {
            DB::table('barangs')
                ->where('id', $barang->id)
                ->update([
                    'sumber_dana' => $sumberDanaOptions[array_rand($sumberDanaOptions)]
                ]);
        }
    }

    public function down(): void
    {
        // Set all back to default
        DB::table('barangs')->update(['sumber_dana' => 'anggaran_pemerintah']);
    }
};