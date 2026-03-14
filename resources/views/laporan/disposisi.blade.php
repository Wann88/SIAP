@extends('layouts.admin')
@section('title', 'Laporan Disposisi per Komisi')
@section('content')
<div class="card" style="margin-bottom: 1rem;">
    <form method="GET" style="display: flex; gap: 0.75rem; align-items: end; flex-wrap: wrap;">
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Dari</label><input type="date" name="dari" value="{{ $dari }}" class="form-input"></div>
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Sampai</label><input type="date" name="sampai" value="{{ $sampai }}" class="form-input"></div>
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Komisi Asal</label><select name="komisi_asal" class="form-select"><option value="">Semua</option>@foreach($komisiList as $k)<option value="{{ $k->id }}" {{ $komisiAsal==$k->id?'selected':'' }}>{{ $k->nama }}</option>@endforeach</select></div>
        <div class="form-group" style="margin-bottom: 0;"><label class="form-label">Komisi Tujuan</label><select name="komisi_tujuan" class="form-select"><option value="">Semua</option>@foreach($komisiList as $k)<option value="{{ $k->id }}" {{ $komisiTujuan==$k->id?'selected':'' }}>{{ $k->nama }}</option>@endforeach</select></div>
        <button class="btn btn-primary btn-sm" style="height: 38px;">🔍 Filter</button>
        <a href="{{ route('laporan.disposisi', array_merge(request()->all(), ['export'=>'pdf'])) }}" class="btn btn-danger btn-sm" style="height: 38px;">📄 PDF</a>
        <a href="{{ route('laporan.disposisi', array_merge(request()->all(), ['export'=>'excel'])) }}" class="btn btn-success btn-sm" style="height: 38px;">🟢 Excel</a>
    </form>
</div>
<div class="grid-2">
    <div class="card"><h3 class="card-title">📊 Disposisi per Komisi Tujuan</h3><div id="chartDisposisi" style="height: 280px;"></div></div>
    <div class="card"><h3 class="card-title" style="margin-bottom: 0.75rem;">📋 Ringkasan</h3>
        <table><thead><tr><th>Komisi Tujuan</th><th style="text-align:center;">Jumlah</th></tr></thead>
        <tbody>@foreach($perKomisiTujuan as $nama => $cnt)<tr><td style="font-weight: 600;">{{ $nama }}</td><td style="text-align:center;">{{ $cnt }}</td></tr>@endforeach
        @if($perKomisiTujuan->isEmpty())<tr><td colspan="2" style="text-align:center;color:#94a3b8;">Tidak ada data</td></tr>@endif</tbody></table>
    </div>
</div>
<div class="card" style="margin-top: 1rem;">
    <h3 class="card-title" style="margin-bottom: 0.75rem;">📋 Detail Disposisi ({{ $data->count() }})</h3>
    <div class="table-wrapper"><table><thead><tr><th>Tiket</th><th>Komisi Asal</th><th>Komisi Tujuan</th><th>Alasan</th><th>Oleh</th><th>Tanggal</th></tr></thead>
    <tbody>@foreach($data as $d)<tr>
        <td style="font-weight:600;">{{ $d->pengaduan->ticket_number ?? '-' }}</td>
        <td>{{ $d->komisiAsal->nama ?? '-' }}</td><td>{{ $d->komisiTujuan->nama ?? '-' }}</td>
        <td>{{ Str::limit($d->alasan, 40) }}</td><td>{{ $d->user->name ?? '-' }}</td>
        <td>{{ $d->created_at->format('d/m/Y') }}</td></tr>@endforeach</tbody></table></div>
</div>
@endsection
@section('scripts')
<script>
new ApexCharts(document.querySelector("#chartDisposisi"), { chart: { type: 'bar', height: 280, toolbar: { show: false }, fontFamily: 'Inter' }, series: [{ name: 'Disposisi', data: @json($perKomisiTujuan->values()) }], xaxis: { categories: @json($perKomisiTujuan->keys()) }, colors: ['#a855f7'], plotOptions: { bar: { borderRadius: 6, horizontal: true } }, dataLabels: { enabled: true } }).render();
</script>
@endsection
