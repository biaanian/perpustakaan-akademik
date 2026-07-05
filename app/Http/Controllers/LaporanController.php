<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();
        $totalAnggota = Anggota::count();
        $totalPeminjaman = Peminjaman::count();
        $totalDendaTerkumpul = Pengembalian::sum('denda');

        $peminjamanBulanIni = Peminjaman::whereMonth('tgl_pinjam', now()->month)
            ->whereYear('tgl_pinjam', now()->year)
            ->count();

        $terlambatBelumKembali = Peminjaman::where('status', 'Dipinjam')
            ->whereNotNull('tgl_kembali')
            ->where('tgl_kembali', '<', Carbon::now()->toDateString())
            ->with(['anggota', 'buku'])
            ->orderBy('tgl_kembali')
            ->get();

        return view('laporan.index', compact(
            'totalBuku',
            'totalAnggota',
            'totalPeminjaman',
            'totalDendaTerkumpul',
            'peminjamanBulanIni',
            'terlambatBelumKembali'
        ));
    }
}
