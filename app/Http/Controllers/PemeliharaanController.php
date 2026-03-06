<?php

namespace App\Http\Controllers;

use App\Models\Pemeliharaan;
use App\Models\Barang;
use Illuminate\Http\Request;

class PemeliharaanController extends Controller
{
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jenis_pemeliharaan' => 'required|in:perbaikan,perawatan',
            'jenis_kerusakan' => 'nullable|string',
            'jumlah_dipelihara' => 'required|integer|min:1',
            'tanggal_kirim' => 'required|date',
            'deskripsi_kerusakan' => 'nullable|string',
            'nama_vendor' => 'required|string',
            'kontak_vendor' => 'required|string',
            'estimasi_biaya' => 'required|numeric',
            'pic_vendor' => 'required|string',
            'tanggal_selesai' => 'required|date',
            'alamat_vendor' => 'required|string',
        ]);
        
        // Remove any formatting from estimasi_biaya
        $validated['estimasi_biaya'] = str_replace(['Rp', '.', ' '], '', $validated['estimasi_biaya']);
        
        $pemeliharaan = Pemeliharaan::findOrFail($id);
        $pemeliharaan->update($validated);
        return redirect()->route('pemeliharaan.index')->with('success', 'Data pemeliharaan berhasil diupdate.');
    }

    public function destroy($id)
    {
        $pemeliharaan = Pemeliharaan::findOrFail($id);
        $pemeliharaan->delete();
        
        return redirect()->route('pemeliharaan.index')->with('success', 'Data pemeliharaan berhasil dihapus.');
    }

    public function show($id)
    {
        $item = Pemeliharaan::with('barang')->findOrFail($id);
        return view('pemeliharaan.show', compact('item'));
    }

    public function edit($id)
    {
        $item = Pemeliharaan::findOrFail($id);
        $barangs = Barang::all();
        return view('pemeliharaan.edit', compact('item', 'barangs'));
    }
    public function index()
    {
        $pemeliharaan = Pemeliharaan::with('barang')->latest()->get();
        return view('pemeliharaan.index', compact('pemeliharaan'));
    }

    public function create()
    {
        $barang_rusak = Barang::whereIn('kondisi', ['rusak ringan', 'rusak berat'])->get();
        $barang_baik = Barang::where('kondisi', 'baik')->get();
        $barangs = [
            'rusak' => $barang_rusak,
            'baik' => $barang_baik
        ];
        return view('pemeliharaan.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jenis_pemeliharaan' => 'required|in:perbaikan,perawatan',
            'jenis_kerusakan' => 'nullable|string',
            'jumlah_dipelihara' => 'required|integer|min:1',
            'tanggal_kirim' => 'required|date',
            'deskripsi_kerusakan' => 'nullable|string',
            'nama_vendor' => 'required|string',
            'kontak_vendor' => 'required|string',
            'estimasi_biaya' => 'required|numeric',
            'pic_vendor' => 'required|string',
            'tanggal_selesai' => 'required|date',
            'alamat_vendor' => 'required|string',
        ]);
        
        // Remove any formatting from estimasi_biaya
        $validated['estimasi_biaya'] = str_replace(['Rp', '.', ' '], '', $validated['estimasi_biaya']);
        
        Pemeliharaan::create($validated);
        return redirect()->route('pemeliharaan.index')->with('success', 'Data pemeliharaan berhasil ditambahkan.');
    }
}
