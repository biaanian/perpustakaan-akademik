@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb')<li class="current">Dashboard</li>@endsection

@section('content')

@php
    $pctBuku = min(100, round(($jumlahBuku / 200) * 100));
    $pctAnggota = min(100, round(($jumlahAnggota / 100) * 100));
    $pctDipinjam = $jumlahBuku > 0 ? round(($jumlahBukuDipinjam / max($jumlahBuku,1)) * 100) : 0;
    $pctTersedia = 100 - $pctDipinjam;
@endphp

<div class="quick-actions">
    <a href="{{ route('buku.create') }}" class="quick-action-btn">
        <div class="qa-icon" style="background:#dbeafe;color:#1d4ed8;"><i class="fa-solid fa-book-medical"></i></div>
        <div><strong>Tambah Buku</strong><span>Tambah koleksi baru</span></div>
    </a>
    <a href="{{ route('anggota.create') }}" class="quick-action-btn">
        <div class="qa-icon" style="background:#fef3c7;color:#d97706;"><i class="fa-solid fa-user-plus"></i></div>
        <div><strong>Tambah Anggota</strong><span>Daftarkan anggota</span></div>
    </a>
    <a href="{{ route('peminjaman.create') }}" class="quick-action-btn">
        <div class="qa-icon" style="background:#ede9fe;color:#7c3aed;"><i class="fa-solid fa-right-left"></i></div>
        <div><strong>Peminjaman Baru</strong><span>Catat transaksi</span></div>
    </a>
    <a href="{{ route('laporan.index') }}" class="quick-action-btn">
        <div class="qa-icon" style="background:#d1fae5;color:#059669;"><i class="fa-solid fa-chart-simple"></i></div>
        <div><strong>Lihat Laporan</strong><span>Ringkasan & export</span></div>
    </a>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-top">
            <div class="stat-icon" style="background: #dbeafe; color: #1d4ed8;"><i class="fa-solid fa-book-open"></i></div>
            <div>
                <h2>{{ $jumlahBuku }}</h2>
                <p>Jumlah Buku</p>
            </div>
        </div>
        <div class="stat-progress"><div class="stat-progress-bar" style="width:{{ $pctBuku }}%;background:#1d4ed8;"></div></div>
        <small><i class="fa-solid {{ $trenBukuArah === 'up' ? 'fa-arrow-up text-success' : ($trenBukuArah === 'down' ? 'fa-arrow-down text-danger' : 'fa-minus text-muted') }}"></i> {{ $trenBukuPct }}% dari bulan lalu</small>
    </div>
    <div class="stat-card">
        <div class="stat-card-top">
            <div class="stat-icon" style="background: #fef3c7; color: #d97706;"><i class="fa-solid fa-users"></i></div>
            <div>
                <h2>{{ $jumlahAnggota }}</h2>
                <p>Jumlah Anggota</p>
            </div>
        </div>
        <div class="stat-progress"><div class="stat-progress-bar" style="width:{{ $pctAnggota }}%;background:#d97706;"></div></div>
        <small><i class="fa-solid {{ $trenAnggotaArah === 'up' ? 'fa-arrow-up text-success' : ($trenAnggotaArah === 'down' ? 'fa-arrow-down text-danger' : 'fa-minus text-muted') }}"></i> {{ $trenAnggotaPct }}% dari bulan lalu</small>
    </div>
    <div class="stat-card">
        <div class="stat-card-top">
            <div class="stat-icon" style="background: #ede9fe; color: #7c3aed;"><i class="fa-solid fa-right-left"></i></div>
            <div>
                <h2>{{ $jumlahBukuDipinjam }}</h2>
                <p>Buku Sedang Dipinjam</p>
            </div>
        </div>
        <div class="stat-progress"><div class="stat-progress-bar" style="width:{{ $pctDipinjam }}%;background:#7c3aed;"></div></div>
        <small><i class="fa-solid {{ $trenPinjamArah === 'up' ? 'fa-arrow-up text-success' : ($trenPinjamArah === 'down' ? 'fa-arrow-down text-danger' : 'fa-minus text-muted') }}"></i> {{ $trenPinjamPct }}% dari bulan lalu</small>
    </div>
    <div class="stat-card">
        <div class="stat-card-top">
            <div class="stat-icon" style="background: #d1fae5; color: #059669;"><i class="fa-solid fa-circle-check"></i></div>
            <div>
                <h2>{{ $jumlahBukuTersedia }}</h2>
                <p>Stok Buku Tersedia</p>
            </div>
        </div>
        <div class="stat-progress"><div class="stat-progress-bar" style="width:{{ $pctTersedia }}%;background:#059669;"></div></div>
        <small class="text-muted">{{ $pctTersedia }}% dari koleksi tersedia</small>
    </div>
</div>

@if ($bukuStokHabis->count() > 0)
<div class="alert" style="background: var(--red-100); color: #b91c1c;">
    <i class="fa-solid fa-triangle-exclamation mr-1"></i>
    <strong>Stok habis:</strong> {{ $bukuStokHabis->pluck('judul')->implode(', ') }}
    — <a href="{{ route('buku.index') }}" class="text-danger" style="text-decoration: underline;">kelola stok buku</a>
</div>
@endif

