<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = Peminjaman::with('barang')->latest();
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('kode_inventaris', 'like', "%{$search}%")
                  ->orWhere('nama_peminjam', 'like', "%{$search}%")
                  ->orWhere('kontak', 'like', "%{$search}%")
                  ->orWhereHas('barang', function($q) use ($search) {
                      $q->where('nama_barang', 'like', "%{$search}%");
                  });
            });
        }
        
        $peminjaman = $query->paginate(10)->withQueryString();
        return view('peminjaman.index', compact('peminjaman', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $barangs = Barang::all();
        return view('peminjaman.create', compact('barangs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi dasar
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'kondisi_saat_dipinjam' => 'required|string|in:baik,rusak_ringan,rusak_berat',
            'kode_inventaris' => 'required|string|max:100',
            'nama_peminjam' => 'required|string|max:100',
            'kontak' => 'required|numeric|digits_between:10,15',
            'tanggal_peminjaman' => 'required|date',
            'tanggal_pengembalian' => 'required|date|after_or_equal:tanggal_peminjaman',
            'tujuan_peminjaman' => 'required|string',
            'catatan_khusus' => 'nullable|string',
            'tanda_tangan_peminjam' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'tanda_tangan_petugas' => 'nullable|image|mimes:jpeg,png,jpg|max:2048']);

        // Cek ketersediaan stok
        $barang = Barang::findOrFail($request->barang_id);
        if ($barang->jumlah < $request->jumlah) {
            return back()
                ->withInput()
                ->withErrors(['jumlah' => "Stok barang tidak mencukupi. Stok tersedia: {$barang->jumlah}"]);
        }

        // Proses file tanda tangan jika ada
        if ($request->hasFile('tanda_tangan_peminjam')) {
            $validated['tanda_tangan_peminjam'] = $request->file('tanda_tangan_peminjam')->store('ttd-peminjam', 'public');
        }
        if ($request->hasFile('tanda_tangan_petugas')) {
            $validated['tanda_tangan_petugas'] = $request->file('tanda_tangan_petugas')->store('ttd-petugas', 'public');
        }

        // Set status peminjaman default
        $validated['status_peminjaman'] = 'menunggu';

        // Server-side fallback: gunakan kondisi aktual barang sebagai kondisi saat dipinjam
        // normalisasi: 'Baik' -> 'baik', 'Rusak Ringan' -> 'rusak_ringan', etc.
        if (isset($barang->kondisi)) {
            $validated['kondisi_saat_dipinjam'] = strtolower(str_replace(' ', '_', $barang->kondisi));
        }

        // Server-side fallback for catatan_khusus: jika kosong, isi template berdasarkan kondisi barang
        if (empty($validated['catatan_khusus']) && isset($barang->kondisi)) {
            $validated['catatan_khusus'] = 'Kondisi saat dipinjam: ' . $barang->kondisi . ". Harap periksa kondisi saat pengembalian apakah tetap sama atau ada kerusakan.";
        }

        // Mulai transaksi database
        \DB::beginTransaction();
        try {
            // Buat peminjaman
            $peminjaman = Peminjaman::create($validated);

            // Kurangi stok barang
            $barang->decrement('jumlah', $request->jumlah);

            \DB::commit();
            return redirect()
                ->route('peminjaman.index')
                ->with('success', 'Data peminjaman berhasil ditambahkan dan stok barang telah diperbarui.');
        } catch (\Exception $e) {
            \DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load('barang');
        return view('peminjaman.show', compact('peminjaman'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Peminjaman $peminjaman)
    {
        $barangs = Barang::all();
        return view('peminjaman.edit', compact('peminjaman', 'barangs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Peminjaman $peminjaman)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'kondisi_saat_dipinjam' => 'required|string|in:baik,rusak_ringan,rusak_berat',
            'kode_inventaris' => 'required|string|max:100',
            'nama_peminjam' => 'required|string|max:100',
            'kontak' => 'required|numeric|digits_between:10,15',
            'tanggal_peminjaman' => 'required|date',
            'tanggal_pengembalian' => 'required|date|after_or_equal:tanggal_peminjaman',
            'tujuan_peminjaman' => 'required|string',
            'catatan_khusus' => 'nullable|string',
            'tanda_tangan_peminjam' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'tanda_tangan_petugas' => 'nullable|image|mimes:jpeg,png,jpg|max:2048']);

        if ($request->hasFile('tanda_tangan_peminjam')) {
            $validated['tanda_tangan_peminjam'] = $request->file('tanda_tangan_peminjam')->store('ttd-peminjam', 'public');
        }
        if ($request->hasFile('tanda_tangan_petugas')) {
            $validated['tanda_tangan_petugas'] = $request->file('tanda_tangan_petugas')->store('ttd-petugas', 'public');
        }

        // If catatan_khusus empty, fill from barang kondisi (server-side) for update as well
        $barangForUpdate = Barang::find($request->barang_id);
        if (empty($validated['catatan_khusus']) && $barangForUpdate && isset($barangForUpdate->kondisi)) {
            $validated['catatan_khusus'] = 'Kondisi saat dipinjam: ' . $barangForUpdate->kondisi . ". Harap periksa kondisi saat pengembalian apakah tetap sama atau ada kerusakan.";
        }

        $peminjaman->update($validated);
        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Peminjaman $peminjaman)
    {
        $peminjaman->delete();
        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil dihapus.');
    }

    /**
     * Handle returning of a borrowed item: update barang kondisi, peminjaman status, and append to catatan_khusus
     */
    public function kembalikan(Request $request, Peminjaman $peminjaman)
    {
        $data = $request->validate([
            'kondisi_saat_dikembalikan' => 'required|string|in:baik,rusak_ringan,rusak_berat',
            'catatan_kembali' => 'nullable|string',
        ]);

        // Load related barang
        $peminjaman->load('barang');
        $barang = $peminjaman->barang;

        // Begin transaction
        \DB::beginTransaction();
        try {
            // Update barang kondisi if provided
            if ($barang) {
                // Normalize label (if stored as human label elsewhere, keep same casing)
                $barang->kondisi = $this->humanizeKondisi($data['kondisi_saat_dikembalikan']);
                // Restore stock by jumlah peminjaman
                $barang->increment('jumlah', $peminjaman->jumlah);
                $barang->save();
            }

            // Append return note to catatan_khusus with timestamp
            $timestamp = now()->toDateTimeString();
            $kondisiLabel = isset($data['kondisi_saat_dikembalikan']) ? str_replace('_', ' ', $data['kondisi_saat_dikembalikan']) : '';
            $returnNote = "[{$timestamp}] Kondisi saat dikembalikan: {$kondisiLabel}.";
            if (!empty($data['catatan_kembali'])) {
                $returnNote .= ' Catatan: ' . $data['catatan_kembali'];
            }

            $existing = $peminjaman->catatan_khusus ?? '';
            $separator = $existing !== '' ? "\n" : '';
            $peminjaman->catatan_khusus = $existing . $separator . $returnNote;

            // Update status
            $peminjaman->status_peminjaman = 'dikembalikan';
            $peminjaman->save();

            \DB::commit();
            return redirect()->route('peminjaman.show', $peminjaman->id)->with('success', 'Barang berhasil dikembalikan dan kondisi telah diperbarui.');
        } catch (\Exception $e) {
            \DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat memproses pengembalian: ' . $e->getMessage());
        }
    }

    /**
     * Convert enum-like kondisi value to a human-readable label
     */
    protected function humanizeKondisi(string $kondisi): string
    {
        $map = [
            'baik' => 'Baik',
            'rusak_ringan' => 'Rusak Ringan',
            'rusak_berat' => 'Rusak Berat',
        ];

        return $map[$kondisi] ?? ucwords(str_replace('_', ' ', $kondisi));
    }
}
