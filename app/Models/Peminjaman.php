<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $fillable = [
        'barang_id',
        'jumlah',
        'merek',
        'kode_inventaris',
        'nama_peminjam',
        'kontak',
        'devisi_unit',
        'tanggal_peminjaman',
        'tanggal_pengembalian',
        'tujuan_peminjaman',
        'tanda_tangan_peminjam',
        'tanda_tangan_petugas',
        'kondisi_saat_dipinjam',
        'status_peminjaman',
        'catatan_khusus',
        'approved_by',
        'approved_at',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
