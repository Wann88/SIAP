@extends('layouts.admin')
@section('title', 'Evaluasi Kecerdasan Buatan (AI)')

@section('content')

{{-- Header --}}
<div style="margin-bottom: 1.5rem;">
    <h2 style="margin: 0; font-size: 1.3rem;">🤖 Evaluasi Kecerdasan Buatan (AI)</h2>
    <p style="color: #64748b; margin-top: 0.25rem; font-size: 0.9rem;">
        Halaman ini menunjukkan seberapa akurat sistem AI dalam mengelompokkan pengaduan secara otomatis.
    </p>
</div>

{{-- Status Koneksi --}}
<div class="card" style="margin-bottom: 1rem; padding: 0.85rem 1.25rem; display: flex; align-items: center; gap: 0.75rem; border-left: 4px solid {{ $isAvailable ? '#22c55e' : '#ef4444' }};">
    <span style="width: 10px; height: 10px; border-radius: 50%; display: inline-block; flex-shrink: 0; background: {{ $isAvailable ? '#22c55e' : '#ef4444' }};"></span>
    <span style="font-weight: 600; font-size: 0.9rem;">Status AI: {{ $isAvailable ? 'Aktif dan siap digunakan' : 'Tidak aktif' }}</span>
    @if(!$isAvailable)
        <span style="color: #94a3b8; font-size: 0.8rem;">(Jalankan Flask server terlebih dahulu)</span>
    @endif
</div>

@if($error)
<div style="background: #fef2f2; border: 1px solid #fecaca; padding: 1rem; border-radius: 8px; color: #dc2626; margin-bottom: 1rem; font-size: 0.9rem;">
    ⚠️ {{ $error }}
</div>
@endif

@if($evaluation)

{{-- Penjelasan singkat --}}
<div class="card" style="background: #eff6ff; border: 1px solid #bfdbfe; margin-bottom: 1.5rem;">
    <h3 style="font-size: 0.95rem; font-weight: 700; color: #1d4ed8; margin-bottom: 0.75rem;">💡 Halaman ini </h3>
    <p style="font-size: 0.85rem; color: #1e40af; line-height: 1.7; margin: 0;">
        Sistem AI dilatih menggunakan <strong>{{ $evaluation['total_data'] }} contoh pengaduan</strong> yang sudah diketahui kategorinya.
        Lalu sistem diuji sebanyak <strong>{{ $evaluation['cv_folds'] }} kali</strong> secara bergantian untuk memastikan hasilnya adil dan tidak menghafal.
        <br>Nilai yang ditampilkan adalah <strong>rata-rata dari semua pengujian</strong> tersebut.
        Semakin tinggi nilainya (mendekati 100%), semakin baik kemampuan AI mengenali pengaduan baru.
    </p>
</div>

