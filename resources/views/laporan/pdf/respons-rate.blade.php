@extends('laporan.layouts.pdf', ['title' => 'Laporan Respons Rate Pengaduan per Anggota', 'dari' => $dari, 'sampai' => $sampai])

@section('pdf_content')
<table>
    <thead>
        <tr>
            <th width="30">No</th>
            <th>Nama Anggota</th>
            <th>Komisi</th>
            <th class="text-center">Total Pengaduan</th>
            <th class="text-center">Ditindaklanjuti</th>
            <th class="text-center">Selesai</th>
            <th class="text-center">Respons Rate</th>
            <th class="text-center">Selesai Rate</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $idx => $d)
        <tr>
            <td class="text-center">{{ $idx + 1 }}</td>
            <td>{{ $d['nama'] }}</td>
            <td>{{ $d['komisi'] }}</td>
            <td class="text-center">{{ $d['total_pengaduan'] }}</td>
            <td class="text-center">{{ $d['ditindaklanjuti'] }}</td>
            <td class="text-center">{{ $d['selesai'] }}</td>
            <td class="text-center">{{ $d['respons_rate'] }}%</td>
            <td class="text-center">{{ $d['selesai_rate'] }}%</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
