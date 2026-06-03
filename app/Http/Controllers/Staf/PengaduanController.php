<?php

namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Komisi;
use App\Models\TindakLanjut;
use App\Models\Disposisi;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengaduan::with(['kategori', 'komisi']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('kategori')) {
            $query->where('ai_kategori', $request->kategori);
        }
        if ($request->filled('komisi')) {
            $query->where('komisi_id', $request->komisi);
        }
        if ($request->filled('urgensi')) {
            $query->where('ai_urgensi', $request->urgensi);
        }
        if ($request->filled('kecamatan')) {
            $query->where('kecamatan', $request->kecamatan);
        }
        if ($request->filled('dari') && $request->filled('sampai')) {
            $query->whereBetween('created_at', [$request->dari, $request->sampai . ' 23:59:59']);
        }

        $pengaduan = $query->orderByDesc('created_at')->paginate(15);
        $komisiList = Komisi::all();

        return view('staf.pengaduan.index', compact('pengaduan', 'komisiList'));
    }

    public function show($id)
    {
        $pengaduan = Pengaduan::with([
            'kategori', 'komisi', 'lampiran',
            'tindakLanjut.user', 'disposisi.komisiTujuan', 'disposisi.user'
        ])->findOrFail($id);

        $komisiList = Komisi::all();

        return view('staf.pengaduan.show', compact('pengaduan', 'komisiList'));
    }

    public function tindakLanjut(Request $request, $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        $request->validate([
            'status' => 'required|in:Diverifikasi,Diproses,Selesai,Ditolak',
            'catatan' => 'required|string',
        ]);

        // Create Tindak Lanjut history record
        TindakLanjut::create([
            'pengaduan_id' => $pengaduan->id,
            'user_id' => auth()->id(),
            'status' => $request->status,
            'catatan' => $request->catatan,
            'tanggal' => now(),
        ]);

        if ($request->status === 'Diverifikasi') {
            // Map category to Komisi ID
            $kategoriNama = $pengaduan->ai_kategori ?? 'Lainnya';
            $komisiId = 1; // Default to Komisi I
            
            switch ($kategoriNama) {
                case 'Keamanan':
                case 'Pelayanan Publik':
                    $komisiId = 1; // Komisi I: Bidang Pemerintahan, Hukum, dan HAM
                    break;
                case 'Ekonomi':
                    $komisiId = 2; // Komisi II: Bidang Ekonomi, Keuangan, dan Industri
                    break;
                case 'Infrastruktur':
                case 'Lingkungan':
                case 'Lingkungan Hidup':
                case 'Transportasi':
                    $komisiId = 3; // Komisi III: Bidang Pembangunan, Infrastruktur, dan Lingkungan
                    break;
                case 'Kesehatan':
                case 'Pendidikan':
                case 'Sosial':
                case 'Sosial & Kesejahteraan':
                    $komisiId = 4; // Komisi IV: Bidang Kesejahteraan Rakyat, Pendidikan, dan Kesehatan
                    break;
                default:
                    $komisiId = 1;
            }

            // Update complaint status to 'Didisposisi' and set its komisi_id
            $pengaduan->update([
                'status' => 'Didisposisi',
                'komisi_id' => $komisiId,
            ]);

            // Create automatic Disposisi log record for routing history reports
            Disposisi::create([
                'pengaduan_id' => $pengaduan->id,
                'komisi_asal_id' => null,
                'komisi_tujuan_id' => $komisiId,
                'alasan' => 'Disposisi otomatis setelah diverifikasi oleh staf: ' . $request->catatan,
                'catatan' => 'Diverifikasi berdasarkan kategori laporan: ' . $kategoriNama,
                'user_id' => auth()->id(),
            ]);
        } else {
            // For other statuses (Diproses, Selesai, Ditolak), just update status normally
            $pengaduan->update(['status' => $request->status]);
        }

        return back()->with('success', 'Tindak lanjut berhasil disimpan.');
    }

    public function disposisi(Request $request, $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        $request->validate([
            'komisi_tujuan_id' => 'required|exists:komisi,id',
            'alasan' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        Disposisi::create([
            'pengaduan_id' => $pengaduan->id,
            'komisi_asal_id' => $pengaduan->komisi_id,
            'komisi_tujuan_id' => $request->komisi_tujuan_id,
            'alasan' => $request->alasan,
            'catatan' => $request->catatan,
            'user_id' => auth()->id(),
        ]);

        $pengaduan->update([
            'status' => 'Didisposisi',
            'komisi_id' => $request->komisi_tujuan_id,
        ]);

        return back()->with('success', 'Pengaduan berhasil didisposisi.');
    }

    public function listKomisi()
    {
        $komisiList = Komisi::withCount('anggota')->get();
        return view('staf.komisi.index', compact('komisiList'));
    }
}
