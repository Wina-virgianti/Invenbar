<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman Barang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            font-size: 14px;
        }
        th {
            background-color: #f4f4f4;
            font-weight: bold;
            text-align: center;
        }
        .text-center {
            text-align: center;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h2, .header p {
            margin: 5px 0;
        }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>Laporan Peminjaman Barang</h2>
        <p>Periode: {{ request('start_date', date('Y-m-01')) }} s/d {{ request('end_date', date('Y-m-d')) }}</p>
        <p>Status: {{ request('status', 'Semua Status') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Kontak</th>
                <th>Nama Barang</th>
                <th>Kode</th>
                <th>Jumlah</th>
                <th>Kondisi</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Tujuan</th>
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
                <td>{{ str_replace('_', ' ', ucfirst($item->status_peminjaman)) }}</td>
                <td>{{ $item->tujuan_peminjaman }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="10" class="text-center">Tidak ada data peminjaman</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 50px;">
        <table style="width: auto; float: right; border: none;">
            <tr>
                <td style="border: none;">
                    <p>{{ date('d F Y') }}</p>
                    <p>Petugas Peminjaman,</p>
                    @if($peminjaman->first() && $peminjaman->first()->tanda_tangan_petugas)
                        <img src="{{ asset('storage/' . $peminjaman->first()->tanda_tangan_petugas) }}" 
                             alt="Tanda Tangan Petugas" 
                             style="width: 150px; height: auto; margin: 10px 0;">
                    @else
                        <br><br><br>
                    @endif
                    <p>(_________________)</p>
                    <p>Petugas</p>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>