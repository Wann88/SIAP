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
        <div class="card-header" style="flex-wrap: wrap; gap: 0.75rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 1rem; margin-bottom: 1.25rem;">
            <h3 class="card-title">🗺️ Peta Interaktif & Sebaran Pengaduan per Kecamatan</h3>
            <div style="display:flex; gap: 1rem; align-items: center; font-size: 0.75rem;">
                <span style="display:flex; align-items:center; gap: 0.3rem;"><span style="width:12px; height:12px; border-radius:50%; background:#22c55e; display:inline-block;"></span> Rendah</span>
                <span style="display:flex; align-items:center; gap: 0.3rem;"><span style="width:12px; height:12px; border-radius:50%; background:#f59e0b; display:inline-block;"></span> Sedang</span>
                <span style="display:flex; align-items:center; gap: 0.3rem;"><span style="width:12px; height:12px; border-radius:50%; background:#ef4444; display:inline-block;"></span> Tinggi</span>
            </div>
        </div>

        <!-- Category Filters Above Map -->
        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 1.25rem;">
            <button onclick="filterMap('All')" class="map-filter-btn active" data-category="All">🌐 Semua</button>
            <button onclick="filterMap('Infrastruktur')" class="map-filter-btn" data-category="Infrastruktur">🏗️ Infrastruktur</button>
            <button onclick="filterMap('Kesehatan')" class="map-filter-btn" data-category="Kesehatan">🏥 Kesehatan</button>
            <button onclick="filterMap('Pendidikan')" class="map-filter-btn" data-category="Pendidikan">🎓 Pendidikan</button>
            <button onclick="filterMap('Ekonomi')" class="map-filter-btn" data-category="Ekonomi">🛍️ Ekonomi</button>
            <button onclick="filterMap('Keamanan')" class="map-filter-btn" data-category="Keamanan">🛡️ Keamanan</button>
            <button onclick="filterMap('Pelayanan Publik')" class="map-filter-btn" data-category="Pelayanan Publik">💼 Pelayanan Publik</button>
        </div>

        <div class="map-dashboard-grid">
            <!-- Left Side: Leaflet Map -->
            <div id="petaKecamatan" style="height: 480px; border-radius: 12px; overflow: hidden; z-index: 1; border: 1px solid #e2e8f0;"></div>
            
            <!-- Right Side: Kecamatan Detail Panel -->
            <div id="kecamatanDetailPanel" style="background: #f8fafc; border-radius: 12px; padding: 1.5rem; border: 1px solid #e2e8f0; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; color: #64748b; transition: all 0.3s; height: 480px; overflow-y: auto;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">📍</div>
                <h4 style="font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">Pilih Kecamatan</h4>
                <p style="font-size: 0.85rem; line-height: 1.5; max-width: 280px;">Klik salah satu penanda (marker) kecamatan di peta untuk melihat statistik dan laporan terbaru di wilayah tersebut.</p>
            </div>
        </div>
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

    /* ===== MAP INTERACTIVE DASHBOARD STYLES ===== */
    .map-filter-btn {
        padding: 0.45rem 1rem;
        border: 2px solid #e2e8f0;
        background: white;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 700;
        color: #64748b;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 0.3rem;
        font-family: inherit;
    }
    .map-filter-btn:hover {
        border-color: #2563eb;
        color: #2563eb;
        background: #eff6ff;
    }
    .map-filter-btn.active {
        background: #2563eb;
        border-color: #2563eb;
        color: white;
        box-shadow: 0 4px 10px rgba(37,99,235,0.25);
    }
    .map-dashboard-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1.5rem;
        min-height: 480px;
    }
    @media (max-width: 992px) {
        .map-dashboard-grid {
            grid-template-columns: 1fr !important;
            min-height: auto;
        }
        #petaKecamatan, #kecamatanDetailPanel {
            height: 400px !important;
        }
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

    // ===== PETA LEAFLET INTERAKTIF — Sebaran Pengaduan per Kecamatan =====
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
        zoom: 12.5,
        scrollWheelZoom: true,
        zoomControl: true,
    });

    // Gunakan CartoDB Voyager yang bersih dan modern
    L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
        maxZoom: 18,
    }).addTo(map);

    const markerGroup = L.layerGroup().addTo(map);

    function renderMarkers(category = 'All') {
        markerGroup.clearLayers();

        // Cari nilai maksimum untuk perbandingan rasio ukuran/warna
        let maxVal = 1;
        petaData.forEach(item => {
            const val = category === 'All' ? item.total : (item.category_counts[category] || 0);
            if (val > maxVal) maxVal = val;
        });

        petaData.forEach(item => {
            const coords = kecamatanCoords[item.kecamatan];
            if (!coords) return;

            const val = category === 'All' ? item.total : (item.category_counts[category] || 0);
            if (val === 0) return; // Sembunyikan kecamatan jika tidak ada laporan pada kategori terpilih

            // Tentukan warna marker berdasarkan jumlah pengaduan
            let color, fillColor;
            const ratio = val / maxVal;
            if (ratio > 0.6) {
                color = '#dc2626'; fillColor = '#ef4444'; // Tinggi
            } else if (ratio > 0.3) {
                color = '#d97706'; fillColor = '#f59e0b'; // Sedang
            } else {
                color = '#16a34a'; fillColor = '#22c55e'; // Rendah
            }

            // Hitung ukuran radius lingkaran secara dinamis
            const radius = Math.max(12, Math.min(val * 4, 30));

            const circle = L.circleMarker(coords, {
                radius: radius,
                color: color,
                fillColor: fillColor,
                fillOpacity: 0.65,
                weight: 2.5,
            });

            // Tampilkan tooltip saat kursor hover di atas penanda
            circle.bindTooltip(`
                <div style="font-family: 'Inter', sans-serif; font-size: 0.8rem; padding: 0.2rem 0.4rem;">
                    <strong>${item.kecamatan}</strong><br>
                    ${category === 'All' ? '' : '<span style="color: #2563eb; font-weight: 700;">' + category + '</span>: '}
                    <strong>${val} Laporan</strong>
                </div>
            `, { direction: 'top', offset: [0, -5], opacity: 0.9 });

            // Event saat marker diklik
            circle.on('click', function () {
                showKecamatanDetail(item);
                map.setView(coords, 13);
            });

            circle.addTo(markerGroup);
        });
    }

    function showKecamatanDetail(item) {
        const panel = document.getElementById('kecamatanDetailPanel');
        panel.style.textAlign = 'left';
        panel.style.alignItems = 'flex-start';
        panel.style.justifyContent = 'flex-start';
        panel.style.color = '#1e293b';

        // 1. Status Breakdown
        let statusHtml = '';
        const statuses = ['Diterima', 'Diverifikasi', 'Didisposisi', 'Diproses', 'Selesai', 'Ditolak'];
        const statusColors = {
            'Diterima': 'badge-blue',
            'Diverifikasi': 'badge-yellow',
            'Didisposisi': 'badge-purple',
            'Diproses': 'badge-orange',
            'Selesai': 'badge-green',
            'Ditolak': 'badge-red'
        };

        statuses.forEach(status => {
            const count = item.status_counts[status] || 0;
            if (count > 0) {
                statusHtml += `
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.4rem; font-size: 0.85rem;">
                        <span class="badge ${statusColors[status]}">${status}</span>
                        <strong style="color: #475569;">${count}</strong>
                    </div>
                `;
            }
        });

        // 2. Category Breakdown (Progress Bars)
        let categoryHtml = '';
        const sortedCats = Object.keys(item.category_counts).sort((a, b) => item.category_counts[b] - item.category_counts[a]);
        sortedCats.forEach(cat => {
            const count = item.category_counts[cat];
            const pct = Math.round((count / item.total) * 100);
            categoryHtml += `
                <div style="margin-bottom: 0.75rem;">
                    <div style="display: flex; justify-content: space-between; font-size: 0.8rem; margin-bottom: 0.25rem;">
                        <span style="font-weight: 600; color: #475569;">${cat}</span>
                        <span style="color: #64748b;">${count} (${pct}%)</span>
                    </div>
                    <div style="width: 100%; height: 6px; background: #e2e8f0; border-radius: 999px; overflow: hidden;">
                        <div style="width: ${pct}%; height: 100%; background: #2563eb; border-radius: 999px;"></div>
                    </div>
                </div>
            `;
        });

        // 3. Recent 3 Complaints
        let recentHtml = '';
        if (item.recent_complaints && item.recent_complaints.length > 0) {
            item.recent_complaints.forEach(c => {
                const badgeColor = statusColors[c.status] || 'badge-gray';
                recentHtml += `
                    <div style="padding: 0.75rem; background: white; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 0.5rem; box-shadow: 0 1px 2px rgba(0,0,0,0.02);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.25rem;">
                            <span style="font-size: 0.7rem; font-weight: 700; color: #94a3b8;">${c.ticket_number}</span>
                            <span class="badge ${badgeColor}" style="font-size: 0.65rem; padding: 0.1rem 0.5rem;">${c.status}</span>
                        </div>
                        <p style="font-size: 0.8rem; font-weight: 700; color: #1e293b; line-height: 1.4; margin-bottom: 0.25rem;">${c.judul}</p>
                        <span style="font-size: 0.7rem; color: #64748b;">${c.tanggal}</span>
                    </div>
                `;
            });
        } else {
            recentHtml = '<p style="font-size: 0.8rem; color: #64748b; font-style: italic;">Tidak ada laporan terbaru.</p>';
        }

        panel.innerHTML = `
            <div style="width: 100%;">
                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1.25rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 0.75rem;">
                    <span style="font-size: 1.5rem;">📍</span>
                    <div>
                        <h4 style="font-weight: 800; color: #1e293b; font-size: 1.05rem; line-height: 1.2;">${item.kecamatan}</h4>
                        <span style="font-size: 0.75rem; font-weight: 700; color: #2563eb;">Total: ${item.total} Pengaduan</span>
                    </div>
                </div>

                <div style="margin-bottom: 1.25rem;">
                    <h5 style="font-size: 0.75rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; margin-bottom: 0.5rem; letter-spacing: 0.05em;">Status Pengaduan</h5>
                    ${statusHtml}
                </div>

                <div style="margin-bottom: 1.25rem;">
                    <h5 style="font-size: 0.75rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; margin-bottom: 0.5rem; letter-spacing: 0.05em;">Distribusi Topik</h5>
                    ${categoryHtml}
                </div>

                <div>
                    <h5 style="font-size: 0.75rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; margin-bottom: 0.5rem; letter-spacing: 0.05em;">Laporan Terbaru</h5>
                    ${recentHtml}
                </div>
            </div>
        `;
    }

    function filterMap(category) {
        document.querySelectorAll('.map-filter-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        document.querySelector(`.map-filter-btn[data-category="${category}"]`).classList.add('active');

        renderMarkers(category);
    }

    // Render penanda pertama kali
    renderMarkers('All');
</script>
@endsection
