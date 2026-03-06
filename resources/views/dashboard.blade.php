<x-main-layout title-page="Dashboard">
    <h3 class="mb-4 fw-light">
        Selamat Datang, <strong>{{ auth()->user()->name }}</strong>!
    </h3>

    @include('dashboard-partials.list-kartu-total')

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6>Ringkasan Kondisi Barang</h6>
                </div>
                @include('dashboard-partials.list-kondisi-barang')
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6>5 Barang Terakhir Ditambahkan</h6>
                </div>
                <div class="card-body table-responsive">
                    @include('dashboard-partials.list-barang-terbaru')
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0">Daftar Peminjaman Terbaru</h6>
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-primary btn-sm">Lihat Semua</a>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped align-middle text-nowrap mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center align-middle" style="width: 5%">No</th>
                                <th class="align-middle" style="width: 20%">Nama Barang</th>
                                <th class="text-center align-middle" style="width: 8%">Jumlah</th>
                                <th class="align-middle" style="width: 15%">Nama Peminjam</th>
                                <th class="align-middle" style="width: 12%">Kontak</th>
                                <th class="text-center align-middle" style="width: 15%">Tgl Peminjaman</th>
                                <th class="text-center align-middle" style="width: 15%">Tgl Pengembalian</th>
                                <th class="text-center align-middle" style="width: 10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($peminjamanTerbaru as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                                <td class="text-center">{{ $item->jumlah }}</td>
                                <td>{{ $item->nama_peminjam }}</td>
                                <td>{{ $item->kontak }}</td>
                                <td class="text-center">{{ $item->tanggal_peminjaman }}</td>
                                <td class="text-center">{{ $item->tanggal_pengembalian }}</td>
                                <td>
                                    <a href="{{ route('peminjaman.show', $item->id) }}" class="btn btn-info btn-sm">Detail</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">Belum ada peminjaman</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-main-layout>
