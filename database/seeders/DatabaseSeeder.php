<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Komisi;
use App\Models\KategoriPengaduan;
use App\Models\AnggotaDprd;
use App\Models\Pengaduan;
use App\Models\TindakLanjut;
use App\Models\JadwalRapat;
use App\Models\KehadiranRapat;
use App\Models\KegiatanMandiri;
use App\Models\Berita;
use App\Models\SkorKinerja;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // === KOMISI ===
        $komisiData = [
            ['nama' => 'Komisi I', 'deskripsi' => 'Bidang Pemerintahan, Hukum, dan HAM'],
            ['nama' => 'Komisi II', 'deskripsi' => 'Bidang Ekonomi, Keuangan, dan Industri'],
            ['nama' => 'Komisi III', 'deskripsi' => 'Bidang Pembangunan, Infrastruktur, dan Lingkungan'],
            ['nama' => 'Komisi IV', 'deskripsi' => 'Bidang Kesejahteraan Rakyat, Pendidikan, dan Kesehatan'],
        ];
        foreach ($komisiData as $k) {
            Komisi::create($k);
        }

        // === KATEGORI PENGADUAN ===
        $kategoriData = [
            ['nama' => 'Infrastruktur', 'deskripsi' => 'Jalan, jembatan, drainase, fasilitas umum'],
            ['nama' => 'Kesehatan', 'deskripsi' => 'Pelayanan kesehatan, rumah sakit, puskesmas'],
            ['nama' => 'Pendidikan', 'deskripsi' => 'Sekolah, beasiswa, fasilitas pendidikan'],
            ['nama' => 'Keamanan', 'deskripsi' => 'Keamanan lingkungan, tindak kriminal'],
            ['nama' => 'Lingkungan Hidup', 'deskripsi' => 'Pencemaran, sampah, ruang terbuka hijau'],
            ['nama' => 'Sosial & Kesejahteraan', 'deskripsi' => 'Bantuan sosial, kemiskinan, ketenagakerjaan'],
            ['nama' => 'Pelayanan Publik', 'deskripsi' => 'Kinerja birokrasi, perizinan, administrasi'],
            ['nama' => 'Lainnya', 'deskripsi' => 'Kategori lain yang tidak termasuk di atas'],
        ];
        foreach ($kategoriData as $k) {
            KategoriPengaduan::create($k);
        }

        // === ADMIN ===
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@siap-dprd.test',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // === STAF DPRD ===
        $stafUsers = [];
        $stafNames = [
            ['name' => 'Ahmad Rizky', 'username' => 'staf1', 'email' => 'staf1@siap-dprd.test'],
            ['name' => 'Siti Aisyah', 'username' => 'staf2', 'email' => 'staf2@siap-dprd.test'],
        ];
        foreach ($stafNames as $s) {
            $stafUsers[] = User::create(array_merge($s, [
                'password' => Hash::make('staf123'),
                'role' => 'staf',
                'jabatan' => 'Staf Sekretariat DPRD',
            ]));
        }

        // === ANGGOTA DPRD ===
        $anggotaData = [
            ['nama' => 'H. Muhammad Faisal, S.H.', 'nik' => '6371010101800001', 'fraksi' => 'Fraksi Golkar', 'komisi_id' => 1],
            ['nama' => 'Hj. Rahmawati, M.Pd.', 'nik' => '6371010101800002', 'fraksi' => 'Fraksi PDI-P', 'komisi_id' => 1],
            ['nama' => 'Ir. Abdul Rahman', 'nik' => '6371010101800003', 'fraksi' => 'Fraksi PKB', 'komisi_id' => 2],
            ['nama' => 'Drs. Bambang Suryadi', 'nik' => '6371010101800004', 'fraksi' => 'Fraksi Gerindra', 'komisi_id' => 2],
            ['nama' => 'Hj. Noorhasanah, S.Sos.', 'nik' => '6371010101800005', 'fraksi' => 'Fraksi Demokrat', 'komisi_id' => 3],
            ['nama' => 'Muhammad Yusuf, S.T.', 'nik' => '6371010101800006', 'fraksi' => 'Fraksi PKS', 'komisi_id' => 3],
            ['nama' => 'Dr. Hj. Salmah', 'nik' => '6371010101800007', 'fraksi' => 'Fraksi NasDem', 'komisi_id' => 4],
            ['nama' => 'H. Rusdi Effendi, M.M.', 'nik' => '6371010101800008', 'fraksi' => 'Fraksi PAN', 'komisi_id' => 4],
        ];

        foreach ($anggotaData as $a) {
            $user = User::create([
                'name' => $a['nama'],
                'username' => 'anggota' . $a['komisi_id'] . '_' . rand(100, 999),
                'email' => strtolower(str_replace([' ', '.', ','], '', $a['nama'])) . '@siap-dprd.test',
                'password' => Hash::make('anggota123'),
                'role' => 'anggota',
            ]);

            AnggotaDprd::create([
                'user_id' => $user->id,
                'nama' => $a['nama'],
                'nik' => $a['nik'],
                'fraksi' => $a['fraksi'],
                'komisi_id' => $a['komisi_id'],
                'no_hp' => '08' . rand(1000000000, 9999999999),
                'email' => $user->email,
            ]);
        }

        // === PENGADUAN SAMPLE ===
        $kecamatanKelurahan = [
            'Banjarmasin Utara' => ['Sungai Miai', 'Pangeran', 'Surgi Mufti', 'Alalak Utara'],
            'Banjarmasin Selatan' => ['Pekapuran Raya', 'Kelayan Selatan', 'Mantuil', 'Basirih'],
            'Banjarmasin Timur' => ['Kuripan', 'Pekapuran Laut', 'Sungai Bilu', 'Kebun Bunga'],
            'Banjarmasin Barat' => ['Pelambuan', 'Telawang', 'Telaga Biru', 'Kuin Selatan'],
            'Banjarmasin Tengah' => ['Kertak Baru Ilir', 'Gadang', 'Seberang Mesjid', 'Kelayan Dalam'],
        ];

        // Load data from AI training set to make complaints realistic
        $trainingDataPath = base_path('ai-service/data/training_data.json');
        $kategoriMap = KategoriPengaduan::all()->keyBy('nama');
        
        $sampleData = [
            ['teks' => 'Jalan rusak parah', 'kategori' => 'Infrastruktur', 'sentimen' => 'Negatif', 'urgensi' => 'Perlu Perhatian']
        ];
        
        if (file_exists($trainingDataPath)) {
            $jsonData = json_decode(file_get_contents($trainingDataPath), true);
            if (is_array($jsonData) && count($jsonData) > 0) {
                $sampleData = $jsonData;
            }
        }

        $faker = \Faker\Factory::create('id_ID');
        $statuses = ['Diterima', 'Diverifikasi', 'Didisposisi', 'Diproses', 'Selesai', 'Ditolak'];
        
        for ($i = 0; $i < 150; $i++) {
            $sample = $sampleData[array_rand($sampleData)];
            
            $kecKeys = array_keys($kecamatanKelurahan);
            $kec = $kecKeys[array_rand($kecKeys)];
            $kel = $kecamatanKelurahan[$kec][array_rand($kecamatanKelurahan[$kec])];
            
            // Randomize status with weights (more towards Selesai for historical data)
            $statusRand = rand(1, 100);
            if ($statusRand <= 10) $status = 'Diterima';
            elseif ($statusRand <= 20) $status = 'Diverifikasi';
            elseif ($statusRand <= 30) $status = 'Didisposisi';
            elseif ($statusRand <= 50) $status = 'Diproses';
            elseif ($statusRand <= 55) $status = 'Ditolak';
            else $status = 'Selesai';

            // Randomize created_at (past 90 days)
            $createdAt = now()->subDays(rand(0, 90))->subHours(rand(0, 23))->subMinutes(rand(0, 59));
            
            // Limit text for title
            $judul = explode(' ', $sample['teks']);
            $judul = count($judul) > 6 ? implode(' ', array_slice($judul, 0, 6)) . '...' : $sample['teks'];

            $kategoriModel = $kategoriMap->get($sample['kategori']);
            $kategoriId = $kategoriModel ? $kategoriModel->id : 1;

            // Map category to Komisi ID
            $kategoriNama = $sample['kategori'];
            $komisiId = 1;
            switch ($kategoriNama) {
                case 'Keamanan':
                case 'Pelayanan Publik':
                    $komisiId = 1;
                    break;
                case 'Ekonomi':
                    $komisiId = 2;
                    break;
                case 'Infrastruktur':
                case 'Lingkungan':
                case 'Lingkungan Hidup':
                case 'Transportasi':
                    $komisiId = 3;
                    break;
                case 'Kesehatan':
                case 'Pendidikan':
                case 'Sosial':
                case 'Sosial & Kesejahteraan':
                    $komisiId = 4;
                    break;
                default:
                    $komisiId = 1;
            }

            $pengaduan = Pengaduan::create([
                'ticket_number' => 'SIAP-' . $createdAt->format('Ymd') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'nama_pelapor' => $faker->name,
                'nik' => $faker->nik,
                'jenis_kelamin' => rand(0, 1) ? 'Laki-laki' : 'Perempuan',
                'no_hp' => $faker->phoneNumber,
                'email' => $faker->unique()->safeEmail,
                'kecamatan' => $kec,
                'kelurahan' => $kel,
                'judul' => ucfirst($judul),
                'isi' => $sample['teks'],
                'kategori_id' => $kategoriId,
                'ai_kategori' => $sample['kategori'],
                'ai_confidence' => rand(75, 98) / 100,
                'ai_sentimen' => $sample['sentimen'],
                'ai_urgensi' => $sample['urgensi'],
                'status' => $status,
                'komisi_id' => in_array($status, ['Diterima', 'Ditolak']) ? null : $komisiId,
                'rating' => $status === 'Selesai' ? rand(3, 5) : null,
                'komentar_rating' => $status === 'Selesai' && rand(0, 1) ? 'Terima kasih atas pelayanannya yang cepat.' : null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            // Add history tracking based on status
            if ($status !== 'Diterima') {
                TindakLanjut::create([
                    'pengaduan_id' => $pengaduan->id,
                    'user_id' => $stafUsers[0]->id,
                    'status' => 'Diverifikasi',
                    'catatan' => 'Pengaduan telah diverifikasi kelengkapannya.',
                    'tanggal' => (clone $createdAt)->addHours(rand(1, 24)),
                ]);
            }
            if (in_array($status, ['Diproses', 'Selesai'])) {
                TindakLanjut::create([
                    'pengaduan_id' => $pengaduan->id,
                    'user_id' => $stafUsers[0]->id,
                    'status' => 'Diproses',
                    'catatan' => 'Sedang dalam koordinasi dengan dinas atau komisi terkait.',
                    'tanggal' => (clone $createdAt)->addDays(rand(3, 7)),
                ]);
            }
            if ($status === 'Selesai') {
                TindakLanjut::create([
                    'pengaduan_id' => $pengaduan->id,
                    'user_id' => $stafUsers[0]->id,
                    'status' => 'Selesai',
                    'catatan' => 'Aspirasi telah diselesaikan dan menjadi bahan RDP komisi. Terima kasih.',
                    'tanggal' => (clone $createdAt)->addDays(rand(7, 14)),
                ]);
            }
            if ($status === 'Ditolak') {
                TindakLanjut::create([
                    'pengaduan_id' => $pengaduan->id,
                    'user_id' => $stafUsers[0]->id,
                    'status' => 'Ditolak',
                    'catatan' => 'Mohon maaf, laporan diluar kewenangan atau mengandung unsur SARA.',
                    'tanggal' => (clone $createdAt)->addHours(rand(12, 48)),
                ]);
            }
        }

        // === JADWAL RAPAT ===
        for ($i = 0; $i < 5; $i++) {
            JadwalRapat::create([
                'nama' => 'Rapat ' . ['Paripurna', 'Komisi', 'Badan Anggaran', 'Badan Musyawarah', 'Dengar Pendapat'][$i],
                'komisi_id' => ($i % 4) + 1,
                'tanggal' => now()->subDays(rand(0, 30)),
                'waktu' => ['09:00', '10:00', '13:00', '14:00', '15:00'][$i],
                'lokasi' => 'Ruang Sidang ' . ['Utama', 'A', 'B', 'C', 'D'][$i],
                'agenda' => 'Pembahasan agenda rapat terkait program kerja ' . ['Komisi I', 'Komisi II', 'Komisi III', 'Komisi IV', 'Bersama'][$i],
            ]);
        }

        // === KEHADIRAN RAPAT ===
        $anggotaAll = AnggotaDprd::all();
        $rapatAll = JadwalRapat::all();
        foreach ($rapatAll as $rapat) {
            foreach ($anggotaAll as $anggota) {
                KehadiranRapat::create([
                    'jadwal_rapat_id' => $rapat->id,
                    'anggota_dprd_id' => $anggota->id,
                    'status' => ['Hadir', 'Hadir', 'Hadir', 'Tidak Hadir', 'Izin'][array_rand(['Hadir', 'Hadir', 'Hadir', 'Tidak Hadir', 'Izin'])],
                ]);
            }
        }

        // === KEGIATAN MANDIRI ===
        foreach ($anggotaAll as $anggota) {
            for ($i = 0; $i < rand(2, 5); $i++) {
                $jenisKegiatan = ['Reses', 'Kunjungan Lapangan', 'Sosialisasi Perda', 'Pertemuan Konstituen', 'Lainnya'];
                $kecKeys2 = array_keys($kecamatanKelurahan);
                KegiatanMandiri::create([
                    'anggota_dprd_id' => $anggota->id,
                    'jenis' => $jenisKegiatan[array_rand($jenisKegiatan)],
                    'tanggal' => now()->subDays(rand(1, 60)),
                    'lokasi' => 'Kecamatan ' . $kecKeys2[array_rand($kecKeys2)],
                    'deskripsi' => 'Kegiatan mandiri anggota DPRD berupa kunjungan dan dialog bersama masyarakat.',
                ]);
            }
        }

        // === BERITA ===
        $beritaData = [
            ['judul' => 'DPRD Kota Banjarmasin Gelar Rapat Paripurna', 'kategori' => 'Kegiatan', 'isi' => '<p>DPRD Kota Banjarmasin menggelar rapat paripurna dengan agenda pembahasan RAPBD 2026. Rapat dihadiri oleh seluruh anggota DPRD dan perwakilan pemerintah kota.</p>', 'status' => 'Published'],
            ['judul' => 'Sosialisasi Perda Baru tentang Pengelolaan Sampah', 'kategori' => 'Pengumuman', 'isi' => '<p>Komisi III DPRD Kota Banjarmasin melakukan sosialisasi Peraturan Daerah Nomor 5 Tahun 2025 tentang Pengelolaan Sampah kepada masyarakat di 5 kecamatan.</p>', 'status' => 'Published'],
            ['judul' => 'DPRD Terima Aspirasi Masyarakat terkait Infrastruktur', 'kategori' => 'Kegiatan', 'isi' => '<p>Anggota DPRD dari Komisi III menerima aspirasi masyarakat terkait perbaikan jalan dan jembatan di beberapa kelurahan. Aspirasi akan ditindaklanjuti dalam rapat komisi.</p>', 'status' => 'Published'],
        ];
        foreach ($beritaData as $b) {
            Berita::create(array_merge($b, [
                'user_id' => 1,
                'tanggal_publish' => now()->subDays(rand(1, 30)),
            ]));
        }

        // === SKOR KINERJA ===
        $periode = now()->format('Y-m');
        foreach ($anggotaAll as $anggota) {
            $kehadiran = rand(60, 100);
            $kegiatan = rand(2, 10);
            $respons = rand(50, 100);
            SkorKinerja::create([
                'anggota_dprd_id' => $anggota->id,
                'periode' => $periode,
                'kehadiran_persen' => $kehadiran,
                'kegiatan_count' => $kegiatan,
                'respons_rate' => $respons,
                'skor_total' => round(($kehadiran * 0.4) + (min($kegiatan * 10, 100) * 0.3) + ($respons * 0.3), 2),
            ]);
        }
    }
}
