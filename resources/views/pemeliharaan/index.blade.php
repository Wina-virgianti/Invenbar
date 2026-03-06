@extends('layouts.app')
@section('content')
<div class="container">
    <h1 class="mb-4">Daftar Pemeliharaan Inventaris</h1>
    <a href="{{ route('pemeliharaan.create') }}" class="btn btn-success mb-3">+ Tambah Pemeliharaan</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle text-nowrap">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama Barang</th>
                    <th>Jenis Pemeliharaan</th>
                    <th>Jenis Kerusakan</th>
                    <th>Jumlah</th>
                    <th>Tanggal Kirim</th>
                    <th>Nama Vendor</th>
                    <th>Estimasi Biaya</th>
                    <th>Tanggal Selesai</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pemeliharaan as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                    <td>{{ ucfirst($item->jenis_pemeliharaan) }}</td>
                    <td>{{ $item->jenis_kerusakan ?? '-' }}</td>
                    <td>{{ $item->jumlah_dipelihara }}</td>
                    <td>{{ $item->tanggal_kirim }}</td>
                    <td>{{ $item->nama_vendor }}</td>
                    <td>Rp {{ number_format($item->estimasi_biaya, 0, ',', '.') }}</td>
                    <td>{{ $item->tanggal_selesai }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('pemeliharaan.show', $item->id) }}" class="btn btn-info btn-sm">Detail</a>
                            <a href="{{ route('pemeliharaan.edit', $item->id) }}" class="btn btn-warning btn-sm">Update</a>
                            <form action="{{ route('pemeliharaan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pemeliharaan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
