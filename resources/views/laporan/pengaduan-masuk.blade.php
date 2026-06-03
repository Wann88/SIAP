@extends('layouts.admin')
@section('title', 'Laporan Pengaduan Masuk per Periode')

@section('content')
<div class="card" style="margin-bottom: 1rem;">
    <form method="GET" style="display: flex; gap: 0.75rem; align-items: end; flex-wrap: wrap;">
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Dari</label><input type="date" name="dari" value="{{ $dari }}" class="form-input"></div>
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Sampai</label><input type="date" name="sampai" value="{{ $sampai }}" class="form-input"></div>
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Komisi</label>
            <select name="komisi" class="form-select"><option value="">Semua</option>@foreach($komisiList as $k)<option value="{{ $k->id }}" {{ $komisi == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>@endforeach</select>
        </div>
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Kecamatan</label>
            <select name="kecamatan" class="form-select"><option value="">Semua</option>@foreach($kecamatanList as $kc)<option value="{{ $kc }}" {{ $kecamatan == $kc ? 'selected' : '' }}>{{ $kc }}</option>@endforeach</select>
        </div>
        <button class="btn btn-primary btn-sm" style="height: 38px;">🔍 Filter</button>
        <a href="{{ route('laporan.pengaduan-masuk', array_merge(request()->all(), ['export' => 'pdf'])) }}" class="btn btn-danger btn-sm" style="height: 38px;">📄 PDF</a>
        <a href="{{ route('laporan.pengaduan-masuk', array_merge(request()->all(), ['export' => 'excel'])) }}" class="btn btn-success btn-sm" style="height: 38px;">🟢 Excel</a>
    </form>
</div>

<div class="stats-grid">
    <div class="stat-card"><div class="stat-icon blue">📊</div><div class="stat-info"><h3>{{ $data->count() }}</h3><p>Total Pengaduan</p></div></div>
    <div class="stat-card"><div class="stat-icon green">✅</div><div class="stat-info"><h3>{{ $data->where('status', 'Selesai')->count() }}</h3><p>Selesai</p></div></div>
    <div class="stat-card"><div class="stat-icon yellow">⏳</div><div class="stat-info"><h3>{{ $data->where('status', 'Diproses')->count() }}</h3><p>Diproses</p></div></div>
    <div class="stat-card"><div class="stat-icon red">🚨</div><div class="stat-info"><h3>{{ $data->where('ai_urgensi', 'Darurat')->count() }}</h3><p>Darurat</p></div></div>
</div>

<div class="grid-2">
    <div class="card"><h3 class="card-title">📈 Tren Harian</h3><div id="chartHarian" style="height: 260px;"></div></div>
    <div class="card"><h3 class="card-title">📊 Per Kategori</h3><div id="chartKategori" style="height: 260px;"></div></div>
</div>

<div class="card" style="margin-top: 1rem;">
    <h3 class="card-title" style="margin-bottom: 0.75rem;">📋 Data Pengaduan ({{ $data->count() }} data)</h3>
    <div class="table-wrapper">
        <table>
            <thead><tr><th>No</th><th>Tiket</th><th>Pelapor</th><th>Judul</th><th>Kategori Laporan</th><th>Urgensi</th><th>Status</th><th>Tanggal</th></tr></thead>
            <tbody>
                @foreach($data as $idx => $p)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td style="font-weight:600;">{{ $p->ticket_number }}</td>
                    <td>{{ $p->nama_pelapor }}</td>
                    <td>{{ Str::limit($p->judul, 40) }}</td>
                    <td><span class="badge badge-blue">{{ $p->ai_kategori ?? '-' }}</span></td>
                    <td><span class="badge {{ $p->ai_urgensi === 'Darurat' ? 'badge-red' : ($p->ai_urgensi === 'Perlu Perhatian' ? 'badge-yellow' : 'badge-green') }}">{{ $p->ai_urgensi ?? '-' }}</span></td>
                    <td><span class="badge {{ $p->status === 'Selesai' ? 'badge-green' : ($p->status === 'Diterima' ? 'badge-yellow' : 'badge-blue') }}">{{ $p->status }}</span></td>
                    <td>{{ $p->created_at->format('d/m/Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
new ApexCharts(document.querySelector("#chartHarian"), {
    chart: { type: 'area', height: 260, toolbar: { show: false }, fontFamily: 'Inter' },
    series: [{ name: 'Pengaduan', data: @json($perHari->values()) }],
    xaxis: { categories: @json($perHari->keys()->map(fn($d) => \Carbon\Carbon::parse($d)->format('d/m'))) },
    colors: ['#2563eb'], fill: { type: 'gradient' }, stroke: { curve: 'smooth', width: 2 },
    dataLabels: { enabled: false },
}).render();
new ApexCharts(document.querySelector("#chartKategori"), {
    chart: { type: 'pie', height: 260, fontFamily: 'Inter' },
    series: @json($perKategori->values()),
    labels: @json($perKategori->keys()),
    colors: ['#2563eb','#22c55e','#f59e0b','#ef4444','#a855f7','#06b6d4','#f97316','#ec4899','#64748b'],
}).render();
</script>
@endsection
