<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $bukus = Buku::paginate(10);
        return view('admin.buku', compact('bukus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'    => 'required|string|max:255',
            'penulis'  => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun'    => 'required|digits:4|integer',
            'stok'     => 'required|integer|min:0',
        ]);

        Buku::create($request->only('judul', 'penulis', 'penerbit', 'tahun', 'stok'));

        return redirect()->route('admin.buku')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'judul'    => 'required|string|max:255',
            'penulis'  => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun'    => 'required|digits:4|integer',
            'stok'     => 'required|integer|min:0',
        ]);

        $buku->update($request->only('judul', 'penulis', 'penerbit', 'tahun', 'stok'));

        return redirect()->route('admin.buku')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        $buku->delete();
        return redirect()->route('admin.buku')->with('success', 'Buku berhasil dihapus.');
    }
}
