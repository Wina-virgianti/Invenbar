<?php

namespace App\Http\Controllers;

use App\Models\Pemeliharaan;
use App\Models\Barang;
use Illuminate\Http\Request;

class PemeliharaanController extends Controller
{
    // ...existing code...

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
}
