@extends('layouts.app')
@section('content')
<div class="container">
    <h1 class="mb-4">Tambah Pemeliharaan Inventaris</h1>
    <form action="{{ route('pemeliharaan.store') }}" method="POST">
        @csrf
        <div class="row">
            <!-- Data Pemeliharaan -->
            <div class="col-md-6">
                <div class="card shadow-sm mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Data Pemeliharaan</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="jenis_pemeliharaan" class="form-label">Jenis Pemeliharaan <span class="text-danger">*</span></label>
                            <select name="jenis_pemeliharaan" id="jenis_pemeliharaan" class="form-control" required>
                                <option value="">-- Pilih Jenis Pemeliharaan --</option>
                                <option value="perbaikan">Perbaikan</option>
                                <option value="perawatan">Perawatan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="barang_id" class="form-label">Pilih Barang <span class="text-danger">*</span></label>
                            <select name="barang_id" id="barang_id" class="form-control" required disabled>
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barangs['rusak'] as $barang)
                                    <option value="{{ $barang->id }}" data-type="rusak">{{ $barang->nama_barang }} - {{ $barang->kode_barang }}</option>
                                @endforeach
                                @foreach($barangs['baik'] as $barang)
                                    <option value="{{ $barang->id }}" data-type="baik">{{ $barang->nama_barang }} - {{ $barang->kode_barang }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="jenis_kerusakan" class="form-label">Jenis Kerusakan <span class="text-danger">*</span></label>
                            <select name="jenis_kerusakan" id="jenis_kerusakan" class="form-control" required disabled>
                                <option value="">-- Pilih Jenis Kerusakan --</option>
                                <option value="baik">Baik</option>
                                <option value="rusak ringan">Rusak Ringan</option>
                                <option value="rusak berat">Rusak Berat</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="jumlah_dipelihara" class="form-label">Jumlah Dipelihara <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah_dipelihara" id="jumlah_dipelihara" class="form-control" required min="1">
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_kirim" class="form-label">Tanggal Kirim <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_kirim" id="tanggal_kirim" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi_kerusakan" class="form-label">Deskripsi Kerusakan</label>
                            <textarea name="deskripsi_kerusakan" id="deskripsi_kerusakan" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informasi Vendor -->
            <div class="col-md-6">
                <div class="card shadow-sm mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Informasi Vendor</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="nama_vendor" class="form-label">Nama Vendor/Toko <span class="text-danger">*</span></label>
                            <input type="text" name="nama_vendor" id="nama_vendor" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="kontak_vendor" class="form-label">Kontak Vendor <span class="text-danger">*</span></label>
                            <input type="text" name="kontak_vendor" id="kontak_vendor" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="estimasi_biaya" class="form-label">Estimasi Biaya <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" name="estimasi_biaya" id="estimasi_biaya" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="pic_vendor" class="form-label">PIC Vendor <span class="text-danger">*</span></label>
                            <input type="text" name="pic_vendor" id="pic_vendor" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_selesai" class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="alamat_vendor" class="form-label">Alamat Vendor <span class="text-danger">*</span></label>
                            <textarea name="alamat_vendor" id="alamat_vendor" class="form-control" rows="3" required></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Submit -->
        <div class="text-end mb-4">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Data
            </button>
        </div>
    </form>
</div>
<script>
// Get elements
const jenisPemeliharaan = document.getElementById('jenis_pemeliharaan');
const barangSelect = document.getElementById('barang_id');
const jenisKerusakan = document.getElementById('jenis_kerusakan');

// Initial state
barangSelect.disabled = true;
jenisKerusakan.disabled = true;

// Handle jenis pemeliharaan change
jenisPemeliharaan.addEventListener('change', function() {
    const jenis = this.value;
    barangSelect.value = '';
    jenisKerusakan.value = '';
    
    // Enable/disable dropdowns based on selection
    if (!jenis) {
        barangSelect.disabled = true;
        jenisKerusakan.disabled = true;
        return;
    }
    
    // Enable the dropdowns
    barangSelect.disabled = false;
    jenisKerusakan.disabled = false;

    // Show/hide options based on jenis pemeliharaan
    Array.from(barangSelect.options).forEach(option => {
        if (!option.value) return; // Skip placeholder
        const type = option.getAttribute('data-type');
        
        if (jenis === 'perbaikan') {
            option.style.display = type === 'rusak' ? '' : 'none';
        } else if (jenis === 'perawatan') {
            option.style.display = type === 'baik' ? '' : 'none';
        }
    });

    // Configure jenis kerusakan options
    Array.from(jenisKerusakan.options).forEach(option => {
        if (!option.value) return; // Skip placeholder
        
        if (jenis === 'perbaikan') {
            option.style.display = (option.value === 'rusak ringan' || option.value === 'rusak berat') ? '' : 'none';
        } else if (jenis === 'perawatan') {
            option.style.display = (option.value === 'baik') ? '' : 'none';
        }
    });
});

// Format currency input
const estimasiBiaya = document.getElementById('estimasi_biaya');
estimasiBiaya.addEventListener('input', function(e) {
    // Remove non-digit characters
    let value = this.value.replace(/\D/g, '');
    // Format with thousand separator
    value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    // Update input value
    this.value = value;
});
</script>
@endsection