<div class="row">
    <div class="col-lg-7 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="mb-3">Grafik Peminjaman 6 Bulan Terakhir</h6>
                <div id="chartPeminjaman"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-5 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="mb-3">Kalender</h6>
                <div class="mini-calendar" id="miniCalendar"></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-5 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="mb-3">Buku Paling Sering Dipinjam</h6>
                @php
                    $warnaBadge = ['badge-gold','badge-info','badge-danger','badge-success','badge-warning'];
                @endphp
                @forelse ($bukuTerpopuler as $i => $item)
                    <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid var(--border-color); gap:10px;">
                        <div class="d-flex align-items-center" style="gap:10px; min-width:0;">
                            @if ($item->buku && $item->buku->cover)
                                <img src="{{ asset('storage/' . $item->buku->cover) }}" style="width:34px;height:44px;object-fit:cover;border-radius:6px;flex-shrink:0;">
                            @else
                                <div style="width:34px;height:44px;background:var(--blue-50);border-radius:6px;flex-shrink:0;display:flex;align-items:center;justify-content:center;color:var(--slate-400);">
                                    <i class="fa-solid fa-book" style="font-size:12px;"></i>
                                </div>
                            @endif
                            <div style="min-width:0;">
                                <div class="text-truncate" style="font-size:13.5px; font-weight:500;">{{ $item->buku->judul ?? '-' }}</div>
                                <small class="text-muted">{{ $item->total }} kali dipinjam</small>
                            </div>
                        </div>
                        <span class="badge {{ $warnaBadge[$i % count($warnaBadge)] }}">#{{ $i + 1 }}</span>
                    </div>
                @empty
                    <p class="text-muted mb-0">Belum ada data peminjaman.</p>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-7 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="mb-3">Recent Activity Timeline</h6>
                <div class="timeline">
                    @forelse ($aktivitas as $a)
                        @php
                            $warnaPeta = [
                                'blue'   => ['bg' => '#dbeafe', 'fg' => '#1d4ed8'],
                                'purple' => ['bg' => '#ede9fe', 'fg' => '#7c3aed'],
                                'amber'  => ['bg' => '#fef3c7', 'fg' => '#d97706'],
                                'green'  => ['bg' => '#d1fae5', 'fg' => '#059669'],
                            ];
                            $warnaAktif = $warnaPeta[$a['color']] ?? $warnaPeta['blue'];
                        @endphp
                        <div class="timeline-item">
                            <div class="timeline-dot" style="background:{{ $warnaAktif['bg'] }};color:{{ $warnaAktif['fg'] }};"><i class="fa-solid {{ $a['icon'] }}"></i></div>
                            <div class="timeline-text">{!! $a['text'] !!}</div>
                            <div class="timeline-time">{{ $a['waktu']->diffForHumans() }}</div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Belum ada aktivitas.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/apexcharts/apexcharts.min.js') }}"></script>
<script>
    // ===== ApexCharts grafik peminjaman =====
    const isDark = document.documentElement.classList.contains('dark');
    const chartOptions = {
        chart: { type: 'area', height: 260, toolbar: { show: false }, fontFamily: 'Inter, sans-serif' },
        series: [{ name: 'Peminjaman', data: @json($dataPeminjaman) }],
        xaxis: { categories: @json($labelBulan), labels: { style: { colors: isDark ? '#93a0bd' : '#64748b' } } },
        yaxis: { labels: { style: { colors: isDark ? '#93a0bd' : '#64748b' } } },
        colors: ['#1e4f9a'],
        stroke: { curve: 'smooth', width: 3 },
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.35, opacityTo: 0.02, stops: [0, 90, 100] } },
        dataLabels: { enabled: false },
        grid: { borderColor: isDark ? '#263352' : '#eef1f6' },
        tooltip: { theme: isDark ? 'dark' : 'light' },
    };
    new ApexCharts(document.querySelector("#chartPeminjaman"), chartOptions).render();

    // ===== Kalender mini =====
    function renderCalendar(container, date) {
        const year = date.getFullYear(), month = date.getMonth();
        const first = new Date(year, month, 1);
        const startDay = first.getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        const today = new Date();

        let html = `<div class="mini-calendar-head">
            <button type="button" class="mini-calendar-nav" data-dir="-1"><i class="fa-solid fa-chevron-left"></i></button>
            <strong>${monthNames[month]} ${year}</strong>
            <button type="button" class="mini-calendar-nav" data-dir="1"><i class="fa-solid fa-chevron-right"></i></button>
        </div><div class="mini-calendar-grid">`;
        ['Min','Sen','Sel','Rab','Kam','Jum','Sab'].forEach(d => html += `<div class="dow">${d}</div>`);
        for (let i = 0; i < startDay; i++) html += `<div class="day muted"></div>`;
        for (let d = 1; d <= daysInMonth; d++) {
            const isToday = d === today.getDate() && month === today.getMonth() && year === today.getFullYear();
            html += `<div class="day ${isToday ? 'today' : ''}">${d}</div>`;
        }
        html += `</div>`;
        container.innerHTML = html;

        container.querySelectorAll('.mini-calendar-nav').forEach(btn => {
            btn.addEventListener('click', () => {
                const dir = parseInt(btn.dataset.dir);
                renderCalendar(container, new Date(year, month + dir, 1));
            });
        });
    }
    renderCalendar(document.getElementById('miniCalendar'), new Date());
</script>
@endpush
