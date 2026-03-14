@extends('layouts.guest')
@section('title', 'Buat Pengaduan')

@section('content')
<style>
    .val-feedback { font-size: 0.75rem; margin-top: 0.35rem; display: none; }
    .val-feedback.error { color: #ef4444; display: block; }
    .val-feedback.success { color: #22c55e; display: block; }
    .char-counter { font-size: 0.75rem; color: #64748b; text-align: right; margin-top: 0.25rem; }
    .char-counter.limit { color: #ef4444; font-weight: bold; }
</style>
<div class="page-hero">
    <h2>📝 Form Pengaduan Masyarakat</h2>
    <p>Sampaikan aspirasi atau pengaduan Anda kepada DPRD Kota Banjarmasin</p>
</div>

<div class="container" style="max-width: 800px;">
    <div class="card">
        <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 1.25rem; padding-bottom: 0.75rem; border-bottom: 2px solid #f1f5f9;">👤 Data Diri Pelapor</h3>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" name="nama_pelapor" class="form-input" value="{{ old('nama_pelapor') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">NIK (16 digit) *</label>
                    <input type="text" name="nik" id="nik" class="form-input" maxlength="16" pattern="\d{16}" value="{{ old('nik') }}" required>
                    <span id="nik-feedback" class="val-feedback"></span>
                </div>
                <div class="form-group">
                    <label class="form-label">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="">— Pilih —</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">No. HP/WhatsApp *</label>
                    <input type="text" name="no_hp" id="no_hp" class="form-input" value="{{ old('no_hp') }}" required>
                    <span id="hp-feedback" class="val-feedback"></span>
                </div>
                <div class="form-group">
                    <label class="form-label">Email (opsional)</label>
                    <input type="email" name="email" id="email" class="form-input" value="{{ old('email') }}">
                    <span id="email-feedback" class="val-feedback"></span>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Kecamatan *</label>
                    <select name="kecamatan" id="kecamatan" class="form-select" required>
                        <option value="">— Pilih Kecamatan —</option>
                        @foreach($kecamatan as $kec => $kelList)
                            <option value="{{ $kec }}" {{ old('kecamatan') == $kec ? 'selected' : '' }}>{{ $kec }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Kelurahan *</label>
                    <select name="kelurahan" id="kelurahan" class="form-select" required>
                        <option value="">— Pilih Kelurahan —</option>
                    </select>
                </div>
            </div>

            <h3 style="font-size: 1.1rem; font-weight: 700; margin: 1.5rem 0 1.25rem; padding-bottom: 0.75rem; border-bottom: 2px solid #f1f5f9;">📋 Detail Pengaduan</h3>

            <div class="form-group">
                <label class="form-label">Judul Pengaduan *</label>
                <input type="text" name="judul" class="form-input" value="{{ old('judul') }}" placeholder="Ringkasan singkat pengaduan Anda" required>
            </div>

            <div class="form-group">
                <label class="form-label">Isi Pengaduan *</label>
                <textarea name="isi" id="isi" class="form-textarea" rows="5" placeholder="Jelaskan masalah Anda secara detail..." maxlength="1000" required>{{ old('isi') }}</textarea>
                <div id="char-counter" class="char-counter">0 / 1000 karakter</div>
            </div>

            <div class="form-group">
                <label class="form-label">Kategori Topik</label>
                <select name="kategori_id" class="form-select">
                    <option value="">— Pilih Kategori (opsional, AI auto-klasifikasi) —</option>
                    @foreach($kategori as $k)
                        <option value="{{ $k->id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Foto/Dokumen Bukti (maks. 3 file, maks. 5MB)</label>
                <input type="file" name="lampiran[]" class="form-input" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                <p style="font-size: 0.75rem; color: #64748b; margin-top: 0.35rem;">Format: JPG, PNG, PDF, DOC. Maksimal 3 file.</p>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 0.85rem; font-size: 1rem;">📤 Kirim Pengaduan</button>
        </form>
    </div>
</div>

@if(session('ai_result'))
<!-- AI Result Modal -->
<div id="ai-modal" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 1000; backdrop-filter: blur(4px);">
    <div style="background: white; border-radius: 16px; width: 90%; max-width: 500px; padding: 2rem; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); text-align: center; animation: modalPop 0.4s ease-out;">
        <div style="width: 64px; height: 64px; background: #eff6ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 1.5rem;">🤖</div>
        <h3 style="font-size: 1.5rem; font-weight: 800; color: #1e293b; margin-bottom: 0.5rem;">Pengaduan Diterima!</h3>
        <p style="color: #64748b; margin-bottom: 1.5rem;">AI kami telah menganalisis laporan Anda secara otomatis. Berikut hasilnya:</p>
        
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.25rem; text-align: left; margin-bottom: 1.5rem;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem; padding-bottom: 0.75rem; border-bottom: 1px solid #e2e8f0;">
                <span style="color: #64748b; font-size: 0.875rem;">Nomor Tiket</span>
                <strong style="color: #0f172a;">{{ session('ai_result')['ticket_number'] }}</strong>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem; padding-bottom: 0.75rem; border-bottom: 1px solid #e2e8f0;">
                <span style="color: #64748b; font-size: 0.875rem;">Kategori Prediksi</span>
                <strong style="color: #3b82f6;">{{ session('ai_result')['kategori'] }} ({{ session('ai_result')['confidence'] }}%)</strong>
            </div>
            <div style="display: flex; justify-content: space-between;">
                <span style="color: #64748b; font-size: 0.875rem;">Tingkat Urgensi</span>
                @php
                    $urg = session('ai_result')['urgensi'];
                    $color = $urg == 'Tinggi' ? '#ef4444' : ($urg == 'Sedang' ? '#f59e0b' : '#22c55e');
                @endphp
                <strong style="color: {{ $color }};">{{ $urg }}</strong>
            </div>
        </div>

        <button onclick="document.getElementById('ai-modal').style.display='none'" class="btn btn-primary" style="width: 100%; justify-content: center;">Tutup & Kembali ke Beranda</button>
    </div>
</div>
<style>
    @keyframes modalPop {
        0% { transform: scale(0.9); opacity: 0; }
        100% { transform: scale(1); opacity: 1; }
    }
</style>
@endif

@endsection

@section('scripts')
<script>
    const kecamatanData = @json($kecamatan);
    const kecSelect = document.getElementById('kecamatan');
    const kelSelect = document.getElementById('kelurahan');

    kecSelect.addEventListener('change', function() {
        kelSelect.innerHTML = '<option value="">— Pilih Kelurahan —</option>';
        const kelList = kecamatanData[this.value] || [];
        kelList.forEach(kel => {
            const opt = document.createElement('option');
            opt.value = kel;
            opt.textContent = kel;
            kelSelect.appendChild(opt);
        });
    });

    // Pre-select kelurahan if old value exists
    @if(old('kecamatan'))
        kecSelect.dispatchEvent(new Event('change'));
        setTimeout(() => { kelSelect.value = '{{ old('kelurahan') }}'; }, 100);
    @endif

    // === REAL-TIME VALIDATION ===
    const nikInput = document.getElementById('nik');
    const nikFeedback = document.getElementById('nik-feedback');
    nikInput.addEventListener('input', function() {
        this.value = this.value.replace(/\D/g, ''); // Hanya angka
        if (this.value.length === 0) {
            nikFeedback.className = 'val-feedback';
        } else if (this.value.length === 16) {
            nikFeedback.textContent = '✓ NIK valid (16 digit)';
            nikFeedback.className = 'val-feedback success';
        } else {
            nikFeedback.textContent = '✗ NIK harus tepat 16 digit (' + this.value.length + '/16)';
            nikFeedback.className = 'val-feedback error';
        }
    });

    const hpInput = document.getElementById('no_hp');
    const hpFeedback = document.getElementById('hp-feedback');
    hpInput.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9+]/g, '');
        const val = this.value;
        if (val.length === 0) {
            hpFeedback.className = 'val-feedback';
        } else if (/^(08|62|\+62)[0-9]{8,11}$/.test(val)) {
            hpFeedback.textContent = '✓ Format nomor HP valid';
            hpFeedback.className = 'val-feedback success';
        } else {
            hpFeedback.textContent = '✗ Format HP tidak valid (gunakan 08/62, min 10 digit)';
            hpFeedback.className = 'val-feedback error';
        }
    });

    const emailInput = document.getElementById('email');
    const emailFeedback = document.getElementById('email-feedback');
    emailInput.addEventListener('input', function() {
        const val = this.value;
        if (val.length === 0) {
            emailFeedback.className = 'val-feedback';
        } else if (/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
            emailFeedback.textContent = '✓ Format email valid';
            emailFeedback.className = 'val-feedback success';
        } else {
            emailFeedback.textContent = '✗ Format email tidak valid';
            emailFeedback.className = 'val-feedback error';
        }
    });

    // === CHARACTER COUNTER ===
    const isiTextarea = document.getElementById('isi');
    const charCounter = document.getElementById('char-counter');
    const maxChars = 1000;

    function updateCounter() {
        const currentLength = isiTextarea.value.length;
        charCounter.textContent = `${currentLength} / ${maxChars} karakter`;
        if (currentLength >= maxChars) {
            charCounter.classList.add('limit');
        } else {
            charCounter.classList.remove('limit');
        }
    }

    isiTextarea.addEventListener('input', updateCounter);
    
    // Trigger validation if form has old data (after failed submit)
    updateCounter();
    if(nikInput.value) nikInput.dispatchEvent(new Event('input'));
    if(hpInput.value) hpInput.dispatchEvent(new Event('input'));
    if(emailInput.value) emailInput.dispatchEvent(new Event('input'));
</script>@endsection
