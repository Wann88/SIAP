@extends('laporan.layouts.pdf', ['title' => 'Laporan Rekapitulasi Kinerja per Komisi', 'dari' => $periode, 'sampai' => $periode])

@section('pdf_content')
<table>
    <thead>
        <tr>
            <th width="30">No</th>
            <th>Komisi</th>
            <th class="text-center">Jml Anggota</th>
            <th class="text-center">Avg Kehadiran</th>
            <th class="text-center">Total Kegiatan</th>
            <th class="text-center">Total Pengaduan</th>
            <th class="text-center">Avg Skor Kinerja</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $idx => $d)
        <tr>
            <td class="text-center">{{ $idx + 1 }}</td>
            <td>{{ $d['komisi'] }}</td>
            <td class="text-center">{{ $d['jumlah_anggota'] }}</td>
            <td class="text-center">{{ $d['rata_kehadiran'] }}%</td>
            <td class="text-center">{{ $d['total_kegiatan'] }}</td>
            <td class="text-center">{{ $d['total_pengaduan'] }}</td>
            <td class="text-center">{{ $d['rata_skor'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
