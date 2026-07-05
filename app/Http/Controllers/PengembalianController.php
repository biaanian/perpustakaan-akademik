<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    const DENDA_PER_HARI = 1000; 

    public function index(Request $request)
    {
        $keyword = $request->input('cari');

        $peminjaman = Peminjaman::with(['anggota', 'buku'])
            ->where('status', 'Dipinjam')
            ->when($keyword, function ($query, $keyword) {
                $query->whereHas('anggota', fn ($q) => $q->where('nama', 'like', "%{$keyword}%"))
                      ->orWhereHas('buku', fn ($q) => $q->where('judul', 'like', "%{$keyword}%"));
            })
            ->orderBy('tgl_kembali')
            ->paginate(10)
            ->withQueryString();

        return view('pengembalian.index', compact('peminjaman', 'keyword'));
    }

    public function create(Peminjaman $peminjaman)
    {
        if ($peminjaman->status === 'Dikembalikan') {
            return redirect()->route('peminjaman.index')->with('error', 'Buku ini sudah dikembalikan.');
        }

        return view('peminjaman.pengembalian', compact('peminjaman'));
    }

    public function store(Request $request, Peminjaman $peminjaman)
    {
        $validated = $request->validate([
            'tgl_kembali_aktual' => 'required|date',
            'keterangan'         => 'nullable|string',
        ]);

        $tglKembaliRencana = Carbon::parse($peminjaman->tgl_kembali ?? $peminjaman->tgl_pinjam);
        $tglKembaliAktual  = Carbon::parse($validated['tgl_kembali_aktual']);

        $terlambat = $tglKembaliAktual->gt($tglKembaliRencana)
            ? $tglKembaliRencana->diffInDays($tglKembaliAktual)
            : 0;

        $denda = $terlambat * self::DENDA_PER_HARI;

        Pengembalian::create([
            'peminjaman_id'      => $peminjaman->id,
            'tgl_kembali_aktual' => $validated['tgl_kembali_aktual'],
            'denda'              => $denda,
            'keterangan'         => $validated['keterangan'] ?? null,
        ]);

        $peminjaman->update(['status' => 'Dikembalikan']);

        // stok buku bertambah lagi karena sudah dikembalikan
        $peminjaman->buku->increment('stok');

        $pesan = $denda > 0
            ? "Pengembalian berhasil disimpan. Terlambat {$terlambat} hari, denda: Rp " . number_format($denda, 0, ',', '.')
            : 'Pengembalian berhasil disimpan. Tidak ada denda.';

        return redirect()->route('peminjaman.index')->with('success', $pesan);
    }
}
