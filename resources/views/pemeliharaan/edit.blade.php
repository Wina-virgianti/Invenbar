@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Edit Pemeliharaan</h1>
    <form action="{{ route('pemeliharaan.update', $item->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label>Barang</label>
                    <select name="barang_id" class="form-control">
                        @foreach($barangs as $barang)
                            <option value="{{ $barang->id }}" {{ $item->barang_id == $barang->id ? 'selected' : '' }}>{{ $barang->nama_barang }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label>Jenis Pemeliharaan</label>
                    <input type="text" name="jenis_pemeliharaan" class="form-control" value="{{ $item->jenis_pemeliharaan }}">
                </div>
                <div class="mb-3">
                    <label>Jenis Kerusakan</label>
                    <input type="text" name="jenis_kerusakan" class="form-control" value="{{ $item->jenis_kerusakan }}">
                </div>
                <div class="mb-3">
                    <label>Jumlah</label>
                    <input type="number" name="jumlah_dipelihara" class="form-control" value="{{ $item->jumlah_dipelihara }}">
                </div>
                <div class="mb-3">
                    <label>Tanggal Kirim</label>
                    <input type="date" name="tanggal_kirim" class="form-control" value="{{ $item->tanggal_kirim }}">
                </div>
                <div class="mb-3">
                    <label>Deskripsi Kerusakan</label>
                    <textarea name="deskripsi_kerusakan" class="form-control">{{ $item->deskripsi_kerusakan }}</textarea>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label>Nama Vendor</label>
                    <input type="text" name="nama_vendor" class="form-control" value="{{ $item->nama_vendor }}">
                </div>
                <div class="mb-3">
                    <label>Kontak Vendor</label>
                    <input type="text" name="kontak_vendor" class="form-control" value="{{ $item->kontak_vendor }}">
                </div>
                <div class="mb-3">
                    <label>Estimasi Biaya</label>
                    <input type="text" name="estimasi_biaya" class="form-control" value="{{ $item->estimasi_biaya }}">
                </div>
                <div class="mb-3">
                    <label>PIC Vendor</label>
                    <input type="text" name="pic_vendor" class="form-control" value="{{ $item->pic_vendor }}">
                </div>
                <div class="mb-3">
                    <label>Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" class="form-control" value="{{ $item->tanggal_selesai }}">
                </div>
                <div class="mb-3">
                    <label>Alamat Vendor</label>
                    <textarea name="alamat_vendor" class="form-control">{{ $item->alamat_vendor }}</textarea>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('pemeliharaan.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Update</button>
        </div>
    </form>
</div>
@endsection
