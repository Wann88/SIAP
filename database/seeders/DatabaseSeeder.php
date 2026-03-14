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

        $judulPengaduan = [
            ['judul' => 'Jalan Rusak di Kelurahan Sungai Miai', 'isi' => 'Jalan di depan RT 05 RW 02 Kelurahan Sungai Miai sangat rusak dan berlubang. Sudah beberapa bulan tidak ada perbaikan. Mohon segera ditindaklanjuti karena membahayakan pengendara.', 'kategori_id' => 1, 'sentimen' => 'Perlu Perhatian'],
            ['judul' => 'Sampah Menumpuk di Pasar Lama', 'isi' => 'Tumpukan sampah di sekitar Pasar Lama sudah sangat mengganggu. Bau tidak sedap menyebar ke pemukiman warga. Sudah dilaporkan ke kelurahan tapi belum ada tindakan.', 'kategori_id' => 5, 'sentimen' => 'Darurat'],
            ['judul' => 'Puskesmas Kekurangan Obat', 'isi' => 'Puskesmas di Kecamatan Banjarmasin Selatan sering kehabisan obat-obatan dasar. Warga terpaksa membeli di apotek dengan harga mahal.', 'kategori_id' => 2, 'sentimen' => 'Perlu Perhatian'],
            ['judul' => 'Lampu Jalan Mati', 'isi' => 'Lampu penerangan jalan di Jl. A. Yani Km 2 mati sudah 2 minggu. Area menjadi gelap dan rawan kecelakaan serta kriminalitas.', 'kategori_id' => 1, 'sentimen' => 'Normal'],
            ['judul' => 'Banjir Rutin di Kelurahan Basirih', 'isi' => 'Setiap hujan deras, Kelurahan Basirih selalu terendam banjir. Drainase tersumbat dan tidak pernah dibersihkan. Mohon perhatian serius dari DPRD.', 'kategori_id' => 5, 'sentimen' => 'Darurat'],
            ['judul' => 'Keamanan di Gang Sempit', 'isi' => 'Beberapa kali terjadi pencurian di gang-gang sempit kelurahan kami. Kami mohon perhatian pihak terkait untuk meningkatkan patrol keamanan.', 'kategori_id' => 4, 'sentimen' => 'Perlu Perhatian'],
            ['judul' => 'Pelayanan Administrasi Lambat', 'isi' => 'Mengurus surat keterangan di kelurahan membutuhkan waktu berhari-hari. Pelayanannya sangat lambat dan petugas sering tidak ada di tempat.', 'kategori_id' => 7, 'sentimen' => 'Normal'],
            ['judul' => 'Bantuan Sosial Tidak Tepat Sasaran', 'isi' => 'Banyak warga miskin yang tidak mendapat bantuan sosial, sementara yang mampu justru menerima. Mohon data penerima bantuan diperbarui.', 'kategori_id' => 6, 'sentimen' => 'Perlu Perhatian'],
        ];

        $statuses = ['Diterima', 'Diverifikasi', 'Didisposisi', 'Diproses', 'Selesai'];

        foreach ($judulPengaduan as $idx => $p) {
            $kecKeys = array_keys($kecamatanKelurahan);
            $kec = $kecKeys[array_rand($kecKeys)];
            $kel = $kecamatanKelurahan[$kec][array_rand($kecamatanKelurahan[$kec])];
            $status = $statuses[array_rand($statuses)];

            $pengaduan = Pengaduan::create([
                'ticket_number' => 'SIAP-' . now()->format('Ymd') . '-' . str_pad($idx + 1, 4, '0', STR_PAD_LEFT),
                'nama_pelapor' => 'Warga ' . ($idx + 1),
                'nik' => '637101010180' . str_pad($idx + 10, 4, '0', STR_PAD_LEFT),
                'jenis_kelamin' => $idx % 2 == 0 ? 'Laki-laki' : 'Perempuan',
                'no_hp' => '08' . rand(1000000000, 9999999999),
                'email' => 'warga' . ($idx + 1) . '@gmail.com',
                'kecamatan' => $kec,
                'kelurahan' => $kel,
                'judul' => $p['judul'],
                'isi' => $p['isi'],
                'kategori_id' => $p['kategori_id'],
                'ai_kategori' => KategoriPengaduan::find($p['kategori_id'])->nama,
                'ai_confidence' => rand(75, 98) / 100,
                'ai_sentimen' => $p['sentimen'],
                'ai_urgensi' => $p['sentimen'],
                'status' => $status,
                'komisi_id' => rand(1, 4),
                'rating' => $status === 'Selesai' ? rand(3, 5) : null,
            ]);

            // Add follow-up for non-Diterima
            if ($status !== 'Diterima') {
                TindakLanjut::create([
                    'pengaduan_id' => $pengaduan->id,
                    'user_id' => $stafUsers[0]->id,
                    'status' => 'Diverifikasi',
                    'catatan' => 'Pengaduan telah diverifikasi dan diteruskan.',
                    'tanggal' => now()->subDays(rand(1, 10)),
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
