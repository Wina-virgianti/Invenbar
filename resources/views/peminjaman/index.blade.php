@extends('layouts.app')
@section('content')
<div class="container">
    <h1 class="mb-4">Daftar Peminjaman Barang</h1>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('peminjaman.create') }}" class="btn btn-success">+ Tambah Peminjaman</a>
        <div class="search-box">
            <form action="{{ route('peminjaman.index') }}" method="GET" class="d-flex">
                <input type="text" name="search" class="form-control" placeholder="Cari nama peminjam..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary ms-2"><i class="bi bi-search"></i></button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Bungkus tabel dengan responsive wrapper -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle text-nowrap">
            <thead class="table-light">
                <tr>
                    <th class="text-center align-middle" style="width: 5%">#</th>
                    <th class="align-middle" style="width: 15%">Nama Barang</th>
                    <th class="text-center align-middle" style="width: 8%">Jumlah</th>
                    <th class="align-middle" style="width: 10%">Kode Inventaris</th>
                    <th class="align-middle" style="width: 15%">Nama Peminjam</th>
                    <th class="align-middle" style="width: 10%">Kontak</th>
                    <th class="text-center align-middle" style="width: 12%">Tgl Peminjaman</th>
                    <th class="text-center align-middle" style="width: 12%">Tgl Pengembalian</th>
                    <th class="align-middle">Tujuan</th>
                    <th class="text-center align-middle" style="width: 10%">Status</th>
                    <th class="text-center align-middle" style="width: 140px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($peminjaman as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                    <td class="text-center">{{ $item->jumlah }}</td>
                    <td>{{ $item->kode_inventaris }}</td>
                    <td>{{ $item->nama_peminjam }}</td>
                    <td>{{ $item->kontak }}</td>
                    <td class="text-center">{{ $item->tanggal_peminjaman }}</td>
                    <td class="text-center">{{ $item->tanggal_pengembalian }}</td>
                    <td>{{ $item->tujuan_peminjaman }}</td>
                    <td class="text-center">
                        @php
                            $badge = 'secondary';
                            if ($item->status_peminjaman === 'menunggu') $badge = 'warning';
                            elseif ($item->status_peminjaman === 'sedang_dipinjam') $badge = 'primary';
                            elseif ($item->status_peminjaman === 'dikembalikan') $badge = 'success';
                            elseif ($item->status_peminjaman === 'ditolak') $badge = 'danger';
                        @endphp
                        <span class="badge bg-{{ $badge }}">{{ ucfirst(str_replace('_', ' ', $item->status_peminjaman)) }}</span>
                    </td>
                    <td>
                    <div class="d-flex gap-1">
                        <a href="{{ route('peminjaman.show', $item->id) }}" class="btn btn-info btn-sm">Detail</a>
                        <a href="{{ route('peminjaman.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('peminjaman.destroy', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                        @if($item->status_peminjaman === 'menunggu')
                            <form action="{{ route('laporan.peminjaman.approve', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status" value="disetujui">
                                <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                            </form>
                            <form action="{{ route('laporan.peminjaman.approve', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status" value="ditolak">
                                <button type="submit" class="btn btn-secondary btn-sm">Tolak</button>
                            </form>
                        @elseif($item->status_peminjaman === 'sedang_dipinjam')
                            {{-- Navigate to peminjaman detail and scroll to return form --}}
                            <a href="{{ route('peminjaman.show', $item->id) }}#proses-pengembalian" class="btn btn-success btn-sm">Dikembalikan</a>
                        @endif
                    </div>
                </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-3">
        {{ $peminjaman->links() }}
    </div>
</div>
@endsection
