@extends('layouts.guest')
@section('title', 'Beranda')

@section('content')
{{-- HERO SECTION --}}
<div style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 50%, #7c3aed 100%); padding: 4rem 1.5rem; color: white; text-align: center;">
    <div style="max-width: 800px; margin: 0 auto;">
        <h2 style="font-size: 2.5rem; font-weight: 900; margin-bottom: 1rem; letter-spacing: -1px;">Suara Anda, Perubahan Kota</h2>
        <p style="font-size: 1.1rem; opacity: 0.9; margin-bottom: 2rem;">Sistem Aspirasi dan Pengaduan DPRD Kota Banjarmasin — menjembatani aspirasi masyarakat untuk kota yang lebih baik.</p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="{{ route('pengaduan.create') }}" class="btn btn-primary" style="background: white; color: #1e40af; padding: 0.85rem 2rem; font-size: 1rem; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">📝 Buat Pengaduan</a>
            <a href="{{ route('pengaduan.tracking') }}" class="btn btn-outline" style="border-color: rgba(255,255,255,0.4); color: white; padding: 0.85rem 2rem; font-size: 1rem;">🔍 Cek Status Pengaduan</a>
        </div>
    </div>
</div>

<div class="container">
    {{-- STATISTIK --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">📨</div>
            <div class="stat-info">
                <h3 data-countup="{{ $totalPengaduan }}">0</h3>
                <p>Total Pengaduan Masuk</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">✅</div>
            <div class="stat-info">
                <h3 data-countup="{{ $pengaduanSelesai }}">0</h3>
                <p>Pengaduan Selesai</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple">📈</div>
            <div class="stat-info">
                <h3 data-countup="{{ $persenTindakLanjut }}" data-suffix="%">0</h3>
                <p>Tingkat Penyelesaian</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon yellow">🏷️</div>
            <div class="stat-info">
                <h3>{{ $topikTerbanyak->first()?->ai_kategori ?? '-' }}</h3>
                <p>Topik Terbanyak</p>
            </div>
        </div>
    </div>

    {{-- CHARTS + TOP ANGGOTA --}}
    <div class="grid-2">
        <div class="card">
            <div class="card-header" style="flex-wrap: wrap; gap: 0.75rem;">
                <h3 class="card-title">📊 Tren Pengaduan</h3>
                <div style="display: flex; gap: 0.4rem;" id="periodButtons">
                    <button onclick="filterChart(7)" class="period-btn active" data-period="7">7H</button>
                    <button onclick="filterChart(30)" class="period-btn" data-period="30">1B</button>
                    <button onclick="filterChart(90)" class="period-btn" data-period="90">3B</button>
                </div>
            </div>
            <div id="trenChart" style="height: 300px;"></div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">🏷️ Distribusi Topik Pengaduan</h3>
            </div>
            <div id="topikChart" style="height: 300px;"></div>
        </div>
    </div>

    {{-- TOP ANGGOTA --}}
    <div class="card" style="margin-top: 1.25rem;">
        <div class="card-header">
            <h3 class="card-title">🏆 Anggota DPRD — Skor Kinerja Tertinggi</h3>
            <a href="{{ route('profil-anggota.index') }}" class="btn btn-outline btn-sm">Lihat Semua →</a>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            @foreach($topAnggota as $a)
            <div class="card member-card" style="margin-bottom: 0;">
                <div class="member-avatar">{{ strtoupper(substr($a->nama, 0, 1)) }}</div>
                <div class="member-name">{{ $a->nama }}</div>
                <div class="member-detail">{{ $a->komisi?->nama ?? '-' }} · {{ $a->fraksi }}</div>
                <div class="member-score">⭐ {{ number_format($a->skorKinerjaTerbaru?->skor_total ?? 0, 1) }}</div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- BERITA TERBARU --}}
    @if($beritaTerbaru->count() > 0)
    <div class="card" style="margin-top: 1.25rem;">
        <div class="card-header">
            <h3 class="card-title">📰 Berita & Pengumuman Terbaru</h3>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1rem;">
            @foreach($beritaTerbaru as $berita)
            <div style="padding: 1rem; border: 1px solid #e2e8f0; border-radius: 12px;">
                <span class="badge badge-blue">{{ $berita->kategori }}</span>
                <h4 style="font-size: 1rem; font-weight: 700; margin: 0.5rem 0 0.25rem;">{{ $berita->judul }}</h4>
                <p style="font-size: 0.8rem; color: #64748b;">{{ $berita->tanggal_publish?->format('d M Y') }}</p>
                <p style="font-size: 0.85rem; color: #475569; margin-top: 0.5rem;">{!! Str::limit(strip_tags($berita->isi), 120) !!}</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- STATUS BREAKDOWN --}}
    <div class="card" style="margin-top: 1.25rem;">
        <div class="card-header">
            <h3 class="card-title">📋 Pengaduan Berdasarkan Status</h3>
        </div>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            @php
                $statusColors = ['Diterima' => 'blue', 'Diverifikasi' => 'yellow', 'Didisposisi' => 'purple', 'Diproses' => 'orange', 'Selesai' => 'green', 'Ditolak' => 'red'];
            @endphp
            @foreach($statusColors as $status => $color)
            <div style="flex: 1; min-width: 140px; text-align: center; padding: 1rem; border-radius: 12px; background: var(--bg);"
                 @style(["--bg: " . match($color) { 'blue' => '#eff6ff', 'yellow' => '#fffbeb', 'purple' => '#faf5ff', 'orange' => '#fff7ed', 'green' => '#f0fdf4', 'red' => '#fef2f2', default => '#f8fafc' }])>
                <div style="font-size: 1.5rem; font-weight: 800; color: {{ match($color) { 'blue' => '#2563eb', 'yellow' => '#d97706', 'purple' => '#9333ea', 'orange' => '#ea580c', 'green' => '#16a34a', 'red' => '#dc2626', default => '#475569' } }};" data-countup="{{ $pengaduanPerStatus[$status] ?? 0 }}">0</div>
                <div style="font-size: 0.75rem; color: #64748b; margin-top: 0.25rem;">{{ $status }}</div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- PETA SEBARAN PENGADUAN --}}
    <div class="card" style="margin-top: 1.25rem;">
        <div class="card-header">
            <h3 class="card-title">🗺️ Peta Sebaran Pengaduan per Kecamatan</h3>
            <div style="display:flex; gap: 1rem; align-items: center; font-size: 0.75rem;">
                <span style="display:flex; align-items:center; gap: 0.3rem;"><span style="width:12px; height:12px; border-radius:50%; background:#22c55e; display:inline-block;"></span> Rendah</span>
                <span style="display:flex; align-items:center; gap: 0.3rem;"><span style="width:12px; height:12px; border-radius:50%; background:#f59e0b; display:inline-block;"></span> Sedang</span>
                <span style="display:flex; align-items:center; gap: 0.3rem;"><span style="width:12px; height:12px; border-radius:50%; background:#ef4444; display:inline-block;"></span> Tinggi</span>
            </div>
        </div>
        <div id="petaKecamatan" style="height: 420px; border-radius: 12px; overflow: hidden; z-index: 1;"></div>
    </div>
