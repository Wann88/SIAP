<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\KategoriPengaduan;
use App\Services\TicketService;
use App\Services\AIClassificationService;
use App\Mail\PengaduanMessenger;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class PengaduanPublicController extends Controller
{
    public function create()
    {
        $kategori = KategoriPengaduan::where('is_active', true)->get();

        $kecamatan = [
            'Banjarmasin Utara' => ['Sungai Miai', 'Pangeran', 'Surgi Mufti', 'Alalak Utara', 'Sungai Jingah', 'Alalak Selatan', 'Kuin Utara'],
            'Banjarmasin Selatan' => ['Pekapuran Raya', 'Kelayan Selatan', 'Mantuil', 'Basirih', 'Kelayan Barat', 'Tanjung Pagar', 'Murung Raya'],
            'Banjarmasin Timur' => ['Kuripan', 'Pekapuran Laut', 'Sungai Bilu', 'Kebun Bunga', 'Banua Anyar', 'Pengambangan', 'Sungai Lulut'],
            'Banjarmasin Barat' => ['Pelambuan', 'Telawang', 'Telaga Biru', 'Kuin Selatan', 'Kuin Cerucuk', 'Belitung Selatan', 'Belitung Utara'],
            'Banjarmasin Tengah' => ['Kertak Baru Ilir', 'Gadang', 'Seberang Mesjid', 'Kelayan Dalam', 'Melayu', 'Kertak Baru Ulu', 'Sungai Baru'],
        ];

        return view('public.pengaduan.create', compact('kategori', 'kecamatan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelapor' => 'required|string|max:255',
            'nik' => 'required|string|size:16',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'no_hp' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'kecamatan' => 'required|string',
            'kelurahan' => 'required|string',
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'kategori_id' => 'nullable|exists:kategori_pengaduan,id',
            'lampiran.*' => 'nullable|file|max:5120|mimes:jpg,jpeg,png,pdf,doc,docx',
        ]);

        $ticketNumber = TicketService::generate();

        $pengaduan = Pengaduan::create([
            'ticket_number' => $ticketNumber,
            'nama_pelapor' => $validated['nama_pelapor'],
            'nik' => $validated['nik'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'no_hp' => $validated['no_hp'],
            'email' => $validated['email'] ?? null,
            'kecamatan' => $validated['kecamatan'],
            'kelurahan' => $validated['kelurahan'],
            'judul' => $validated['judul'],
            'isi' => $validated['isi'],
            'kategori_id' => $validated['kategori_id'] ?? null,
            'status' => 'Diterima',
        ]);

        // === AI CLASSIFICATION & AUTOMATIC DISPOSITION ===
        $kategoriNama = 'Lainnya';
        $confidence = 1.0;
        $sentimen = 'Netral';
        $urgensi = 'Normal';
        $isAI = false;

        try {
            $aiService = new AIClassificationService();
            $classification = $aiService->classify($validated['judul'] . '. ' . $validated['isi']);

            if ($classification) {
                $kategoriNama = $classification['kategori'];
                $confidence = $classification['confidence'];
                $sentimen = $classification['sentimen'];
                $urgensi = $classification['urgensi'];
                $isAI = true;
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::info('AI Classification skipped: ' . $e->getMessage());
        }

        // Fallback keyword-matching if AI is unavailable or fails
        if (!$isAI) {
            $fullText = strtolower($validated['judul'] . ' ' . $validated['isi']);
            if (preg_match('/(jalan|jembatan|drainase|got|selokan|trotoar|aspal|rusak|sampah|sungai|pohon|tumbang|kebersihan|banjir)/', $fullText)) {
                $kategoriNama = 'Infrastruktur';
                $urgensi = 'Perlu Perhatian';
            } elseif (preg_match('/(sekolah|guru|siswa|belajar|kelas|beasiswa|kuliah|puskesmas|obat|dokter|sakit|rawat|bpjs|dinas kesehatan)/', $fullText)) {
                $kategoriNama = 'Kesehatan';
                $urgensi = 'Normal';
            } elseif (preg_match('/(pasar|harga|modal|umkm|dagang|ekonomi|pedagang|toko|beli|jual)/', $fullText)) {
                $kategoriNama = 'Ekonomi';
                $urgensi = 'Normal';
            } elseif (preg_match('/(maling|curi|rampok|begal|narkoba|polisi|aman|keamanan|patroli|kriminal)/', $fullText)) {
                $kategoriNama = 'Keamanan';
                $urgensi = 'Darurat';
            } else {
                $kategoriNama = 'Pelayanan Publik';
                $urgensi = 'Normal';
            }
        }

        // Map category to Komisi ID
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

        // Update the complaint with automatic classification (without routing to commission yet)
        $pengaduan->update([
            'ai_kategori' => $kategoriNama,
            'ai_confidence' => $confidence,
            'ai_sentimen' => $sentimen,
            'ai_urgensi' => $urgensi,
        ]);

        // Handle file uploads
        if ($request->hasFile('lampiran')) {
            foreach ($request->file('lampiran') as $file) {
                $path = $file->store('lampiran/' . $pengaduan->id, 'public');
                $pengaduan->lampiran()->create([
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'file_type' => $file->getClientMimeType(),
                    'file_size' => $file->getSize(),
                ]);
            }
        }

        // === SEND NOTIFICATION EMAIL ===
        if ($pengaduan->email) {
            try {
                Mail::to($pengaduan->email)->send(new PengaduanMessenger($pengaduan));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Mail Error: ' . $e->getMessage());
            }
        }

        $redirect = redirect()->route('pengaduan.create')
            ->with('success', "Pengaduan berhasil dikirim! Nomor tiket Anda: {$ticketNumber}");

        // Pass AI results back to view if available
        if ($pengaduan->ai_kategori) {
            $redirect->with('ai_result', [
                'kategori' => $pengaduan->ai_kategori,
                'confidence' => $pengaduan->ai_confidence,
                'urgensi' => $pengaduan->ai_urgensi,
                'ticket_number' => $ticketNumber
            ]);
        }

        return $redirect;
    }

    public function tracking(Request $request)
    {
        if ($request->has('search')) {
            $search = $request->input('search');
            $pengaduan = Pengaduan::with(['tindakLanjut.user', 'disposisi.komisiTujuan', 'kategori'])
                ->where(function($query) use ($search) {
                    $query->where('ticket_number', $search)
                          ->orWhere('nik', $search);
                })
                ->first();

            return view('public.pengaduan.tracking', compact('pengaduan'));
        }
        return view('public.pengaduan.tracking');
    }

    public function trackResult(Request $request)
    {
        $request->validate([
            'search' => 'required|string',
        ]);

        $search = $request->input('search');

        $pengaduan = Pengaduan::with(['tindakLanjut.user', 'disposisi.komisiTujuan', 'kategori'])
            ->where(function($query) use ($search) {
                $query->where('ticket_number', $search)
                      ->orWhere('nik', $search);
            })
            ->first();

        if (!$pengaduan) {
            return back()->with('error', 'Pengaduan tidak ditemukan. Periksa kembali nomor tiket atau NIK Anda.');
        }

        return view('public.pengaduan.tracking', compact('pengaduan'));
    }

    public function ratingForm(Request $request)
    {
        $search = $request->query('search');
        if ($search) {
            $pengaduan = Pengaduan::where(function($query) use ($search) {
                $query->where('ticket_number', $search)
                      ->orWhere('nik', $search);
            })->first();

            if ($pengaduan) {
                if ($pengaduan->status !== 'Selesai') {
                    return redirect()->route('pengaduan.tracking', ['search' => $search])
                        ->with('error', 'Pengaduan belum selesai ditangani.');
                }
                if ($pengaduan->rating !== null) {
                    return redirect()->route('pengaduan.tracking', ['search' => $search])
                        ->with('error', 'Anda sudah memberikan penilaian untuk pengaduan ini.');
                }
            }
        }
        return view('public.pengaduan.rating');
    }

    public function ratingStore(Request $request)
    {
        $request->validate([
            'search' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'komentar_rating' => 'nullable|string|max:1000',
        ]);

        $pengaduan = Pengaduan::where(function($query) use ($request) {
            $query->where('ticket_number', $request->search)
                  ->orWhere('nik', $request->search);
        })
        ->where('status', 'Selesai')
        ->first();

        if (!$pengaduan) {
            return back()->with('error', 'Pengaduan tidak ditemukan atau belum selesai ditangani.');
        }

        if ($pengaduan->rating !== null) {
            return redirect()->route('pengaduan.tracking', ['search' => $request->search])
                ->with('error', 'Anda sudah memberikan penilaian untuk pengaduan ini.');
        }

        $pengaduan->update([
            'rating' => $request->rating,
            'komentar_rating' => $request->komentar_rating,
        ]);

        return redirect()->route('pengaduan.tracking', ['search' => $request->search])
            ->with('success', 'Terima kasih atas penilaian Anda!');
    }
}
