@extends('layouts.admin')
@section('title', 'Dashboard Staf')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">📨</div>
        <div class="stat-info"><h3 data-countup="{{ $today }}">0</h3><p>Pengaduan Hari Ini</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">📅</div>
        <div class="stat-info"><h3 data-countup="{{ $thisWeek }}">0</h3><p>Minggu Ini</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple">📊</div>
        <div class="stat-info"><h3 data-countup="{{ $thisMonth }}">0</h3><p>Bulan Ini</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red">🚨</div>
        <div class="stat-info"><h3 data-countup="{{ $darurat }}">0</h3><p>Darurat Belum Ditangani</p></div>
    </div>
</div>

@if($darurat > 0)
<div class="alert" style="background: #fee2e2; color: #991b1b; border: 1px solid #fecaca;">
    ⚠️ <strong>Perhatian!</strong> Ada {{ $darurat }} pengaduan dengan sentimen DARURAT yang belum ditangani.
    <a href="{{ route('staf.pengaduan.index', ['urgensi' => 'Darurat']) }}" style="margin-left: auto; color: #991b1b; font-weight: 700;">Lihat →</a>
</div>
@endif

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">📈 Tren Pengaduan Mingguan</h3>
        </div>
        <div id="trenChart" style="height: 250px;"></div>
    </div>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">📋 Pengaduan per Status</h3>
        </div>
        <div id="statusChart" style="height: 250px;"></div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">📨 Pengaduan Terbaru</h3>
        <a href="{{ route('staf.pengaduan.index') }}" class="btn btn-outline btn-sm">Lihat Semua →</a>
    </div>
    <div class="table-wrapper">
        <table>
            <thead><tr><th>Tiket</th><th>Pelapor</th><th>Judul</th><th>Kategori</th><th>Urgensi</th><th>Status</th><th>Tanggal</th><th></th></tr></thead>
            <tbody>
                @foreach($terbaru as $p)
                <tr>
                    <td><strong>{{ $p->ticket_number }}</strong></td>
                    <td>{{ $p->nama_pelapor }}</td>
                    <td>{{ Str::limit($p->judul, 30) }}</td>
                    <td>{{ $p->ai_kategori ?? '-' }}</td>
                    <td><span class="badge {{ match($p->ai_urgensi) { 'Darurat' => 'badge-red', 'Perlu Perhatian' => 'badge-yellow', default => 'badge-green' } }}">{{ $p->ai_urgensi }}</span></td>
                    <td><span class="badge {{ match($p->status) { 'Diterima' => 'badge-blue', 'Diverifikasi' => 'badge-yellow', 'Didisposisi' => 'badge-purple', 'Diproses' => 'badge-orange', 'Selesai' => 'badge-green', 'Ditolak' => 'badge-red', default => 'badge-gray' } }}">{{ $p->status }}</span></td>
                    <td>{{ $p->created_at->format('d/m/Y') }}</td>
                    <td><a href="{{ route('staf.pengaduan.show', $p->id) }}" class="btn btn-primary btn-sm">Detail</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const trenData = @json($trenMingguan);
    new ApexCharts(document.querySelector("#trenChart"), {
        chart: { type: 'bar', height: 250, toolbar: { show: false }, fontFamily: 'Inter' },
        series: [{ name: 'Pengaduan', data: trenData.map(t => t.total) }],
        xaxis: { categories: trenData.map(t => 'Minggu ' + t.minggu) },
        colors: ['#2563eb'],
        plotOptions: { bar: { borderRadius: 6, columnWidth: '50%' }},
        dataLabels: { enabled: false },
    }).render();

    const statusData = @json($perStatus);
    const statusLabels = Object.keys(statusData);
    const statusValues = Object.values(statusData);
    new ApexCharts(document.querySelector("#statusChart"), {
        chart: { type: 'donut', height: 250, fontFamily: 'Inter' },
        series: statusValues,
        labels: statusLabels,
        colors: ['#3b82f6', '#eab308', '#a855f7', '#f97316', '#22c55e', '#ef4444'],
        legend: { position: 'bottom', fontSize: '11px' },
    }).render();
</script>
@endsection
