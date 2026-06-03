@extends('layouts.admin')
@section('title', 'Laporan Rekapitulasi Kinerja per Komisi')
@section('content')
<div class="card" style="margin-bottom: 1rem;">
    <form method="GET" style="display: flex; gap: 0.75rem; align-items: end; flex-wrap: wrap;">
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Periode</label><input type="month" name="periode" value="{{ $periode }}" class="form-input"></div>
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Komisi</label><select name="komisi" class="form-select"><option value="">Semua</option>@foreach($komisiList as $k)<option value="{{ $k->id }}" {{ $komisi==$k->id?'selected':'' }}>{{ $k->nama }}</option>@endforeach</select></div>
        <button class="btn btn-primary btn-sm" style="height: 38px;">🔍 Filter</button>
        <a href="{{ route('laporan.kinerja-komisi', array_merge(request()->all(), ['export'=>'pdf'])) }}" class="btn btn-danger btn-sm" style="height: 38px;">📄 PDF</a>
        <a href="{{ route('laporan.kinerja-komisi', array_merge(request()->all(), ['export'=>'excel'])) }}" class="btn btn-success btn-sm" style="height: 38px;">🟢 Excel</a>
    </form>
</div>
<div class="card"><h3 class="card-title">📊 Perbandingan Kinerja Antar Komisi</h3><div id="chartKinerja" style="height: 320px;"></div></div>
<div class="card" style="margin-top: 1rem;">
    <h3 class="card-title" style="margin-bottom: 0.75rem;">📋 Rekap Kinerja</h3>
    <table><thead><tr><th>Komisi</th><th style="text-align:center;">Anggota</th><th style="text-align:center;">Rat. Kehadiran</th><th style="text-align:center;">Total Kegiatan</th><th style="text-align:center;">Total Pengaduan</th><th style="text-align:center;">Rat. Skor Kinerja</th><th>Grade</th></tr></thead>
    <tbody>@foreach($data as $d)
    @php $grade = match(true) { $d['rata_skor'] >= 80 => ['A','badge-green'], $d['rata_skor'] >= 60 => ['B','badge-blue'], $d['rata_skor'] >= 40 => ['C','badge-yellow'], default => ['D','badge-red'] }; @endphp
    <tr>
        <td style="font-weight:600;">{{ $d['komisi'] }}</td><td style="text-align:center;">{{ $d['jumlah_anggota'] }}</td>
        <td style="text-align:center;">{{ $d['rata_kehadiran'] }}%</td><td style="text-align:center;">{{ $d['total_kegiatan'] }}</td>
        <td style="text-align:center;">{{ $d['total_pengaduan'] }}</td><td style="text-align:center;font-weight:800;">{{ $d['rata_skor'] }}</td>
        <td><span class="badge {{ $grade[1] }}">{{ $grade[0] }}</span></td></tr>@endforeach</tbody></table>
</div>
@endsection
@section('scripts')
<script>
new ApexCharts(document.querySelector("#chartKinerja"), {
    chart: { type: 'radar', height: 320, fontFamily: 'Inter' },
    series: [{ name: 'Kehadiran %', data: @json(collect($data)->pluck('rata_kehadiran')) }, { name: 'Skor Kinerja', data: @json(collect($data)->pluck('rata_skor')) }],
    xaxis: { categories: @json(collect($data)->pluck('komisi')) }, colors: ['#2563eb', '#22c55e'],
}).render();
</script>
@endsection
