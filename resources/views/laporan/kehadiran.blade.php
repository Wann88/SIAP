@extends('layouts.admin')
@section('title', 'Laporan Kehadiran Rapat per Anggota')
@section('content')
<div class="card" style="margin-bottom: 1rem;">
    <form method="GET" style="display: flex; gap: 0.75rem; align-items: end; flex-wrap: wrap;">
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Dari</label><input type="date" name="dari" value="{{ $dari }}" class="form-input"></div>
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Sampai</label><input type="date" name="sampai" value="{{ $sampai }}" class="form-input"></div>
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Komisi</label><select name="komisi" class="form-select"><option value="">Semua</option>@foreach($komisiList as $k)<option value="{{ $k->id }}" {{ $komisi==$k->id?'selected':'' }}>{{ $k->nama }}</option>@endforeach</select></div>
        <button class="btn btn-primary btn-sm" style="height: 38px;">🔍 Filter</button>
        <a href="{{ route('laporan.kehadiran', array_merge(request()->all(), ['export'=>'pdf'])) }}" class="btn btn-danger btn-sm" style="height: 38px;">📄 PDF</a>
        <a href="{{ route('laporan.kehadiran', array_merge(request()->all(), ['export'=>'excel'])) }}" class="btn btn-success btn-sm" style="height: 38px;">🟢 Excel</a>
    </form>
</div>
<div class="card"><h3 class="card-title">📊 Persentase Kehadiran</h3><div id="chartKehadiran" style="height: 300px;"></div></div>
<div class="card" style="margin-top: 1rem;">
    <h3 class="card-title" style="margin-bottom: 0.75rem;">📋 Rekap Kehadiran</h3>
    <table><thead><tr><th>No</th><th>Nama Anggota</th><th>Komisi</th><th style="text-align:center;">Total Rapat</th><th style="text-align:center;">Hadir</th><th style="text-align:center;">Izin</th><th style="text-align:center;">Tidak Hadir</th><th style="text-align:center;">%</th></tr></thead>
    <tbody>@foreach($data as $idx => $d)<tr>
        <td>{{ $idx + 1 }}</td><td style="font-weight:600;">{{ $d['nama'] }}</td><td>{{ $d['komisi'] }}</td>
        <td style="text-align:center;">{{ $d['total'] }}</td><td style="text-align:center;color:#16a34a;font-weight:700;">{{ $d['hadir'] }}</td>
        <td style="text-align:center;color:#d97706;">{{ $d['izin'] }}</td><td style="text-align:center;color:#dc2626;">{{ $d['tidak_hadir'] }}</td>
        <td style="text-align:center;font-weight:800;">{{ $d['persen'] }}%</td></tr>@endforeach</tbody></table>
</div>
@endsection
@section('scripts')
<script>
new ApexCharts(document.querySelector("#chartKehadiran"), {
    chart: { type: 'bar', height: 300, toolbar: { show: false }, fontFamily: 'Inter' },
    series: [{ name: 'Hadir', data: @json(collect($data)->pluck('hadir')) }, { name: 'Izin', data: @json(collect($data)->pluck('izin')) }, { name: 'Tidak Hadir', data: @json(collect($data)->pluck('tidak_hadir')) }],
    xaxis: { categories: @json(collect($data)->pluck('nama')) }, colors: ['#22c55e','#f59e0b','#ef4444'],
    plotOptions: { bar: { borderRadius: 4, columnWidth: '60%' }}, dataLabels: { enabled: false }, legend: { position: 'top' },
}).render();
</script>
@endsection
