<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Http\Request;

class LaporanPeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with('barang');

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status_peminjaman', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_peminjaman', [$request->start_date, $request->end_date]);
        }

        $peminjaman = $query->latest()->paginate(15);

        return view('laporan.peminjaman.index', compact('peminjaman'));
    }

    public function approve(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'status' => 'required|in:disetujui,ditolak',
            'catatan_khusus' => 'nullable|string'
        ]);

        $status = $request->status === 'disetujui' ? 'sedang_dipinjam' : 'ditolak';
        
        // Mulai transaksi database
        \DB::beginTransaction();
        try {
            // Update status peminjaman
            $peminjaman->update([
                'status_peminjaman' => $status,
                'catatan_khusus' => $request->catatan_khusus,
                'approved_by' => auth()->user()->name,
                'approved_at' => now(),
            ]);

            // Jika ditolak dan status sebelumnya menunggu, tidak perlu melakukan apa-apa dengan stok
            // karena stok belum dikurangi

            \DB::commit();
            return back()->with('success', 'Status peminjaman berhasil diperbarui' . 
                ($status === 'sedang_dipinjam' ? ' dan barang siap dipinjam.' : '.'));
        } catch (\Exception $e) {
            \DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat memproses persetujuan. Silakan coba lagi.');
        }
    }

    public function updateStatus(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'status_peminjaman' => 'required|in:sedang_dipinjam,dikembalikan,hilang',
            'catatan_khusus' => 'nullable|string'
        ]);

        // Mulai transaksi database
        \DB::beginTransaction();
        try {
            $oldStatus = $peminjaman->status_peminjaman;
            $newStatus = $request->status_peminjaman;

            $updateData = [
                'status_peminjaman' => $newStatus,
                'catatan_khusus' => $request->catatan_khusus
            ];
            // Jika status menjadi dikembalikan, update tanggal_pengembalian ke hari ini
            if ($newStatus === 'dikembalikan') {
                $updateData['tanggal_pengembalian'] = now()->toDateString();
            }

            $peminjaman->update($updateData);

            // Jika status berubah menjadi 'dikembalikan', kembalikan stok
            if ($newStatus === 'dikembalikan' && $oldStatus !== 'dikembalikan') {
                $barang = Barang::findOrFail($peminjaman->barang_id);
                $barang->increment('jumlah', $peminjaman->jumlah);
            }
            // Jika status sebelumnya 'dikembalikan' dan berubah menjadi status lain, kurangi stok lagi
            elseif ($oldStatus === 'dikembalikan' && $newStatus !== 'dikembalikan') {
                $barang = Barang::findOrFail($peminjaman->barang_id);
                $barang->decrement('jumlah', $peminjaman->jumlah);
            }

            \DB::commit();
            return back()->with('success', 'Status peminjaman berhasil diperbarui dan stok barang telah disesuaikan.');
        } catch (\Exception $e) {
            \DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat memperbarui status. Silakan coba lagi.');
        }
    }

    public function print(Request $request)
    {
        $query = Peminjaman::with('barang');

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status_peminjaman', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_peminjaman', [$request->start_date, $request->end_date]);
        }

        $peminjaman = $query->latest()->get();

        return view('laporan.peminjaman.print', compact('peminjaman'));
    }
}
