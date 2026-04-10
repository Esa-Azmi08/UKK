<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['user', 'buku'])->latest()->paginate(10);
        $bukus      = Buku::where('stok', '>', 0)->get();
        $users      = User::where('role', 'user')->get();

        return view('admin.transaksi', compact('transaksis', 'bukus', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'        => 'required|exists:users,id',
            'buku_id'        => 'required|exists:buku,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali'=> 'nullable|date|after:tanggal_pinjam',
        ]);

        $buku = Buku::findOrFail($request->buku_id);
        if ($buku->stok < 1) {
            return back()->with('error', 'Stok buku habis.');
        }

        Transaksi::create([
            'user_id'         => $request->user_id,
            'buku_id'         => $request->buku_id,
            'tanggal_pinjam'  => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status'          => 'dipinjam',
        ]);

        $buku->decrement('stok');

        return redirect()->route('admin.transaksi')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function kembalikan(Transaksi $transaksi)
    {
        if ($transaksi->status === 'kembali') {
            return back()->with('error', 'Buku sudah dikembalikan.');
        }

        $transaksi->update([
            'status'          => 'kembali',
            'tanggal_kembali' => now()->toDateString(),
        ]);

        $transaksi->buku->increment('stok', $transaksi->jumlah ?? 1);

        return redirect()->route('admin.transaksi')->with('success', 'Buku berhasil dikembalikan.');
    }

    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();
        return redirect()->route('admin.transaksi')->with('success', 'Transaksi berhasil dihapus.');
    }
}
