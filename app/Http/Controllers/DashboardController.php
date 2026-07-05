<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Carbon\Carbon;

class DashboardController extends Controller
{
    private function trend(int $thisMonth, int $lastMonth): array
    {
        if ($lastMonth === 0) {
            return $thisMonth > 0 ? ['up', 100] : ['flat', 0];
        }
        $pct = round((($thisMonth - $lastMonth) / $lastMonth) * 100);
        return [$pct >= 0 ? 'up' : 'down', abs($pct)];
    }

    public function index()
    {
        $jumlahBuku = Buku::count();
        $jumlahAnggota = Anggota::count();
        $jumlahBukuDipinjam = Peminjaman::where('status', 'Dipinjam')->count();
        $jumlahBukuTersedia = Buku::sum('stok');

        $bukuStokHabis = Buku::where('stok', 0)->orderBy('judul')->get();

        // ==== tren perbandingan bulan lalu ====
        $awalBulanIni = Carbon::now()->startOfMonth();
        $awalBulanLalu = Carbon::now()->subMonthNoOverflow()->startOfMonth();
        $akhirBulanLalu = Carbon::now()->subMonthNoOverflow()->endOfMonth();

        [$trenBukuArah, $trenBukuPct] = $this->trend(
            Buku::where('created_at', '>=', $awalBulanIni)->count(),
            Buku::whereBetween('created_at', [$awalBulanLalu, $akhirBulanLalu])->count()
        );
        [$trenAnggotaArah, $trenAnggotaPct] = $this->trend(
            Anggota::where('created_at', '>=', $awalBulanIni)->count(),
            Anggota::whereBetween('created_at', [$awalBulanLalu, $akhirBulanLalu])->count()
        );
        [$trenPinjamArah, $trenPinjamPct] = $this->trend(
            Peminjaman::where('tgl_pinjam', '>=', $awalBulanIni)->count(),
            Peminjaman::whereBetween('tgl_pinjam', [$awalBulanLalu, $akhirBulanLalu])->count()
        );

        // grafik peminjaman 6 bulan terakhir
        $labelBulan = [];
        $dataPeminjaman = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);
            $labelBulan[] = $bulan->translatedFormat('M Y');
            $dataPeminjaman[] = Peminjaman::whereYear('tgl_pinjam', $bulan->year)
                ->whereMonth('tgl_pinjam', $bulan->month)
                ->count();
        }

        // 5 buku paling sering dipinjam
        $bukuTerpopuler = Peminjaman::selectRaw('buku_id, COUNT(*) as total')
            ->with('buku:id,judul,cover')
            ->groupBy('buku_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // buku terbaru ditambahkan
        $bukuTerbaru = Buku::orderByDesc('created_at')->limit(5)->get();

        // aktivitas terbaru
        $aktivitas = collect();

        foreach (Peminjaman::with(['anggota', 'buku'])->orderByDesc('created_at')->limit(5)->get() as $p) {
            $aktivitas->push([
                'icon' => 'fa-right-left', 'color' => 'blue',
                'text' => "Buku \"{$p->buku->judul}\" dipinjam oleh <strong>{$p->anggota->nama}</strong>",
                'waktu' => $p->created_at,
            ]);
        }
        foreach (Pengembalian::with('peminjaman.anggota', 'peminjaman.buku')->orderByDesc('created_at')->limit(5)->get() as $r) {
            if (!$r->peminjaman) continue;
            $aktivitas->push([
                'icon' => 'fa-rotate-left', 'color' => 'purple',
                'text' => "Buku \"{$r->peminjaman->buku->judul}\" dikembalikan oleh <strong>{$r->peminjaman->anggota->nama}</strong>",
                'waktu' => $r->created_at,
            ]);
        }
        foreach (Buku::orderByDesc('created_at')->limit(5)->get() as $b) {
            $aktivitas->push([
                'icon' => 'fa-plus', 'color' => 'amber',
                'text' => "Buku baru \"{$b->judul}\" telah ditambahkan",
                'waktu' => $b->created_at,
            ]);
        }
        foreach (Anggota::orderByDesc('created_at')->limit(5)->get() as $a) {
            $aktivitas->push([
                'icon' => 'fa-user-plus', 'color' => 'green',
                'text' => "Anggota baru <strong>{$a->nama}</strong> telah terdaftar",
                'waktu' => $a->created_at,
            ]);
        }

        $aktivitas = $aktivitas->sortByDesc('waktu')->take(5)->values();

        return view('dashboard.index', compact(
            'jumlahBuku',
            'jumlahAnggota',
            'jumlahBukuDipinjam',
            'jumlahBukuTersedia',
            'bukuStokHabis',
            'labelBulan',
            'dataPeminjaman',
            'bukuTerpopuler',
            'bukuTerbaru',
            'aktivitas',
            'trenBukuArah', 'trenBukuPct',
            'trenAnggotaArah', 'trenAnggotaPct',
            'trenPinjamArah', 'trenPinjamPct'
        ));
    }
}
