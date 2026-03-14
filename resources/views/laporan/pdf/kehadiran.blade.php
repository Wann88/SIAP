@extends('laporan.layouts.pdf', ['title' => 'Laporan Kehadiran Rapat per Anggota', 'dari' => $dari, 'sampai' => $sampai])

@section('pdf_content')
<table>
    <thead>
        <tr>
            <th width="30">No</th>
            <th>Nama Anggota</th>
            <th>Komisi</th>
            <th class="text-center">Total Rapat</th>
            <th class="text-center">Hadir</th>
            <th class="text-center">Izin</th>
            <th class="text-center">Tanpa Ket.</th>
            <th class="text-center">Persentase</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $idx => $d)
        <tr>
            <td class="text-center">{{ $idx + 1 }}</td>
            <td>{{ $d['nama'] }}</td>
            <td>{{ $d['komisi'] }}</td>
            <td class="text-center">{{ $d['total'] }}</td>
            <td class="text-center">{{ $d['hadir'] }}</td>
            <td class="text-center">{{ $d['izin'] }}</td>
            <td class="text-center">{{ $d['tidak_hadir'] }}</td>
            <td class="text-center">{{ $d['persen'] }}%</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
