<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('cari');

        $peminjaman = Peminjaman::with(['anggota', 'buku'])
            ->when($keyword, function ($query, $keyword) {
                $query->whereHas('anggota', fn ($q) => $q->where('nama', 'like', "%{$keyword}%"))
                      ->orWhereHas('buku', fn ($q) => $q->where('judul', 'like', "%{$keyword}%"));
            })
            ->orderByDesc('tgl_pinjam')
            ->paginate(10)
            ->withQueryString();

        return view('peminjaman.index', compact('peminjaman', 'keyword'));
    }

    public function create()
    {
        $anggota = Anggota::orderBy('nama')->get();
        $buku = Buku::where('stok', '>', 0)->orderBy('judul')->get();

        return view('peminjaman.create', compact('anggota', 'buku'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggota,id',
            'buku_id'    => 'required|exists:buku,id',
            'tgl_pinjam' => 'required|date',
            'tgl_kembali'=> 'nullable|date|after_or_equal:tgl_pinjam',
        ]);

        $buku = Buku::findOrFail($validated['buku_id']);

        if ($buku->stok < 1) {
            return back()->withErrors(['buku_id' => 'Stok buku ini sedang tidak tersedia.'])->withInput();
        }

        $validated['status'] = 'Dipinjam';

        Peminjaman::create($validated);

        $buku->decrement('stok');

        return redirect()->route('peminjaman.index')->with('success', 'Transaksi peminjaman berhasil disimpan.');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        if ($peminjaman->status === 'Dipinjam') {
            $peminjaman->buku->increment('stok');
        }

        $peminjaman->delete();

        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil dihapus.');
    }
}
