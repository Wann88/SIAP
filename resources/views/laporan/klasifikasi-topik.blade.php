@extends('layouts.admin')
@section('title', 'Laporan Klasifikasi per Topik')
@section('content')
<div class="card" style="margin-bottom: 1rem;">
    <form method="GET" style="display: flex; gap: 0.75rem; align-items: end; flex-wrap: wrap;">
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Dari</label><input type="date" name="dari" value="{{ $dari }}" class="form-input"></div>
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Sampai</label><input type="date" name="sampai" value="{{ $sampai }}" class="form-input"></div>
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Komisi</label>
            <select name="komisi" class="form-select"><option value="">Semua</option>@foreach($komisiList as $k)<option value="{{ $k->id }}" {{ $komisi == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>@endforeach</select>
        </div>
        <button class="btn btn-primary btn-sm" style="height: 38px;">🔍 Filter</button>
        <a href="{{ route('laporan.klasifikasi-topik', array_merge(request()->all(), ['export' => 'pdf'])) }}" class="btn btn-danger btn-sm" style="height: 38px;">📄 PDF</a>
        <a href="{{ route('laporan.klasifikasi-topik', array_merge(request()->all(), ['export' => 'excel'])) }}" class="btn btn-success btn-sm" style="height: 38px;">🟢 Excel</a>
    </form>
</div>
<div class="grid-2">
    <div class="card"><h3 class="card-title">📊 Distribusi Topik</h3><div id="chartTopik" style="height: 300px;"></div></div>
    <div class="card"><h3 class="card-title">🎯 Rata-rata Akurasi per Topik</h3><div id="chartConf" style="height: 300px;"></div></div>
</div>
<div class="card" style="margin-top: 1rem;">
    <h3 class="card-title" style="margin-bottom: 0.75rem;">📋 Ringkasan per Topik</h3>
    <table><thead><tr><th>Kategori Topik</th><th style="text-align:center;">Jumlah</th><th style="text-align:center;">Rata-rata Akurasi</th><th>Persentase</th></tr></thead>
    <tbody>
        @foreach($perTopik as $topik => $info)
        <tr><td style="font-weight:600;">{{ $topik }}</td><td style="text-align:center;">{{ $info['count'] }}</td><td style="text-align:center;">{{ $info['avg_confidence'] }}%</td>
            <td><div style="background:#e2e8f0;border-radius:8px;overflow:hidden;height:20px;"><div style="background:#2563eb;height:100%;width:{{ $data->count() > 0 ? round($info['count']/$data->count()*100) : 0 }}%;border-radius:8px;"></div></div></td></tr>
        @endforeach
    </tbody></table>
</div>
@endsection
@section('scripts')
<script>
new ApexCharts(document.querySelector("#chartTopik"), {
    chart: { type: 'donut', height: 300, fontFamily: 'Inter' },
    series: @json(collect($perTopik)->pluck('count')->values()),
    labels: @json(collect($perTopik)->keys()),
    colors: ['#2563eb','#22c55e','#f59e0b','#ef4444','#a855f7','#06b6d4','#f97316','#ec4899','#64748b'],
}).render();
new ApexCharts(document.querySelector("#chartConf"), {
    chart: { type: 'bar', height: 300, toolbar: { show: false }, fontFamily: 'Inter' },
    series: [{ name: 'Akurasi %', data: @json(collect($perTopik)->pluck('avg_confidence')->values()) }],
    xaxis: { categories: @json(collect($perTopik)->keys()) },
    colors: ['#22c55e'], plotOptions: { bar: { borderRadius: 6, columnWidth: '55%' }}, dataLabels: { enabled: true, formatter: v => v + '%' },
}).render();
</script>
@endsection
