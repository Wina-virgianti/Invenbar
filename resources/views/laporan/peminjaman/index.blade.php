@extends('layouts.app')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Laporan Peminjaman Barang</h1>
        <div>
            <a href="{{ route('laporan.peminjaman.print') }}" class="btn btn-primary" target="_blank">
                Cetak Laporan
            </a>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('laporan.peminjaman.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="status" class="form-label">Status Peminjaman</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="menunggu_persetujuan" {{ request('status') == 'menunggu_persetujuan' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                        <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                        <option value="sedang_dipinjam" {{ request('status') == 'sedang_dipinjam' ? 'selected' : '' }}>Sedang Dipinjam</option>
                        <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                        <option value="hilang" {{ request('status') == 'hilang' ? 'selected' : '' }}>Hilang</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="start_date" class="form-label">Tanggal Mulai</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-3">
                    <label for="end_date" class="form-label">Tanggal Akhir</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">Filter</button>
                    <a href="{{ route('laporan.peminjaman.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle text-nowrap">
            <thead class="table-light">
                <tr>
                    <th class="text-center align-middle" style="width: 5%">No</th>
                    <th class="align-middle" style="width: 15%">Nama Peminjam</th>
                    <th class="align-middle" style="width: 10%">Kontak</th>
                    <th class="align-middle" style="width: 15%">Nama Barang</th>
                    <th class="align-middle" style="width: 10%">Kode Inventaris</th>
                    <th class="text-center align-middle" style="width: 8%">Jumlah</th>
                    <th class="align-middle" style="width: 10%">Kondisi</th>
                    <th class="text-center align-middle" style="width: 12%">Tgl Peminjaman</th>
                    <th class="text-center align-middle" style="width: 12%">Tgl Pengembalian</th>
                    <th class="align-middle" style="width: 20%">Tujuan</th>
                    <th class="align-middle" style="width: 10%">Status</th>
                    <th class="text-center align-middle" style="width: 10%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjaman as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_peminjam }}</td>
                    <td>{{ $item->kontak }}</td>
                    <td>{{ $item->barang->nama_barang }}</td>
                    <td>{{ $item->kode_inventaris }}</td>
                    <td class="text-center">{{ $item->jumlah }}</td>
                    <td>{{ str_replace('_', ' ', ucfirst($item->kondisi_saat_dipinjam)) }}</td>
                    <td class="text-center">{{ $item->tanggal_peminjaman }}</td>
                    <td class="text-center">{{ $item->tanggal_pengembalian }}</td>
                    <td>{{ $item->tujuan_peminjaman }}</td>
                    <td>
                        <span class="badge {{ 
                            $item->status_peminjaman == 'menunggu_persetujuan' ? 'bg-warning' :
                            ($item->status_peminjaman == 'disetujui' ? 'bg-info' :
                            ($item->status_peminjaman == 'sedang_dipinjam' ? 'bg-primary' :
                            ($item->status_peminjaman == 'dikembalikan' ? 'bg-success' : 'bg-danger')))
                        }}">
                            {{ str_replace('_', ' ', ucfirst($item->status_peminjaman)) }}
                        </span>
                    </td>
                    <td class="text-center">
                        @if($item->status_peminjaman == 'menunggu_persetujuan')
                        <div class="btn-group">
                            <form action="{{ route('laporan.peminjaman.approve', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status" value="disetujui">
                                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Setujui peminjaman ini?')">
                                    Setujui
                                </button>
                            </form>
                            <form action="{{ route('laporan.peminjaman.approve', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status" value="ditolak">
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tolak peminjaman ini?')">
                                    Tolak
                                </button>
                            </form>
                        </div>
                        @else
                        <a href="{{ route('peminjaman.show', $item->id) }}" class="btn btn-info btn-sm">Detail</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="12" class="text-center">Tidak ada data peminjaman</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $peminjaman->links() }}
    </div>
</div>
@endsection