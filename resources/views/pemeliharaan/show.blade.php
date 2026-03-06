@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Detail Pemeliharaan</h1>
    <table class="table table-bordered">
        <tr><th>Nama Barang</th><td>{{ $item->barang->nama_barang ?? '-' }}</td></tr>
        <tr><th>Jenis Pemeliharaan</th><td>{{ ucfirst($item->jenis_pemeliharaan) }}</td></tr>
        <tr><th>Jenis Kerusakan</th><td>{{ $item->jenis_kerusakan }}</td></tr>
        <tr><th>Jumlah</th><td>{{ $item->jumlah_dipelihara }}</td></tr>
        <tr><th>Tanggal Kirim</th><td>{{ $item->tanggal_kirim }}</td></tr>
        <tr><th>Deskripsi Kerusakan</th><td>{{ $item->deskripsi_kerusakan }}</td></tr>
        <tr><th>Nama Vendor</th><td>{{ $item->nama_vendor }}</td></tr>
        <tr><th>Kontak Vendor</th><td>{{ $item->kontak_vendor }}</td></tr>
        <tr><th>Estimasi Biaya</th><td>Rp {{ number_format($item->estimasi_biaya, 0, ',', '.') }}</td></tr>
        <tr><th>PIC Vendor</th><td>{{ $item->pic_vendor }}</td></tr>
        <tr><th>Tanggal Selesai</th><td>{{ $item->tanggal_selesai }}</td></tr>
        <tr><th>Alamat Vendor</th><td>{{ $item->alamat_vendor }}</td></tr>
    </table>
    <div class="mt-4">
        <a href="{{ route('pemeliharaan.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection
