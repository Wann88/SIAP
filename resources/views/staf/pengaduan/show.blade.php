@extends('layouts.admin')
@section('title', 'Detail Pengaduan')

@section('content')
<a href="{{ route('staf.pengaduan.index') }}" class="btn btn-outline btn-sm" style="margin-bottom: 1rem;">← Kembali</a>

<div class="grid-2">
    {{-- LEFT: Detail --}}
    <div>
        <div class="card">
            <h3 class="card-title" style="margin-bottom: 1rem;">📋 Data Pengaduan</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div><span style="font-size: 0.75rem; color: #64748b;">Nomor Tiket</span><p style="font-weight: 700; color: #2563eb;">{{ $pengaduan->ticket_number }}</p></div>
                <div><span style="font-size: 0.75rem; color: #64748b;">Status</span><br><span class="badge {{ $pengaduan->status_badge }}">{{ $pengaduan->status }}</span></div>
                <div><span style="font-size: 0.75rem; color: #64748b;">Pelapor</span><p style="font-weight: 600;">{{ $pengaduan->nama_pelapor }}</p></div>
                <div><span style="font-size: 0.75rem; color: #64748b;">NIK</span><p>{{ $pengaduan->nik }}</p></div>
                <div><span style="font-size: 0.75rem; color: #64748b;">No HP</span><p>{{ $pengaduan->no_hp }}</p></div>
                <div><span style="font-size: 0.75rem; color: #64748b;">Email</span><p>{{ $pengaduan->email ?? '-' }}</p></div>
                <div><span style="font-size: 0.75rem; color: #64748b;">Kecamatan</span><p>{{ $pengaduan->kecamatan }}</p></div>
                <div><span style="font-size: 0.75rem; color: #64748b;">Kelurahan</span><p>{{ $pengaduan->kelurahan }}</p></div>
                <div><span style="font-size: 0.75rem; color: #64748b;">Tanggal Masuk</span><p>{{ $pengaduan->created_at->format('d M Y, H:i') }}</p></div>
                <div><span style="font-size: 0.75rem; color: #64748b;">Komisi</span><p>{{ $pengaduan->komisi?->nama ?? '-' }}</p></div>
            </div>
            <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #f1f5f9;">
                <span style="font-size: 0.75rem; color: #64748b;">Judul</span>
                <p style="font-weight: 700; font-size: 1.05rem;">{{ $pengaduan->judul }}</p>
            </div>
            <div style="margin-top: 0.75rem;">
                <span style="font-size: 0.75rem; color: #64748b;">Isi Pengaduan</span>
                <p style="line-height: 1.6; margin-top: 0.25rem;">{{ $pengaduan->isi }}</p>
            </div>
        </div>

        {{-- Hasil Analisis Sistem --}}
        <div class="card">
            <h3 class="card-title" style="margin-bottom: 1rem;">📋 Hasil Analisis Sistem</h3>
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                <div style="padding: 1rem; background: #eff6ff; border-radius: 12px;">
                    <p style="font-size: 0.75rem; color: #64748b;">Kategori Laporan</p>
                    <p style="font-weight: 700; color: #2563eb;">{{ $pengaduan->ai_kategori ?? 'Belum diproses' }}</p>
                </div>
                <div style="padding: 1rem; background: #f0fdf4; border-radius: 12px;">
                    <p style="font-size: 0.75rem; color: #64748b;">Tingkat Kecocokan</p>
                    <p style="font-weight: 700; color: #16a34a;">{{ $pengaduan->ai_confidence ? number_format($pengaduan->ai_confidence * 100, 1) . '%' : '-' }}</p>
                </div>
                <div style="padding: 1rem; background: {{ match($pengaduan->ai_urgensi) { 'Darurat' => '#fef2f2', 'Perlu Perhatian' => '#fffbeb', default => '#f0fdf4' } }}; border-radius: 12px;">
                    <p style="font-size: 0.75rem; color: #64748b;">Sentimen / Urgensi</p>
                    <p style="font-weight: 700;">{{ $pengaduan->ai_sentimen ?? '-' }}</p>
                </div>
                <div style="padding: 1rem; background: #faf5ff; border-radius: 12px;">
                    <p style="font-size: 0.75rem; color: #64748b;">Rating Warga</p>
                    <p style="font-weight: 700; color: #9333ea;">{{ $pengaduan->rating ? '⭐ ' . $pengaduan->rating . '/5' : 'Belum dinilai' }}</p>
                </div>
            </div>
        </div>

        {{-- Timeline --}}
        @php
            $timelineItems = collect();

            foreach($pengaduan->tindakLanjut as $tl) {
                $timelineItems->push([
                    'title' => $tl->status,
                    'catatan' => $tl->catatan,
                    'user' => $tl->user?->name ?? 'Sistem',
                    'created_at' => $tl->created_at,
                ]);
            }

            foreach($pengaduan->disposisi as $disp) {
                // Sembunyikan catatan untuk disposisi otomatis agar tidak duplikat dengan catatan verifikasi
                $catatan = $disp->komisi_asal_id ? $disp->alasan : null;

                $timelineItems->push([
                    'title' => 'Didisposisi ke ' . ($disp->komisiTujuan->nama ?? 'Komisi'),
                    'catatan' => $catatan,
                    'user' => $disp->user?->name ?? 'Sistem',
                    'created_at' => $disp->created_at,
                ]);
            }

            $getWeight = function($title) {
                if (str_starts_with($title, 'Didisposisi')) return 2;
                if ($title === 'Diverifikasi') return 1;
                if ($title === 'Diproses') return 3;
                if ($title === 'Selesai') return 4;
                if ($title === 'Ditolak') return -1;
                return 0;
            };

            $timelineItems = $timelineItems->sort(function($a, $b) use ($getWeight) {
                $timeA = $a['created_at']->timestamp;
                $timeB = $b['created_at']->timestamp;
                if ($timeA !== $timeB) {
                    return $timeA <=> $timeB;
                }
                return $getWeight($a['title']) <=> $getWeight($b['title']);
            });
        @endphp

        <div class="card">
            <h3 class="card-title" style="margin-bottom: 1rem;">📌 Riwayat Tindak Lanjut</h3>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-dot active"></div>
                    <div class="timeline-content">
                        <h4>Diterima</h4>
                        <p>{{ $pengaduan->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
                @foreach($timelineItems as $item)
                <div class="timeline-item">
                    <div class="timeline-dot active"></div>
                    <div class="timeline-content">
                        <h4>{{ $item['title'] }}</h4>
                        <p>
                            {{ $item['created_at']->format('d M Y, H:i') }}
                            @if($item['catatan'])
                                 — {{ $item['catatan'] }}
                            @endif
                        </p>
                        <p style="font-size: 0.75rem; color: #94a3b8;">oleh {{ $item['user'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- RIGHT: Actions --}}
    <div>
        {{-- Form Tindak Lanjut --}}
        <div class="card">
            <h3 class="card-title" style="margin-bottom: 1rem;">📝 Tindak Lanjut</h3>
            <form action="{{ route('staf.pengaduan.tindak-lanjut', $pengaduan->id) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Status Baru</label>
                    <select name="status" id="statusSelect" class="form-select" required>
                        <option value="">— Pilih —</option>
                        <option value="Diverifikasi">Diverifikasi</option>
                        <option value="Diproses">Sedang Diproses</option>
                        <option value="Selesai">Selesai</option>
                        <option value="Ditolak">Ditolak</option>
                    </select>
                </div>

                {{-- Quick Reply Templates --}}
                <div id="quickReplyContainer" style="display: none; margin-bottom: 1rem;">
                    <label class="form-label" style="display: flex; align-items: center; gap: 0.4rem;">
                        <span>⚡</span> Balasan Cepat
                    </label>
                    <div id="quickReplyButtons" style="display: flex; flex-wrap: wrap; gap: 0.4rem;"></div>
                </div>

                <div class="form-group">
                    <label class="form-label">Catatan Tindak Lanjut</label>
                    <textarea name="catatan" id="catatanTextarea" class="form-textarea" rows="3" required placeholder="Tuliskan tindakan yang dilakukan..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">Simpan Tindak Lanjut</button>
            </form>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<style>
    .quick-btn {
        padding: 0.35rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
        font-family: 'Inter', sans-serif;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        color: #475569;
        cursor: pointer;
        transition: all 0.2s ease;
        line-height: 1.4;
        text-align: left;
    }
    .quick-btn:hover {
        border-color: #2563eb;
        background: #eff6ff;
        color: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.15);
    }
    .quick-btn:active {
        transform: translateY(0);
    }
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusSelect = document.getElementById('statusSelect');
    const container = document.getElementById('quickReplyContainer');
    const buttonsDiv = document.getElementById('quickReplyButtons');
    const textarea = document.getElementById('catatanTextarea');

    const templates = {
        'Diverifikasi': [
            'Pengaduan telah diverifikasi dan dinyatakan valid. Akan segera didisposisikan ke komisi terkait untuk ditindaklanjuti.',
            'Terima kasih atas laporan Anda. Pengaduan telah kami verifikasi dan akan segera kami proses.',
            'Laporan telah diterima dan diverifikasi kelengkapan datanya. Pengaduan akan diteruskan ke komisi yang berwenang.',
            'Pengaduan Anda telah kami tinjau dan dinyatakan memenuhi syarat untuk diproses lebih lanjut.',
        ],
        'Diproses': [
            'Pengaduan sedang dalam proses koordinasi dengan dinas dan instansi terkait untuk penanganan lebih lanjut.',
            'Saat ini sedang dilakukan peninjauan lapangan terkait laporan yang Anda sampaikan.',
            'Pengaduan sedang ditindaklanjuti melalui rapat kerja komisi bersama pihak terkait.',
            'Tim kami sedang melakukan kajian dan koordinasi untuk menyelesaikan permasalahan yang dilaporkan.',
        ],
        'Selesai': [
            'Pengaduan telah selesai ditangani. Terima kasih atas partisipasi Anda dalam menyampaikan aspirasi kepada DPRD.',
            'Permasalahan yang dilaporkan telah berhasil ditindaklanjuti dan diselesaikan. Mohon berikan penilaian terhadap pelayanan kami.',
            'Laporan telah selesai diproses dan hasilnya telah disampaikan kepada pihak terkait. Terima kasih atas kepercayaan Anda.',
            'Pengaduan telah dituntaskan. Kami berharap penyelesaian ini sesuai dengan harapan Anda.',
        ],
        'Ditolak': [
            'Mohon maaf, pengaduan tidak dapat kami proses karena tidak sesuai dengan kewenangan DPRD Kota Banjarmasin.',
            'Pengaduan tidak dapat ditindaklanjuti karena data pendukung yang disampaikan belum memenuhi persyaratan.',
            'Mohon maaf, laporan ini tidak dapat diproses karena terindikasi duplikasi dengan pengaduan sebelumnya.',
            'Pengaduan tidak dapat kami terima karena berada di luar ruang lingkup tugas dan fungsi DPRD.',
        ],
    };

    statusSelect.addEventListener('change', function() {
        const status = this.value;
        buttonsDiv.innerHTML = '';

        if (templates[status]) {
            container.style.display = 'block';
            templates[status].forEach(function(text) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'quick-btn';
                // Show truncated preview on button
                btn.textContent = text.length > 60 ? text.substring(0, 57) + '...' : text;
                btn.title = text;
                btn.addEventListener('click', function() {
                    textarea.value = text;
                    textarea.focus();
                    // Brief visual feedback
                    btn.style.borderColor = '#16a34a';
                    btn.style.background = '#f0fdf4';
                    btn.style.color = '#15803d';
                    setTimeout(function() {
                        btn.style.borderColor = '';
                        btn.style.background = '';
                        btn.style.color = '';
                    }, 600);
                });
                buttonsDiv.appendChild(btn);
            });
        } else {
            container.style.display = 'none';
        }
    });
});
</script>
@endsection
