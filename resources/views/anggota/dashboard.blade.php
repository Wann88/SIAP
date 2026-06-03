@extends('layouts.admin')
@section('title', 'Dashboard Anggota')

@section('content')
@if($anggota)
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon purple">⭐</div>
        <div class="stat-info">
            <h3 data-countup="{{ $skorTerbaru ? $skorTerbaru->skor_total : 0 }}" data-decimals="1" data-duration="2.5">0</h3>
            <p>Skor Kinerja Bulan Ini</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue">🏛️</div>
        <div class="stat-info">
            <h3 data-countup="{{ $skorTerbaru ? $skorTerbaru->kehadiran_persen : 0 }}" data-suffix="%">0</h3>
            <p>Kehadiran Rapat</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">📋</div>
        <div class="stat-info">
            <h3 data-countup="{{ $totalKegiatan }}">0</h3>
            <p>Kegiatan Bulan Ini</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow">📨</div>
        <div class="stat-info">
            <h3 data-countup="{{ $skorTerbaru ? $skorTerbaru->respons_rate : 0 }}" data-suffix="%">0</h3>
            <p>Respons Rate</p>
        </div>
    </div>
</div>

@if($skorTerbaru)
<div class="card">
    <h3 class="card-title" style="margin-bottom: 1rem;">📊 Breakdown Skor Kinerja</h3>
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;">
        <div style="text-align: center; padding: 1.5rem; background: #eff6ff; border-radius: 14px;">
            <div style="font-size: 2rem; font-weight: 800; color: #2563eb;" data-countup="{{ $skorTerbaru->kehadiran_persen }}" data-suffix="%">0</div>
            <div style="font-size: 0.8rem; color: #64748b; margin-top: 0.5rem;">Kehadiran</div>
            <div style="font-size: 1rem; font-weight: 700; color: #1e40af; margin-top: 0.25rem;">{{ number_format($skorTerbaru->kehadiran_persen * 0.4, 1) }} poin</div>
        </div>
        <div style="text-align: center; padding: 1.5rem; background: #f0fdf4; border-radius: 14px;">
            <div style="font-size: 2rem; font-weight: 800; color: #16a34a;" data-countup="{{ $skorTerbaru->kegiatan_count }}">0</div>
            <div style="font-size: 0.8rem; color: #64748b; margin-top: 0.5rem;">Kegiatan</div>
            <div style="font-size: 1rem; font-weight: 700; color: #15803d; margin-top: 0.25rem;">{{ number_format(min($skorTerbaru->kegiatan_count * 10, 100) * 0.3, 1) }} poin</div>
        </div>
        <div style="text-align: center; padding: 1.5rem; background: #faf5ff; border-radius: 14px;">
            <div style="font-size: 2rem; font-weight: 800; color: #9333ea;" data-countup="{{ $skorTerbaru->respons_rate }}" data-suffix="%">0</div>
            <div style="font-size: 0.8rem; color: #64748b; margin-top: 0.5rem;">Respons Rate</div>
            <div style="font-size: 1rem; font-weight: 700; color: #6b21a8; margin-top: 0.25rem;">{{ number_format($skorTerbaru->respons_rate * 0.3, 1) }} poin</div>
        </div>
    </div>
</div>
@endif

