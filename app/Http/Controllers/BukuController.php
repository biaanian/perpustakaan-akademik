<?php

namespace App\Http\Controllers;

use App\Exports\BukuExport;
use App\Models\Buku;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Milon\Barcode\Facades\DNS1DFacade as DNS1D;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('cari');
        $filter = $request->input('filter');

        $buku = Buku::when($keyword, function ($query, $keyword) {
                $query->where('judul', 'like', "%{$keyword}%")
                      ->orWhere('penulis', 'like', "%{$keyword}%")
                      ->orWhere('kode_buku', 'like', "%{$keyword}%");
            })
            ->when($filter === 'tersedia', fn ($q) => $q->where('stok', '>', 0))
            ->when($filter === 'habis', fn ($q) => $q->where('stok', 0))
            ->orderBy('judul')
            ->paginate(10)
            ->withQueryString();

        return view('buku.index', compact('buku', 'keyword', 'filter'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_buku' => 'required|string|max:50|unique:buku,kode_buku',
            'judul'     => 'required|string|max:255',
            'penulis'   => 'required|string|max:255',
            'penerbit'  => 'required|string|max:255',
            'tahun'     => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'stok'      => 'required|integer|min:0',
            'cover'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')->store('cover-buku', 'public');
        }

        Buku::create($validated);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku)
    {
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $validated = $request->validate([
            'kode_buku' => 'required|string|max:50|unique:buku,kode_buku,' . $buku->id,
            'judul'     => 'required|string|max:255',
            'penulis'   => 'required|string|max:255',
            'penerbit'  => 'required|string|max:255',
            'tahun'     => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'stok'      => 'required|integer|min:0',
            'cover'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('cover')) {
            if ($buku->cover) {
                Storage::disk('public')->delete($buku->cover);
            }
            $validated['cover'] = $request->file('cover')->store('cover-buku', 'public');
        }

        $buku->update($validated);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        if ($buku->cover) {
            Storage::disk('public')->delete($buku->cover);
        }

        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus.');
    }

    // ===== Export PDF =====
    public function exportPdf()
    {
        $buku = Buku::orderBy('judul')->get();
        $pdf = Pdf::loadView('buku.pdf', compact('buku'))->setPaper('a4', 'landscape');

        return $pdf->download('data-buku-' . now()->format('Ymd-His') . '.pdf');
    }

    // ===== Export Excel =====
    public function exportExcel()
    {
        return Excel::download(new BukuExport, 'data-buku-' . now()->format('Ymd-His') . '.xlsx');
    }

    // ===== QR Code =====
    public function qrcode(Buku $buku)
    {
        $qr = QrCode::size(220)->generate($buku->kode_buku);

        return view('buku.qrcode', compact('buku', 'qr'));
    }

    // ===== Barcode (Code 128, encode kode_buku) =====
    public function barcode(Buku $buku)
    {
        $barcode = DNS1D::getBarcodePNG($buku->kode_buku, 'C128', 2, 80);

        return view('buku.barcode', compact('buku', 'barcode'));
    }
}