</div>

<style>
    .period-btn {
        padding: 0.35rem 0.85rem;
        border: 2px solid #e2e8f0;
        background: white;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 700;
        color: #64748b;
        cursor: pointer;
        transition: all 0.2s;
        font-family: inherit;
    }
    .period-btn:hover {
        border-color: #2563eb;
        color: #2563eb;
    }
    .period-btn.active {
        background: #2563eb;
        border-color: #2563eb;
        color: white;
    }
</style>
@endsection

@section('scripts')
<script>
    // All daily data from backend (90 days)
    const allTrenData = @json($trenHarian);
    let trenChart;

    function filterChart(days) {
        // Update button states
        document.querySelectorAll('.period-btn').forEach(b => b.classList.remove('active'));
        document.querySelector(`.period-btn[data-period="${days}"]`).classList.add('active');

        // Calculate cutoff date
        const now = new Date();
        const cutoff = new Date(now);
        cutoff.setDate(cutoff.getDate() - days);

        // Filter data
        const filtered = allTrenData.filter(item => new Date(item.tanggal) >= cutoff);

        // Fill in missing dates with 0
        const dateMap = {};
        filtered.forEach(item => { dateMap[item.tanggal] = item.total; });

        const labels = [];
        const values = [];
        for (let d = new Date(cutoff); d <= now; d.setDate(d.getDate() + 1)) {
            const key = d.toISOString().split('T')[0];
            const dayMonth = String(d.getDate()).padStart(2, '0') + '/' + String(d.getMonth() + 1).padStart(2, '0');
            labels.push(dayMonth);
            values.push(dateMap[key] || 0);
        }

        // Update chart
        trenChart.updateOptions({
            xaxis: { categories: labels },
        });
        trenChart.updateSeries([{ name: 'Pengaduan', data: values }]);
    }

    // Initialize trend chart
    trenChart = new ApexCharts(document.querySelector("#trenChart"), {
        chart: {
            type: 'area', height: 300, toolbar: { show: false }, fontFamily: 'Inter',
            animations: { enabled: true, easing: 'easeinout', speed: 600 },
        },
        series: [{ name: 'Pengaduan', data: [] }],
        xaxis: { categories: [], labels: { rotate: -45, style: { fontSize: '10px' } } },
        colors: ['#2563eb'],
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.45, opacityTo: 0.05, stops: [0, 90, 100] } },
        stroke: { curve: 'smooth', width: 3 },
        dataLabels: { enabled: false },
        grid: { borderColor: '#f1f5f9', strokeDashArray: 3 },
        tooltip: { y: { formatter: val => val + ' pengaduan' } },
        markers: { size: 0, hover: { size: 5 } },
    });
    trenChart.render();

    // Default: 7 hari
    filterChart(7);

    // Topik chart
    const topikData = @json($topikTerbanyak);
    new ApexCharts(document.querySelector("#topikChart"), {
        chart: { type: 'donut', height: 300, fontFamily: 'Inter' },
        series: topikData.map(t => t.total),
        labels: topikData.map(t => t.ai_kategori),
        colors: ['#2563eb', '#7c3aed', '#06b6d4', '#f59e0b', '#ef4444', '#22c55e', '#ec4899', '#64748b'],
        legend: { position: 'bottom', fontSize: '12px' },
        dataLabels: { enabled: true, style: { fontSize: '12px' }},
        plotOptions: { pie: { donut: { size: '55%' }}},
    }).render();

    // ===== PETA LEAFLET — Sebaran Pengaduan per Kecamatan =====
    const petaData = @json($pengaduanPerKecamatan);

    // Koordinat pusat tiap kecamatan di Banjarmasin
    const kecamatanCoords = {
        'Banjarmasin Utara':  [-3.2850, 114.5950],
        'Banjarmasin Selatan': [-3.3350, 114.5900],
        'Banjarmasin Timur':  [-3.3150, 114.6150],
        'Banjarmasin Barat':  [-3.3200, 114.5650],
        'Banjarmasin Tengah': [-3.3170, 114.5900],
    };

    const map = L.map('petaKecamatan', {
        center: [-3.3167, 114.5900],
        zoom: 13,
        scrollWheelZoom: true,
        zoomControl: true,
    });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 18,
    }).addTo(map);

    // Hitung max untuk skala warna
    const maxTotal = Math.max(...petaData.map(d => d.total), 1);

    petaData.forEach(item => {
        const coords = kecamatanCoords[item.kecamatan];
        if (!coords) return;

        // Warna berdasarkan intensitas
        let color, fillColor;
        const ratio = item.total / maxTotal;
        if (ratio > 0.6) {
            color = '#dc2626'; fillColor = '#ef4444';
        } else if (ratio > 0.3) {
            color = '#d97706'; fillColor = '#f59e0b';
        } else {
            color = '#16a34a'; fillColor = '#22c55e';
        }

        // Radius proporsional
        const radius = Math.max(400, Math.min(item.total * 80, 1200));

        const circle = L.circleMarker(coords, {
            radius: Math.max(12, Math.min(item.total * 3, 35)),
            color: color,
            fillColor: fillColor,
            fillOpacity: 0.65,
            weight: 2.5,
        }).addTo(map);

        circle.bindPopup(`
            <div style="font-family: Inter, sans-serif; min-width: 180px;">
                <div style="font-size: 0.95rem; font-weight: 800; color: #1e293b; margin-bottom: 0.5rem;">
                    📍 ${item.kecamatan}
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                    <div style="width: 36px; height: 36px; border-radius: 8px; background: ${fillColor}20; display: flex; align-items: center; justify-content: center;">
                        <span style="font-size: 1.1rem; font-weight: 900; color: ${color};">${item.total}</span>
                    </div>
                    <span style="font-size: 0.8rem; color: #64748b;">Total Pengaduan</span>
                </div>
            </div>
        `, { className: 'leaflet-popup-custom' });
    });
</script>
@endsection