{{-- Ringkasan 3 Model --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">

    @php
    $modelInfo = [
        'topik'    => ['icon' => '📁', 'judul' => 'Pengelompokan Topik',  'desc' => 'Menentukan topik pengaduan: Infrastruktur, Kesehatan, Keamanan, dll.',  'color' => '#2563eb', 'bg' => '#eff6ff', 'border' => '#bfdbfe'],
        'sentimen' => ['icon' => '😊', 'judul' => 'Analisis Perasaan',    'desc' => 'Membaca nada pengaduan: apakah bersifat Negatif, Netral, atau Positif.', 'color' => '#16a34a', 'bg' => '#f0fdf4', 'border' => '#bbf7d0'],
        'urgensi'  => ['icon' => '🚨', 'judul' => 'Tingkat Kepentingan',  'desc' => 'Menilai seberapa mendesak pengaduan: Normal, Perlu Perhatian, atau Darurat.', 'color' => '#dc2626', 'bg' => '#fef2f2', 'border' => '#fecaca'],
    ];
    @endphp

    @foreach($modelInfo as $key => $info)
    @php $m = $evaluation['models'][$key]; @endphp
    <div class="card" style="border-left: 4px solid {{ $info['color'] }}; padding: 1.25rem;">
        <div style="font-size: 1.5rem; margin-bottom: 0.5rem;">{{ $info['icon'] }}</div>
        <div style="font-weight: 700; font-size: 1rem; color: #1e293b; margin-bottom: 0.25rem;">{{ $info['judul'] }}</div>
        <div style="font-size: 0.78rem; color: #64748b; margin-bottom: 1rem; line-height: 1.5;">{{ $info['desc'] }}</div>

        {{-- Accuracy bar --}}
        <div style="margin-bottom: 0.4rem;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.3rem;">
                <span style="font-size: 0.78rem; font-weight: 600; color: #475569;">Tingkat Akurasi</span>
                <span style="font-size: 0.9rem; font-weight: 800; color: {{ $info['color'] }};">{{ $m['cv_accuracy_mean'] }}%</span>
            </div>
            <div style="background: #e2e8f0; border-radius: 9999px; height: 8px; overflow: hidden;">
                <div style="height: 100%; width: {{ $m['cv_accuracy_mean'] }}%; background: {{ $info['color'] }}; border-radius: 9999px; transition: width 1s ease;"></div>
            </div>
            <div style="font-size: 0.7rem; color: #94a3b8; margin-top: 0.25rem;">± {{ $m['cv_accuracy_std'] }}% variasi antar pengujian</div>
        </div>

        {{-- Kualitas badge --}}
        @php
        $kualitas = match(true) {
            $m['cv_accuracy_mean'] >= 90 => ['Sangat Baik', '#15803d', '#dcfce7'],
            $m['cv_accuracy_mean'] >= 75 => ['Baik',        '#1d4ed8', '#dbeafe'],
            $m['cv_accuracy_mean'] >= 60 => ['Cukup',       '#92400e', '#fef3c7'],
            default                      => ['Perlu Peningkatan', '#991b1b', '#fee2e2'],
        };
        @endphp
        <div style="margin-top: 0.75rem;">
            <span style="background: {{ $kualitas[2] }}; color: {{ $kualitas[1] }}; padding: 0.2rem 0.7rem; border-radius: 9999px; font-size: 0.72rem; font-weight: 700;">
                {{ $kualitas[0] }}
            </span>
        </div>
    </div>
    @endforeach
</div>

{{-- Detail per model (accordion/collapsible) --}}
@foreach($modelInfo as $key => $info)
@php $m = $evaluation['models'][$key]; @endphp
<div class="card" style="margin-bottom: 1rem;">
    <details>
        <summary style="cursor: pointer; display: flex; align-items: center; justify-content: space-between; list-style: none; user-select: none;">
            <div style="display: flex; align-items: center; gap: 0.6rem;">
                <span style="font-size: 1.1rem;">{{ $info['icon'] }}</span>
                <span style="font-weight: 700; font-size: 0.95rem;">Detail: {{ $info['judul'] }}</span>
            </div>
            <span style="font-size: 0.78rem; color: #94a3b8;">Klik untuk lihat detail ▼</span>
        </summary>

        <div style="margin-top: 1.25rem; padding-top: 1.25rem; border-top: 1px solid #f1f5f9;">

            {{-- Penjelasan metrik --}}
            <div style="background: #f8fafc; border-radius: 10px; padding: 1rem; margin-bottom: 1.25rem; font-size: 0.82rem; color: #475569; line-height: 1.7;">
                <strong>Cara membaca tabel di bawah:</strong><br>
                • <strong>Berapa kali tepat</strong> (Precision) — Dari semua yang diprediksi sebagai kategori ini, berapa % yang benar-benar tepat?<br>
                • <strong>Berapa yang terdeteksi</strong> (Recall) — Dari semua data kategori ini, berapa % yang berhasil ditemukan AI?<br>
                • <strong>Nilai gabungan</strong> (F1) — Angka rata-rata antara dua nilai di atas. Ini patokan utama.<br>
                • <strong>Jumlah data</strong> (Support) — Banyaknya contoh data untuk kategori tersebut saat pelatihan.
            </div>

            {{-- Tabel per kelas --}}
            <div class="table-wrapper" style="margin-bottom: 1.25rem;">
                <table>
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th style="text-align:center;">Berapa Kali Tepat<br><span style="font-weight:400;font-size:0.7rem;">(Precision)</span></th>
                            <th style="text-align:center;">Berapa yang Terdeteksi<br><span style="font-weight:400;font-size:0.7rem;">(Recall)</span></th>
                            <th style="text-align:center;">Nilai Gabungan<br><span style="font-weight:400;font-size:0.7rem;">(F1-Score)</span></th>
                            <th style="text-align:center;">Jumlah Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($m['per_class'] as $label => $metrics)
                        @php
                        $f1color = match(true) {
                            $metrics['f1_score'] >= 80 => '#16a34a',
                            $metrics['f1_score'] >= 60 => '#ca8a04',
                            default                    => '#dc2626',
                        };
                        @endphp
                        <tr>
                            <td style="font-weight: 600;">{{ $label }}</td>
                            <td style="text-align:center;">{{ $metrics['precision'] }}%</td>
                            <td style="text-align:center;">{{ $metrics['recall'] }}%</td>
                            <td style="text-align:center;">
                                <span style="font-weight: 700; color: {{ $f1color }};">{{ $metrics['f1_score'] }}%</span>
                            </td>
                            <td style="text-align:center; color: #64748b;">{{ $metrics['support'] }} data</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Confusion matrix --}}
            <details style="margin-top: 0.5rem;">
                <summary style="cursor: pointer; font-size: 0.82rem; font-weight: 600; color: #475569;">
                    📊 Tabel Kesalahan Prediksi (Confusion Matrix)
                </summary>
                <div style="background: #f8fafc; border-radius: 8px; padding: 0.75rem; margin-top: 0.75rem; font-size: 0.75rem; color: #64748b; margin-bottom: 0.75rem;">
                    Baris = kategori yang sebenarnya. Kolom = kategori yang diprediksi AI.
                    Angka <span style="background: #dcfce7; padding: 0 4px; border-radius: 3px; font-weight: 700; color: #15803d;">hijau</span> = prediksi benar.
                    Angka <span style="background: #fef2f2; padding: 0 4px; border-radius: 3px; font-weight: 700; color: #dc2626;">merah</span> = salah prediksi.
                </div>
                <div style="overflow-x: auto;">
                    <table style="font-size: 0.78rem; text-align: center; white-space: nowrap;">
                        <thead>
                            <tr>
                                <th style="font-size: 0.68rem; color: #94a3b8; min-width: 100px;">Asli ↓ / Prediksi →</th>
                                @foreach($m['labels'] as $lbl)
                                <th style="font-size: 0.7rem; min-width: 80px;">{{ $lbl }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($m['confusion_matrix'] as $i => $row)
                            <tr>
                                <td style="font-weight: 700; text-align: left; padding-right: 1rem; font-size: 0.72rem;">{{ $m['labels'][$i] }}</td>
                                @foreach($row as $j => $val)
                                <td style="
                                    background: {{ $i === $j ? '#dcfce7' : ($val > 0 ? '#fef2f2' : 'transparent') }};
                                    font-weight: {{ $i === $j ? '700' : '400' }};
                                    color: {{ $i === $j ? '#15803d' : ($val > 0 ? '#dc2626' : '#94a3b8') }};
                                    padding: 0.4rem 0.5rem;
                                ">{{ $val }}</td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </details>

        </div>
    </details>
</div>
@endforeach

{{-- Ringkasan untuk Skripsi --}}
<div class="card" style="background: #fffbeb; border: 1px solid #fde68a;">
    <h3 style="font-size: 0.95rem; font-weight: 700; color: #92400e; margin-bottom: 0.75rem;">📝 Ringkasan untuk Skripsi</h3>
    <p style="font-size: 0.85rem; color: #78350f; line-height: 1.8; margin: 0;">
        Sistem menggunakan algoritma <strong>Support Vector Machine (SVM) Linear</strong> dengan representasi teks <strong>TF-IDF</strong>.
        Model diuji menggunakan metode <strong>Stratified {{ $evaluation['cv_folds'] }}-Fold Cross-Validation</strong>
        dari total <strong>{{ $evaluation['total_data'] }} data latih</strong>.<br>
        Hasil pengujian:
        <strong>Topik {{ $evaluation['models']['topik']['cv_accuracy_mean'] }}%</strong> •
        <strong>Sentimen {{ $evaluation['models']['sentimen']['cv_accuracy_mean'] }}%</strong> •
        <strong>Urgensi {{ $evaluation['models']['urgensi']['cv_accuracy_mean'] }}%</strong>.
    </p>
</div>

@endif
@endsection
