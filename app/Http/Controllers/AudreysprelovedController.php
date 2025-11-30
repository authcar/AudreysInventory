<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AudreysprelovedController extends Controller
{
    public function index()
    {
        $barang = DB::select('SELECT * FROM barang');
        return view('barang.index', compact('barang')); //Kirim ke halaman barang/index.blade.php ariabel yang dikirim ke view bernama 'barang'
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'stok' => 'required|numeric',
            'harga' => 'required|numeric'
        ]);

        DB::insert('INSERT INTO barang (nama, stok, harga) VALUES (?, ?, ?)', [
            $request->nama,
            $request->stok,
            $request->harga
        ]);

        return redirect('/barang')->with('success', 'Barang berhasil ditambah!');
    }

    public function show($id)
    {
        $barang = DB::select('SELECT * FROM barang WHERE id = ?', [$id]);
        
        // Ambil data pertama (karena hasilnya array)
        $barang = $barang[0] ?? null;
        
        return view('barang.show', compact('barang'));
    }

    public function edit($id)
    {
        $barang = DB::select('SELECT * FROM barang WHERE id = ?', [$id]);
        $barang = $barang[0] ?? null;
        
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'stok' => 'required|numeric',
            'harga' => 'required|numeric'
        ]);

        // Query SQL UPDATE
        DB::update('UPDATE barang SET nama = ?, stok = ?, harga = ? WHERE id = ?', [
            $request->nama,
            $request->stok,
            $request->harga,
            $id
        ]);

        return redirect('/barang')->with('success', 'Barang berhasil diupdate!');
    }

    public function destroy(string $id)
    {
        DB::delete('DELETE FROM barang WHERE id = ?', [$id]);    
        return redirect('/barang')->with('success', 'Barang berhasil dihapus!');
    }
}
