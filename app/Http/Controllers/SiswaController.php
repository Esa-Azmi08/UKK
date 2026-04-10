<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    public function peminjaman()
    {
        $bukus = Buku::where('stok', '>', 0)->paginate(10);
        return view('siswa.peminjaman', compact('bukus'));
    }

    public function pinjam(Request $request)
    {
        $request->validate([
            'buku_id'        => 'required|exists:buku,id',
            'jumlah'         => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali'=> 'required|date|after:tanggal_pinjam',
        ], [
            'tanggal_kembali.required' => 'Tanggal kembali wajib diisi.',
            'tanggal_kembali.after'    => 'Tanggal kembali harus setelah tanggal pinjam.',
        ]);

        $buku   = Buku::findOrFail($request->buku_id);
        $jumlah = (int) $request->jumlah;

        if ($buku->stok < $jumlah) {
            return back()->with('error', "Stok tidak cukup. Stok tersedia: {$buku->stok}.");
        }

        // Cek apakah siswa sudah meminjam buku yang sama
        $sudahPinjam = Transaksi::where('user_id', Auth::id())
            ->where('buku_id', $buku->id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($sudahPinjam) {
            return back()->with('error', 'Kamu sudah meminjam buku ini.');
        }

        Transaksi::create([
            'user_id'         => Auth::id(),
            'buku_id'         => $buku->id,
            'jumlah'          => $jumlah,
            'tanggal_pinjam'  => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status'          => 'dipinjam',
        ]);

        $buku->decrement('stok', $jumlah);

        return back()->with('success', "Berhasil meminjam {$jumlah} buku \"{$buku->judul}\".");
    }

    public function pengembalian()
    {
        $transaksis = Transaksi::with('buku')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('siswa.pengembalian', compact('transaksis'));
    }

    public function kembalikan(Transaksi $transaksi)
    {
        if ($transaksi->user_id !== Auth::id()) {
            abort(403);
        }

        if ($transaksi->status === 'kembali') {
            return back()->with('error', 'Buku sudah dikembalikan.');
        }

        $transaksi->update([
            'status'          => 'kembali',
            'tanggal_kembali' => now()->toDateString(),
        ]);

        $transaksi->buku->increment('stok', $transaksi->jumlah ?? 1);

        return back()->with('success', 'Buku berhasil dikembalikan.');
    }
}
