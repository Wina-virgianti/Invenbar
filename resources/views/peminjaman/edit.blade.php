@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Edit Peminjaman Barang</h1>
    <form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="barang_id" class="form-label">Nama Barang</label>
            <select name="barang_id" id="barang_id" class="form-control" required>
                <option value="">-- Pilih Barang --</option>
                @foreach($barangs as $barang)
                    <option value="{{ $barang->id }}" {{ $peminjaman->barang_id == $barang->id ? 'selected' : '' }}>{{ $barang->nama_barang }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah</label>
            <input type="number" name="jumlah" id="jumlah" class="form-control" value="{{ $peminjaman->jumlah }}" required>
        </div>
        <div class="mb-3">
            <label for="kondisi_saat_dipinjam" class="form-label">Kondisi Barang</label>
            <select name="kondisi_saat_dipinjam" id="kondisi_saat_dipinjam" class="form-control" required>
                <option value="baik" {{ $peminjaman->kondisi_saat_dipinjam == 'baik' ? 'selected' : '' }}>Baik</option>
                <option value="rusak_ringan" {{ $peminjaman->kondisi_saat_dipinjam == 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                <option value="rusak_berat" {{ $peminjaman->kondisi_saat_dipinjam == 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="kode_inventaris" class="form-label">Kode Inventaris</label>
            <input type="text" name="kode_inventaris" id="kode_inventaris" class="form-control" value="{{ $peminjaman->kode_inventaris }}" required readonly>
        </div>
        <div class="mb-3">
            <label for="nama_peminjam" class="form-label">Nama Peminjam</label>
            <input type="text" name="nama_peminjam" id="nama_peminjam" class="form-control" value="{{ $peminjaman->nama_peminjam }}" required>
        </div>
        <div class="mb-3">
            <label for="kontak" class="form-label">Kontak</label>
            <input type="tel" 
                   name="kontak" 
                   id="kontak" 
                   class="form-control @error('kontak') is-invalid @enderror" 
                   value="{{ $peminjaman->kontak }}"
                   required 
                   placeholder="No. HP/WhatsApp"
                   pattern="[0-9]*"
                   minlength="10"
                   maxlength="15"
                   oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                   title="Masukkan hanya angka">
            @error('kontak')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="text-muted">Masukkan hanya angka (0-9)</small>
        </div>
        <div class="mb-3">
            <label for="tanggal_peminjaman" class="form-label">Tanggal Peminjaman</label>
            <input type="date" name="tanggal_peminjaman" id="tanggal_peminjaman" class="form-control" value="{{ $peminjaman->tanggal_peminjaman }}" required>
        </div>
        <div class="mb-3">
            <label for="tanggal_pengembalian" class="form-label">Tanggal Pengembalian</label>
            <input type="date" name="tanggal_pengembalian" id="tanggal_pengembalian" class="form-control" value="{{ $peminjaman->tanggal_pengembalian }}" required>
        </div>
        <div class="mb-3">
            <label for="tujuan_peminjaman" class="form-label">Tujuan Peminjaman</label>
            <textarea name="tujuan_peminjaman" id="tujuan_peminjaman" class="form-control" required>{{ $peminjaman->tujuan_peminjaman }}</textarea>
        </div>
        <div class="mb-3">
            <label for="catatan_khusus" class="form-label">Catatan Khusus</label>
            <textarea name="catatan_khusus" id="catatan_khusus" class="form-control" placeholder="Masukkan catatan khusus seperti kewajiban pengembalian atau kondisi khusus barang">{{ $peminjaman->catatan_khusus }}</textarea>
        </div>
        <div class="mb-3">
            <label for="tanda_tangan_peminjam" class="form-label">Tanda Tangan Peminjam</label>
            <input type="file" name="tanda_tangan_peminjam" id="tanda_tangan_peminjam" class="form-control">
            @if($peminjaman->tanda_tangan_peminjam)
                <img src="{{ asset('storage/' . $peminjaman->tanda_tangan_peminjam) }}" alt="TTD Peminjam" height="50">
            @endif
        </div>
        <div class="mb-3">
            <label for="tanda_tangan_petugas" class="form-label">Tanda Tangan Petugas</label>
            <input type="file" name="tanda_tangan_petugas" id="tanda_tangan_petugas" class="form-control">
            @if($peminjaman->tanda_tangan_petugas)
                <img src="{{ asset('storage/' . $peminjaman->tanda_tangan_petugas) }}" alt="TTD Petugas" height="50">
            @endif
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
    // Map barang id -> { kode, kondisi }
    const barangData = {
        @foreach($barangs as $b)
            "{{ $b->id }}": {
                kode: {!! json_encode($b->kode_barang) !!},
                kondisi: {!! json_encode(strtolower(str_replace(' ', '_', $b->kondisi))) !!},
                kondisi_label: {!! json_encode($b->kondisi) !!}
            }@if(!$loop->last),@endif
        @endforeach
    };

    const barangSelect = document.getElementById('barang_id');
    const kodeInput = document.getElementById('kode_inventaris');
    const kondisiSelect = document.getElementById('kondisi_saat_dipinjam');
    const catatanKhusus = document.getElementById('catatan_khusus');

    barangSelect.addEventListener('change', function() {
        const data = barangData[this.value] || { kode: '', kondisi: '' };
        kodeInput.value = data.kode || '';

        if (kondisiSelect) {
            // Only set the kondisi select if the option exists
            if (data.kondisi && Array.from(kondisiSelect.options).some(o => o.value === data.kondisi)) {
                kondisiSelect.value = data.kondisi;
            } else {
                // clear selection if no matching option
                kondisiSelect.value = '';
            }
        }

        // Auto-fill catatan_khusus only if empty
        if (catatanKhusus && (!catatanKhusus.value || catatanKhusus.value.trim() === '')) {
            const label = data.kondisi_label || (data.kondisi ? data.kondisi.replace('_', ' ') : '');
            catatanKhusus.value = `Kondisi saat dipinjam: ${label}. Harap periksa kondisi saat pengembalian apakah tetap sama atau ada kerusakan.`;
        }
    });
</script>
@endpush
