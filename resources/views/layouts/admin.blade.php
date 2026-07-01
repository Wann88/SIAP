<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — SIAP-DPRD</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', system-ui, sans-serif; background: #f0f4f8; color: #1e293b; min-height: 100vh; display: flex; }

        /* ===== SIDEBAR ===== */
        .sidebar { width: 260px; background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%); color: white; height: 100vh; position: fixed; top: 0; left: 0; z-index: 40; display: flex; flex-direction: column; transition: transform 0.3s; }
        .sidebar-header { padding: 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.08); }
        .sidebar-brand { display: flex; align-items: center; gap: 0.75rem; text-decoration: none; color: white; }
        .sidebar-brand-icon { width: 40px; height: 40px; background: linear-gradient(135deg, #2563eb, #7c3aed); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.75rem; }
        .sidebar-brand h2 { font-size: 1rem; font-weight: 800; }
        .sidebar-brand p { font-size: 0.65rem; opacity: 0.6; text-transform: uppercase; letter-spacing: 1px; }
        .sidebar-role { margin-top: 0.75rem; padding: 0.5rem 0.85rem; background: rgba(37,99,235,0.2); border-radius: 8px; font-size: 0.75rem; color: #93c5fd; font-weight: 600; }

        .sidebar-nav { padding: 0.75rem 0.75rem; flex: 1; overflow-y: auto; min-height: 0; }
        .sidebar-label { font-size: 0.65rem; text-transform: uppercase; letter-spacing: 1.5px; color: #64748b; padding: 0.75rem 0.75rem 0.5rem; font-weight: 600; }
        .sidebar-link { display: flex; align-items: center; gap: 0.75rem; padding: 0.65rem 0.85rem; border-radius: 10px; text-decoration: none; color: #94a3b8; font-size: 0.875rem; font-weight: 500; transition: all 0.2s; margin-bottom: 0.15rem; }
        .sidebar-link:hover { background: rgba(255,255,255,0.06); color: white; }
        .sidebar-link.active { background: rgba(37,99,235,0.2); color: #60a5fa; }
        .sidebar-link .icon { width: 20px; text-align: center; }

        .sidebar-footer { padding: 0.75rem; border-top: 1px solid rgba(255,255,255,0.08); flex-shrink: 0; }

        /* Custom scrollbar for sidebar */
        .sidebar-nav::-webkit-scrollbar { width: 4px; }
        .sidebar-nav::-webkit-scrollbar-track { background: transparent; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 4px; }
        .sidebar-nav::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.3); }

        /* Compact report links */
        .sidebar-report-link { font-size: 0.78rem !important; padding: 0.4rem 0.75rem !important; margin-bottom: 0.05rem !important; }

        /* ===== MAIN ===== */
        .main-content { flex: 1; margin-left: 260px; min-height: 100vh; }
        .topbar { background: white; padding: 0 1.5rem; height: 65px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e2e8f0; position: sticky; top: 0; z-index: 30; }
        .topbar h2 { font-size: 1.15rem; font-weight: 700; }
        .topbar-user { display: flex; align-items: center; gap: 0.75rem; }
        .topbar-avatar { width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, #2563eb, #7c3aed); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 0.85rem; }
        .content-area { padding: 1.5rem; }

        .mobile-toggle { display: none; background: none; border: none; font-size: 1.25rem; cursor: pointer; padding: 0.5rem; }

        /* shared styles */
        .card { background: white; border-radius: 16px; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.06); border: 1px solid #e2e8f0; margin-bottom: 1.25rem; }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
        .card-title { font-size: 1rem; font-weight: 700; color: #1e293b; }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1.5rem; }
        .stat-card { background: white; border-radius: 14px; padding: 1.25rem; box-shadow: 0 1px 3px rgba(0,0,0,0.06); border: 1px solid #e2e8f0; display: flex; align-items: center; gap: 1rem; }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; flex-shrink: 0; }
        .stat-icon.blue { background: #dbeafe; color: #2563eb; }
        .stat-icon.green { background: #dcfce7; color: #16a34a; }
        .stat-icon.yellow { background: #fef3c7; color: #d97706; }
        .stat-icon.red { background: #fee2e2; color: #dc2626; }
        .stat-icon.purple { background: #f3e8ff; color: #9333ea; }
        .stat-info h3 { font-size: 1.5rem; font-weight: 800; color: #1e293b; line-height: 1; }
        .stat-info p { font-size: 0.75rem; color: #64748b; margin-top: 0.2rem; }

        .grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.25rem; }

        table { width: 100%; border-collapse: collapse; font-size: 0.85rem; }
        th { background: #f8fafc; padding: 0.65rem 0.85rem; text-align: left; font-weight: 600; color: #475569; border-bottom: 2px solid #e2e8f0; white-space: nowrap; }
        td { padding: 0.65rem 0.85rem; border-bottom: 1px solid #f1f5f9; color: #334155; }
        tr:hover td { background: #f8fafc; }

        .badge { padding: 0.2rem 0.65rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 600; display: inline-block; }
        .badge-blue { background: #dbeafe; color: #1e40af; }
        .badge-green { background: #dcfce7; color: #15803d; }
        .badge-yellow { background: #fef3c7; color: #92400e; }
        .badge-red { background: #fee2e2; color: #991b1b; }
        .badge-purple { background: #f3e8ff; color: #6b21a8; }
        .badge-orange { background: #ffedd5; color: #9a3412; }
        .badge-gray { background: #f1f5f9; color: #475569; }

        .btn { padding: 0.5rem 1rem; border-radius: 10px; font-size: 0.85rem; font-weight: 600; border: none; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 0.4rem; transition: all 0.2s; }
        .btn-primary { background: #2563eb; color: white; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-success { background: #16a34a; color: white; }
        .btn-success:hover { background: #15803d; }
        .btn-danger { background: #dc2626; color: white; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-outline { background: transparent; border: 2px solid #e2e8f0; color: #475569; }
        .btn-outline:hover { border-color: #2563eb; color: #2563eb; }
        .btn-sm { padding: 0.35rem 0.7rem; font-size: 0.78rem; }

        .form-group { margin-bottom: 1rem; }
        .form-label { display: block; font-size: 0.8rem; font-weight: 600; color: #374151; margin-bottom: 0.35rem; }
        .form-input, .form-select, .form-textarea { width: 100%; padding: 0.6rem 0.85rem; border: 2px solid #e5e7eb; border-radius: 10px; font-size: 0.85rem; font-family: inherit; transition: all 0.2s; }
        .form-input:focus, .form-select:focus, .form-textarea:focus { border-color: #2563eb; outline: none; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .form-textarea { resize: vertical; min-height: 80px; }
        .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; }

        .alert { padding: 0.85rem 1rem; border-radius: 10px; font-size: 0.85rem; margin-bottom: 1rem; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        .pagination { display: flex; gap: 0.25rem; justify-content: center; margin-top: 1.25rem; }
        .pagination a, .pagination span { padding: 0.4rem 0.75rem; border-radius: 8px; font-size: 0.8rem; text-decoration: none; color: #475569; background: white; border: 1px solid #e2e8f0; }
        .pagination .active span { background: #2563eb; color: white; border-color: #2563eb; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .mobile-toggle { display: block; }
            .grid-2, .form-grid { grid-template-columns: 1fr; }
        }
        /* ===== PAGINATION ===== */
        .pagination { display: flex; list-style: none; gap: 0.35rem; align-items: center; justify-content: flex-start; font-size: 0.85rem; font-weight: 500; margin-top: 1rem; flex-wrap: wrap; }
        .page-item .page-link { padding: 0.4rem 0.8rem; border: 1px solid #e2e8f0; border-radius: 6px; color: #475569; text-decoration: none; background: white; transition: all 0.2s; }
        .page-item .page-link:hover { background: #f8fafc; border-color: #cbd5e1; color: #1e293b; }
        .page-item.active .page-link { background: #2563eb; color: white; border-color: #2563eb; }
        .page-item.disabled .page-link { opacity: 0.5; pointer-events: none; background: #f8fafc; }
        
        /* Fix Bootstrap 5 paginator wrappers */
        .d-flex { display: flex !important; }
        .d-none { display: none !important; }
        .justify-content-between { justify-content: space-between !important; }
        .align-items-center { align-items: center !important; }
        .text-muted { color: #64748b !important; font-size: 0.85rem; }
        .fw-semibold { font-weight: 600 !important; }
        .flex-fill { flex: 1 1 auto !important; }
        
        @media (min-width: 576px) {
            .d-sm-none { display: none !important; }
            .d-sm-flex { display: flex !important; }
            .justify-content-sm-between { justify-content: space-between !important; }
            .align-items-sm-center { align-items: center !important; }
            
            /* Stack pagination: numbers on top, text below */
            nav .d-sm-flex { 
                flex-direction: column-reverse !important; 
                gap: 0.75rem; 
                align-items: center !important;
            }
        }
    </style>
</head>
<body>

    {{-- SIDEBAR --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('beranda') }}" class="sidebar-brand">
                <div class="sidebar-brand-icon">SIAP</div>
                <div>
                    <h2>SIAP-DPRD</h2>
                    <p>Kota Banjarmasin</p>
                </div>
            </a>
            <div class="sidebar-role">
                {{ auth()->user()->role === 'admin' ? '🛡️ Administrator' : (auth()->user()->role === 'staf' ? '📋 Staf DPRD' : '🏛️ Anggota DPRD') }}
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="sidebar-label">Menu Utama</div>

            @if(auth()->user()->role === 'staf')
                <a href="{{ route('staf.dashboard') }}" class="sidebar-link {{ request()->routeIs('staf.dashboard') ? 'active' : '' }}">
                    <span class="icon">📊</span> Dashboard
                </a>
                <a href="{{ route('staf.pengaduan.index') }}" class="sidebar-link {{ request()->routeIs('staf.pengaduan.*') ? 'active' : '' }}">
                    <span class="icon">📨</span> Kelola Pengaduan
                </a>
                <a href="{{ route('staf.jadwal.index') }}" class="sidebar-link {{ request()->routeIs('staf.jadwal.*') ? 'active' : '' }}">
                    <span class="icon">📅</span> Jadwal Rapat
                </a>
                <a href="{{ route('staf.komisi.index') }}" class="sidebar-link {{ request()->routeIs('staf.komisi.index') ? 'active' : '' }}">
                    <span class="icon">🏛️</span> Info Komisi
                </a>
            @elseif(auth()->user()->role === 'anggota')
                <a href="{{ route('anggota.dashboard') }}" class="sidebar-link {{ request()->routeIs('anggota.dashboard') ? 'active' : '' }}">
                    <span class="icon">📊</span> Dashboard
                </a>
                <a href="{{ route('anggota.kegiatan.index') }}" class="sidebar-link {{ request()->routeIs('anggota.kegiatan.*') ? 'active' : '' }}">
                    <span class="icon">📋</span> Kegiatan Saya
                </a>
                <a href="{{ route('anggota.pengaduan.index') }}" class="sidebar-link {{ request()->routeIs('anggota.pengaduan.*') ? 'active' : '' }}">
                    <span class="icon">🏛️</span> Aspirasi Komisi
                </a>
            @elseif(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="icon">📊</span> Dashboard
                </a>

                <div class="sidebar-label">Manajemen</div>
                <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <span class="icon">👥</span> Manajemen Anggota
                </a>
                <a href="{{ route('admin.komisi.index') }}" class="sidebar-link {{ request()->routeIs('admin.komisi.*') ? 'active' : '' }}">
                    <span class="icon">🏛️</span> Kelola Komisi
                </a>
                <a href="{{ route('admin.kategori.index') }}" class="sidebar-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                    <span class="icon">🏷️</span> Kelola Kategori
                </a>
                <a href="{{ route('admin.skor-kinerja.index') }}" class="sidebar-link {{ request()->routeIs('admin.skor-kinerja.*') ? 'active' : '' }}">
                    <span class="icon">⭐</span> Skor Kinerja
                </a>
                <!-- <a href="{{ route('admin.ai-evaluasi.index') }}" class="sidebar-link {{ request()->routeIs('admin.ai-evaluasi.*') ? 'active' : '' }}">
                    <span class="icon">🤖</span> Evaluasi AI
                </a> -->
            @endif
            
            @if(in_array(auth()->user()->role, ['admin', 'staf']))
            <div class="sidebar-label">Pusat Laporan</div>
            <a href="{{ route('laporan.pengaduan-masuk') }}" class="sidebar-link sidebar-report-link {{ request()->routeIs('laporan.pengaduan-masuk') ? 'active' : '' }}">
                <span class="icon">📈</span> Pengaduan Masuk
            </a>
            <a href="{{ route('laporan.klasifikasi-topik') }}" class="sidebar-link sidebar-report-link {{ request()->routeIs('laporan.klasifikasi-topik') ? 'active' : '' }}">
                <span class="icon">📁</span> Analisis Topik
            </a>
            <a href="{{ route('laporan.sentimen') }}" class="sidebar-link sidebar-report-link {{ request()->routeIs('laporan.sentimen') ? 'active' : '' }}">
                <span class="icon">😊</span> Sentimen
            </a>
            <a href="{{ route('laporan.status-tindak-lanjut') }}" class="sidebar-link sidebar-report-link {{ request()->routeIs('laporan.status-tindak-lanjut') ? 'active' : '' }}">
                <span class="icon">✅</span> Status & Respon
            </a>
            <a href="{{ route('laporan.disposisi') }}" class="sidebar-link sidebar-report-link {{ request()->routeIs('laporan.disposisi') ? 'active' : '' }}">
                <span class="icon">🔄</span> Alur Disposisi
            </a>
            <a href="{{ route('laporan.kehadiran') }}" class="sidebar-link sidebar-report-link {{ request()->routeIs('laporan.kehadiran') ? 'active' : '' }}">
                <span class="icon">📅</span> Kehadiran Rapat
            </a>
            <a href="{{ route('laporan.kegiatan') }}" class="sidebar-link sidebar-report-link {{ request()->routeIs('laporan.kegiatan') ? 'active' : '' }}">
                <span class="icon">🏃</span> Kegiatan Anggota
            </a>
            <a href="{{ route('laporan.kinerja-komisi') }}" class="sidebar-link sidebar-report-link {{ request()->routeIs('laporan.kinerja-komisi') ? 'active' : '' }}">
                <span class="icon">🏛️</span> Kinerja Komisi
            </a>
            <a href="{{ route('laporan.respons-rate') }}" class="sidebar-link sidebar-report-link {{ request()->routeIs('laporan.respons-rate') ? 'active' : '' }}">
                <span class="icon">⚡</span> Respons Rate
            </a>
            @endif

            <div class="sidebar-label">Lainnya</div>
            <a href="{{ route('beranda') }}" class="sidebar-link">
                <span class="icon">🌐</span> Halaman Publik
            </a>
        </nav>

        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-link" style="width: 100%; border: none; background: none; cursor: pointer; color: #94a3b8; font: inherit; text-align: left;">
                    <span class="icon">🚪</span> Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <div class="main-content">
        <div class="topbar">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <button class="mobile-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
                <h2>@yield('title', 'Dashboard')</h2>
            </div>
            <div class="topbar-user">
                <span style="font-size: 0.85rem; color: #64748b;">{{ auth()->user()->name }}</span>
                <div class="topbar-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            </div>
        </div>

        <div class="content-area">
            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/countup.js@2.8.0/dist/countUp.umd.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {

        // ===== SWEETALERT: Notifikasi session flash =====
        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: @json(session('success')),
            confirmButtonColor: '#2563eb',
            timer: 3500,
            timerProgressBar: true,
            showConfirmButton: true,
            confirmButtonText: 'OK',
        });
        @endif

        @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: @json(session('error')),
            confirmButtonColor: '#dc2626',
        });
        @endif

        // ===== SWEETALERT: Ganti semua confirm() pada form DELETE =====
        document.querySelectorAll('form[data-confirm]').forEach(function(form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const title   = form.dataset.confirmTitle   || 'Yakin ingin menghapus?';
                const text    = form.dataset.confirmText    || 'Data yang dihapus tidak dapat dikembalikan.';
                const btnText = form.dataset.confirmBtn     || 'Ya, Hapus';
                const btnColor = form.dataset.confirmColor  || '#dc2626';
                const icon    = form.dataset.confirmIcon    || 'warning';

                Swal.fire({
                    icon: icon,
                    title: title,
                    text: text,
                    showCancelButton: true,
                    confirmButtonText: btnText,
                    cancelButtonText: 'Batal',
                    confirmButtonColor: btnColor,
                    cancelButtonColor: '#64748b',
                    reverseButtons: true,
                }).then(function(result) {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // ===== SWEETALERT: Tombol aksi non-hapus (misal recalculate) =====
        document.querySelectorAll('[data-swal-confirm]').forEach(function(el) {
            el.addEventListener('click', function(e) {
                e.preventDefault();
                const form    = el.closest('form');
                const title   = el.dataset.swalTitle  || 'Konfirmasi';
                const text    = el.dataset.swalText   || 'Lanjutkan aksi ini?';
                const btnText = el.dataset.swalBtn    || 'Ya, Lanjutkan';
                const icon    = el.dataset.swalIcon   || 'question';

                Swal.fire({
                    icon: icon,
                    title: title,
                    text: text,
                    showCancelButton: true,
                    confirmButtonText: btnText,
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#2563eb',
                    cancelButtonColor: '#64748b',
                    reverseButtons: true,
                }).then(function(result) {
                    if (result.isConfirmed) {
                        if (form) form.submit();
                    }
                });
            });
        });

        document.querySelectorAll('[data-countup]').forEach(function(el) {
            const target = parseFloat(el.getAttribute('data-countup'));
            if (isNaN(target)) return;
            const decimals = parseInt(el.getAttribute('data-decimals') || '0');
            const suffix = el.getAttribute('data-suffix') || '';
            const prefix = el.getAttribute('data-prefix') || '';
            const duration = parseFloat(el.getAttribute('data-duration') || '2');
            
            const counter = new countUp.CountUp(el, target, {
                startVal: 0,
                duration: duration,
                decimalPlaces: decimals,
                suffix: suffix,
                prefix: prefix,
                useEasing: true,
                useGrouping: true,
                separator: '.',
                decimal: ',',
            });
            
            if (!counter.error) {
                counter.start();
            } else {
                el.textContent = prefix + target + suffix;
            }
        });
    });
    </script>
    @yield('scripts')
</body>
</html>
