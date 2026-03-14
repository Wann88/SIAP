@extends('layouts.admin')
@section('title', 'Laporan Respons Rate per Anggota')
@section('content')
<div class="card" style="margin-bottom: 1rem;">
    <form method="GET" style="display: flex; gap: 0.75rem; align-items: end; flex-wrap: wrap;">
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Dari</label><input type="date" name="dari" value="{{ $dari }}" class="form-input"></div>
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Sampai</label><input type="date" name="sampai" value="{{ $sampai }}" class="form-input"></div>
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Komisi</label><select name="komisi" class="form-select"><option value="">Semua</option>@foreach($komisiList as $k)<option value="{{ $k->id }}" {{ $komisi==$k->id?'selected':'' }}>{{ $k->nama }}</option>@endforeach</select></div>
        <button class="btn btn-primary btn-sm" style="height: 38px;">🔍 Filter</button>
        <a href="{{ route('laporan.respons-rate', array_merge(request()->all(), ['export'=>'pdf'])) }}" class="btn btn-danger btn-sm" style="height: 38px;">📄 PDF</a>
        <a href="{{ route('laporan.respons-rate', array_merge(request()->all(), ['export'=>'excel'])) }}" class="btn btn-success btn-sm" style="height: 38px;">🟢 Excel</a>
    </form>
</div>
<div class="card"><h3 class="card-title">📊 Respons Rate per Anggota</h3><div id="chartRespons" style="height: 300px;"></div></div>
<div class="card" style="margin-top: 1rem;">
    <h3 class="card-title" style="margin-bottom: 0.75rem;">📋 Detail Respons Rate</h3>
    <table><thead><tr><th>No</th><th>Nama Anggota</th><th>Komisi</th><th style="text-align:center;">Total Pengaduan</th><th style="text-align:center;">Ditindaklanjuti</th><th style="text-align:center;">Selesai</th><th style="text-align:center;">Respons Rate</th><th style="text-align:center;">Selesai Rate</th></tr></thead>
    <tbody>@foreach($data as $idx => $d)<tr>
        <td>{{ $idx+1 }}</td><td style="font-weight:600;">{{ $d['nama'] }}</td><td>{{ $d['komisi'] }}</td>
        <td style="text-align:center;">{{ $d['total_pengaduan'] }}</td><td style="text-align:center;">{{ $d['ditindaklanjuti'] }}</td>
        <td style="text-align:center;">{{ $d['selesai'] }}</td>
        <td style="text-align:center;font-weight:800;color:{{ $d['respons_rate']>=80?'#16a34a':($d['respons_rate']>=50?'#d97706':'#dc2626') }}">{{ $d['respons_rate'] }}%</td>
        <td style="text-align:center;">{{ $d['selesai_rate'] }}%</td></tr>@endforeach</tbody></table>
</div>
@endsection
@section('scripts')
<script>
new ApexCharts(document.querySelector("#chartRespons"), {
    chart: { type: 'bar', height: 300, toolbar: { show: false }, fontFamily: 'Inter' },
    series: [{ name: 'Respons Rate %', data: @json(collect($data)->pluck('respons_rate')) }, { name: 'Selesai Rate %', data: @json(collect($data)->pluck('selesai_rate')) }],
    xaxis: { categories: @json(collect($data)->pluck('nama')) }, colors: ['#2563eb', '#22c55e'],
    plotOptions: { bar: { borderRadius: 4, columnWidth: '55%' }}, dataLabels: { enabled: false }, legend: { position: 'top' },
}).render();
</script>
@endsection
