@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Detail Peminjaman Barang</h1>
    <div class="card mb-3">
        <div class="card-body">
            <table class="table">
                <tr><th>Nama Barang</th><td>{{ $peminjaman->barang->nama_barang ?? '-' }}</td></tr>
                <tr><th>Jumlah</th><td>{{ $peminjaman->jumlah }}</td></tr>
                <tr><th>Kondisi Saat Dipinjam</th><td>{{ ucwords(str_replace('_', ' ', $peminjaman->kondisi_saat_dipinjam)) }}</td></tr>
                <tr><th>Kode Inventaris</th><td>{{ $peminjaman->kode_inventaris }}</td></tr>
                <tr><th>Nama Peminjam</th><td>{{ $peminjaman->nama_peminjam }}</td></tr>
                <tr><th>Kontak</th><td>{{ $peminjaman->kontak }}</td></tr>
                <tr><th>Tanggal Peminjaman</th><td>{{ $peminjaman->tanggal_peminjaman }}</td></tr>
                <tr><th>Tanggal Pengembalian</th><td>{{ $peminjaman->tanggal_pengembalian }}</td></tr>
                <tr><th>Tujuan Peminjaman</th><td>{{ $peminjaman->tujuan_peminjaman }}</td></tr>
                <tr><th>Catatan Khusus</th><td>
                    @if(!empty($peminjaman->catatan_khusus) && trim($peminjaman->catatan_khusus) !== '')
                        {{ $peminjaman->catatan_khusus }}
                    @elseif($peminjaman->barang && $peminjaman->barang->kondisi)
                        Kondisi saat dipinjam: {{ $peminjaman->barang->kondisi }}.
                    @else
                        -
                    @endif
                </td></tr>
                <tr><th>Tanda Tangan Peminjam</th><td>
                    @if($peminjaman->tanda_tangan_peminjam)
                        <img src="{{ asset('storage/' . $peminjaman->tanda_tangan_peminjam) }}" alt="TTD Peminjam" height="80">
                    @else
                        <span class="text-muted">Belum diupload</span>
                    @endif
                </td></tr>
                <tr><th>Tanda Tangan Petugas</th><td>
                    @if($peminjaman->tanda_tangan_petugas)
                        <img src="{{ asset('storage/' . $peminjaman->tanda_tangan_petugas) }}" alt="TTD Petugas" height="80">
                    @else
                        <span class="text-muted">Belum diupload</span>
                    @endif
                </td></tr>
            </table>
        </div>
    </div>
    <a href="{{ url()->previous() == route('dashboard') ? route('dashboard') : route('peminjaman.index') }}" class="btn btn-secondary">Kembali</a>
    
    @if($peminjaman->status_peminjaman !== 'dikembalikan')
    <hr>
    <h4>Proses Pengembalian</h4>
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    <div id="proses-pengembalian">
    <form action="{{ route('peminjaman.kembalikan', $peminjaman->id) }}" method="POST" class="mb-3">
        @csrf
        <div class="mb-2">
            <label for="kondisi_saat_dikembalikan">Kondisi Saat Dikembalikan</label>
            <select name="kondisi_saat_dikembalikan" id="kondisi_saat_dikembalikan" class="form-control" required>
                <option value="baik">Baik</option>
                <option value="rusak_ringan">Rusak Ringan</option>
                <option value="rusak_berat">Rusak Berat</option>
            </select>
        </div>
        <div class="mb-2">
            <label for="catatan_kembali">Catatan Pengembalian (opsional)</label>
            <textarea name="catatan_kembali" id="catatan_kembali" class="form-control" placeholder="Tambahkan catatan singkat tentang kerusakan atau kondisi lainnya"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Catat Pengembalian</button>
    </form>
    </div>
    @endif
</div>
@endsection
