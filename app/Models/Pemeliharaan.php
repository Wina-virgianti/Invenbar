<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemeliharaan extends Model
{
    protected $table = 'pemeliharaan';
    protected $fillable = [
        'barang_id',
        'jenis_pemeliharaan',
        'jenis_kerusakan',
        'jumlah_dipelihara',
        'tanggal_kirim',
        'deskripsi_kerusakan',
        'nama_vendor',
        'kontak_vendor',
        'estimasi_biaya',
        'pic_vendor',
        'tanggal_selesai',
        'alamat_vendor',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}