<div class="grid-2" style="margin-bottom: 1.5rem;">
    {{-- Chart 1: Topik Pengaduan --}}
    <div class="card" style="margin-bottom: 0; display: flex; flex-direction: column;">
        <h3 class="card-title" style="margin-bottom: 1rem;">📊 Distribusi Topik Pengaduan (Komisi)</h3>
        <div style="flex: 1; display: flex; align-items: center; justify-content: center; min-height: 320px;">
            @if($topikStats->isEmpty())
                <p style="color: #94a3b8; font-size: 0.9rem;">Belum ada data pengaduan masuk.</p>
            @else
                <div id="chart-topik" style="width: 100%;"></div>
            @endif
        </div>
    </div>

    {{-- Chart 2: Urgensi Pengaduan --}}
    <div class="card" style="margin-bottom: 0; display: flex; flex-direction: column;">
        <h3 class="card-title" style="margin-bottom: 1rem;">🚨 Tingkat Urgensi Pengaduan (Komisi)</h3>
        <div style="flex: 1; display: flex; align-items: center; justify-content: center; min-height: 320px;">
            @if($urgensiStats->isEmpty())
                <p style="color: #94a3b8; font-size: 0.9rem;">Belum ada data pengaduan masuk.</p>
            @else
                <div id="chart-urgensi" style="width: 100%;"></div>
            @endif
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">📨 Pengaduan Terbaru — {{ $anggota->komisi?->nama }}</h3>
    </div>
    <table>
        <thead><tr><th>Tiket</th><th>Judul</th><th>Kategori</th><th>Urgensi</th><th>Status</th><th>Tanggal</th></tr></thead>
        <tbody>
            @forelse($pengaduanKomisi as $p)
            <tr>
                <td style="color: #2563eb; font-weight: 600;">{{ $p->ticket_number }}</td>
                <td>{{ Str::limit($p->judul, 35) }}</td>
                <td>{{ $p->ai_kategori ?? '-' }}</td>
                <td><span class="badge {{ match($p->ai_urgensi) { 'Darurat' => 'badge-red', 'Perlu Perhatian' => 'badge-yellow', default => 'badge-green' } }}">{{ $p->ai_urgensi }}</span></td>
                <td><span class="badge {{ match($p->status) { 'Selesai' => 'badge-green', 'Ditolak' => 'badge-red', default => 'badge-blue' } }}">{{ $p->status }}</span></td>
                <td>{{ $p->created_at->format('d/m/Y') }}</td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align: center; color: #94a3b8; padding: 2rem;">Tidak ada pengaduan untuk komisi Anda.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endif
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. CHART TOPIK (Column Chart)
    @if(!$topikStats->isEmpty())
    (function() {
        const topikData = @json($topikStats);
        const topikLabels = topikData.map(item => item.topik);
        const topikValues = topikData.map(item => item.total);

        // Map warna sesuai topik (kategori)
        const topicColorsMap = {
            'Infrastruktur': '#3b82f6',     // Blue
            'Lingkungan': '#10b981',        // Green (Emerald)
            'Lingkungan Hidup': '#059669',  // Dark Green
            'Transportasi': '#f59e0b',      // Orange
            'Kesehatan': '#ec4899',         // Pink
            'Pendidikan': '#8b5cf6',        // Purple
            'Sosial': '#6366f1',            // Indigo
            'Sosial & Kesejahteraan': '#4f46e5', // Dark Indigo
            'Keamanan': '#ef4444',          // Red
            'Pelayanan Publik': '#6b7280',  // Slate Gray
            'Ekonomi': '#fbbf24',           // Amber/Gold
            'Lainnya': '#9ca3af'            // Gray
        };

        const topikColors = topikLabels.map(label => topicColorsMap[label] || '#9ca3af');

        const optionsTopik = {
            series: [{
                name: 'Jumlah Pengaduan',
                data: topikValues
            }],
            chart: {
                type: 'bar',
                height: 300,
                toolbar: { show: false }
            },
            plotOptions: {
                bar: {
                    borderRadius: 8,
                    columnWidth: '45%',
                    distributed: true,
                    dataLabels: {
                        position: 'top'
                    }
                }
            },
            colors: topikColors,
            dataLabels: {
                enabled: true,
                formatter: function (val) {
                    return val;
                },
                offsetY: -20,
                style: {
                    fontSize: '11px',
                    fontFamily: 'Inter, sans-serif',
                    fontWeight: 700,
                    colors: ["#475569"]
                }
            },
            legend: {
                show: false
            },
            grid: {
                borderColor: '#f1f5f9',
                strokeDashArray: 4,
                padding: { left: 10, right: 10 }
            },
            xaxis: {
                categories: topikLabels,
                labels: {
                    style: {
                        fontFamily: 'Inter, sans-serif',
                        fontSize: '11px',
                        fontWeight: 600,
                        colors: '#64748b'
                    }
                },
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: {
                labels: {
                    style: {
                        fontFamily: 'Inter, sans-serif',
                        fontSize: '11px',
                        colors: '#64748b'
                    }
                }
            },
            fill: {
                type: 'gradient',
                gradient: {
                    type: 'vertical',
                    shadeIntensity: 0.15,
                    opacityFrom: 0.85,
                    opacityTo: 0.95,
                    stops: [0, 100]
                }
            },
            tooltip: {
                theme: 'light',
                y: {
                    formatter: function (val) {
                        return val + " Pengaduan";
                    }
                }
            }
        };

        const chartTopik = new ApexCharts(document.querySelector("#chart-topik"), optionsTopik);
        chartTopik.render();
    })();
    @endif

    // 2. CHART URGENSI (Donut Chart)
    @if(!$urgensiStats->isEmpty())
    (function() {
        const urgensiData = @json($urgensiStats);
        const urgensiLabels = urgensiData.map(item => item.urgensi);
        const urgensiValues = urgensiData.map(item => item.total);

        // Map warna sesuai tingkat urgensi
        const urgensiColorsMap = {
            'Darurat': '#ef4444',          // Red
            'Perlu Perhatian': '#f59e0b',  // Yellow/Orange
            'Normal': '#10b981'            // Green
        };

        const urgensiColors = urgensiLabels.map(label => urgensiColorsMap[label] || '#3b82f6');

        const optionsUrgensi = {
            series: urgensiValues,
            labels: urgensiLabels,
            chart: {
                type: 'donut',
                height: 300
            },
            colors: urgensiColors,
            stroke: {
                show: true,
                width: 2,
                colors: ['#ffffff']
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: {
                            show: true,
                            total: {
                                show: true,
                                label: 'Total',
                                formatter: function (w) {
                                    return w.globals.seriesTotals.reduce((a, b) => a + b, 0) + ' Laporan';
                                },
                                style: {
                                    fontFamily: 'Inter, sans-serif',
                                    fontSize: '14px',
                                    fontWeight: 700,
                                    color: '#1e293b'
                                }
                            }
                        }
                    }
                }
            },
            legend: {
                position: 'bottom',
                fontFamily: 'Inter, sans-serif',
                fontSize: '12px',
                fontWeight: 500,
                labels: {
                    colors: '#475569'
                }
            },
            dataLabels: {
                enabled: true,
                formatter: function (val, opts) {
                    return opts.w.globals.series[opts.seriesIndex];
                },
                style: {
                    fontFamily: 'Inter, sans-serif',
                    fontSize: '12px',
                    fontWeight: 700
                }
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return val + " Pengaduan";
                    }
                }
            }
        };

        const chartUrgensi = new ApexCharts(document.querySelector("#chart-urgensi"), optionsUrgensi);
        chartUrgensi.render();
    })();
    @endif
});
</script>
@endsection
