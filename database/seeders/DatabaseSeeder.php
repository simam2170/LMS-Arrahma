<?php

namespace Database\Seeders;

use App\Models\BobotNilai;
use App\Models\Guru;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Materi;
use App\Models\Notifikasi;
use App\Models\PengajuanIzin;
use App\Models\PengampuKelas;
use App\Models\Pengumuman;
use App\Models\SesiSpp;
use App\Models\Siswa;
use App\Models\SoalUjian;
use App\Models\Tagihan;
use App\Models\TahunAjaran;
use App\Models\Tugas;
use App\Models\TujuanPembelajaran;
use App\Models\Ujian;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Semua akun contoh memakai kata sandi: password
        $buatUser = fn (string $nama, string $username, string $role) => User::unguarded(fn () => User::create([
            'name'     => $nama,
            'username' => $username,
            'email'    => $username . '@arrahma.test',
            'password' => Hash::make('password'),
            'role'     => $role,
        ]));

        // Admin
        $admin = $buatUser('Administrator LMS', 'admin', 'admin');

        // Tahun Ajaran aktif
        $ta = TahunAjaran::create([
            'nama'            => '2026/2027',
            'semester'        => 'Ganjil',
            'tanggal_mulai'   => '2026-07-13',
            'tanggal_selesai' => '2026-12-23',
            'aktif'           => true,
        ]);

        // Guru
        $userRina = $buatUser('Rina Wulandari, S.Pd', '199001012015032001', 'guru');
        $rina = Guru::create([
            'user_id'       => $userRina->id,
            'nip'           => '199001012015032001',
            'nama'          => 'Rina Wulandari, S.Pd',
            'jenis_kelamin' => 'P',
            'no_hp'         => '081234560001',
        ]);

        $userDedi = $buatUser('Dedi Kurniawan, S.Si', '198805052012011002', 'guru');
        $dedi = Guru::create([
            'user_id'       => $userDedi->id,
            'nip'           => '198805052012011002',
            'nama'          => 'Dedi Kurniawan, S.Si',
            'jenis_kelamin' => 'L',
            'no_hp'         => '081234560002',
        ]);

        // Kelas (Rina = wali kelas XI IPA 1)
        $ipa1 = Kelas::create([
            'nama'            => 'XI IPA 1',
            'tingkat'         => 'XI',
            'jurusan'         => 'IPA',
            'tahun_ajaran'    => '2026/2027',
            'tahun_ajaran_id' => $ta->id,
            'wali_guru_id'    => $rina->id,
            'wali_kelas_id'   => $userRina->id,
        ]);
        $ipa2 = Kelas::create([
            'nama'            => 'XI IPA 2',
            'tingkat'         => 'XI',
            'jurusan'         => 'IPA',
            'tahun_ajaran'    => '2026/2027',
            'tahun_ajaran_id' => $ta->id,
            'wali_guru_id'    => $dedi->id,
            'wali_kelas_id'   => $userDedi->id,
        ]);

        // Mata pelajaran, TP, dan pengampu
        $mtk = MataPelajaran::create(['kode' => 'MTK', 'nama' => 'Matematika', 'kelompok' => 'Wajib', 'fase' => 'F', 'kktp' => 75]);
        $fis = MataPelajaran::create(['kode' => 'FIS', 'nama' => 'Fisika', 'kelompok' => 'Peminatan', 'fase' => 'F', 'kktp' => 75]);

        $tpMtk = TujuanPembelajaran::create([
            'mata_pelajaran_id' => $mtk->id,
            'tingkat'           => 'XI',
            'kode'              => 'TP-MTK-11.1',
            'deskripsi'         => 'Menentukan komposisi fungsi dan invers fungsi aljabar',
            'urutan_atp'        => 1,
        ]);

        $mtk1 = PengampuKelas::create(['guru_id' => $rina->id, 'mata_pelajaran_id' => $mtk->id, 'kelas_id' => $ipa1->id]);
        PengampuKelas::create(['guru_id' => $rina->id, 'mata_pelajaran_id' => $mtk->id, 'kelas_id' => $ipa2->id]);
        $fis1 = PengampuKelas::create(['guru_id' => $dedi->id, 'mata_pelajaran_id' => $fis->id, 'kelas_id' => $ipa1->id]);

        BobotNilai::create(['pengampu_kelas_id' => $mtk1->id, 'formatif' => 20, 'sumatif' => 40, 'tugas' => 25, 'kehadiran' => 15, 'kktp' => 75]);
        BobotNilai::create(['pengampu_kelas_id' => $fis1->id, 'formatif' => 20, 'sumatif' => 40, 'tugas' => 25, 'kehadiran' => 15, 'kktp' => 75]);

        JadwalPelajaran::create(['pengampu_kelas_id' => $mtk1->id, 'hari' => 'Senin', 'jam_mulai' => '07:00', 'jam_selesai' => '08:30', 'ruangan' => 'R.201']);
        JadwalPelajaran::create(['pengampu_kelas_id' => $fis1->id, 'hari' => 'Selasa', 'jam_mulai' => '07:00', 'jam_selesai' => '08:30', 'ruangan' => 'Lab IPA']);

        // Siswa (NISN = nama pengguna untuk login)
        $nama = ['Ahmad Fauzi', 'Aisyah Putri', 'Budi Santoso', 'Citra Dewi', 'Dimas Pratama', 'Eka Lestari', 'Farhan Maulana', 'Gita Permata'];
        foreach ($nama as $i => $n) {
            $nisn = sprintf('00123456%02d', 78 + $i);
            $nis  = sprintf('2026%03d', $i + 1);
            $uSiswa = $buatUser($n, $nisn, 'siswa');
            Siswa::create([
                'user_id'       => $uSiswa->id,
                'kelas_id'      => $i < 6 ? $ipa1->id : $ipa2->id,
                'nis'           => $nis,
                'nisn'          => $nisn,
                'nama'          => $n,
                'jenis_kelamin' => $i % 2 === 0 ? 'L' : 'P',
            ]);
        }

        // Contoh materi, tugas, ujian, tagihan, notifikasi, pengumuman, izin
        Materi::create([
            'pengampu_kelas_id'      => $mtk1->id,
            'tujuan_pembelajaran_id' => $tpMtk->id,
            'judul'                  => 'Pengantar Fungsi Komposisi & Invers',
            'bab'                    => 'Bab 1 – Fungsi',
            'jenis'                  => 'tautan',
            'tautan'                 => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'rilis_pada'             => now()->subDay(),
            'status'                 => 'terbit',
        ]);

        Tugas::create([
            'pengampu_kelas_id' => $mtk1->id,
            'judul'             => 'Latihan Soal Fungsi Komposisi',
            'deskripsi'         => 'Kerjakan soal latihan 1-5 di buku paket lalu unggah hasilnya.',
            'jenis'             => 'individu',
            'tenggat'           => now()->addDays(3),
        ]);

        $ujianMtk = Ujian::create([
            'pengampu_kelas_id'  => $mtk1->id,
            'nama'               => 'Kuis Harian: Fungsi Komposisi',
            'jenis'              => 'kuis',
            'mulai_pada'         => now()->subHour(),
            'selesai_pada'       => now()->addDays(7),
            'durasi_menit'       => 20,
            'acak_soal'          => true,
            'acak_jawaban'       => true,
            'wajib_fullscreen'   => true,
            'deteksi_pindah_tab' => true,
            'blokir_salin'       => true,
            'status'             => 'terbit',
        ]);

        SoalUjian::create([
            'mata_pelajaran_id' => $mtk->id,
            'ujian_id'          => $ujianMtk->id,
            'pertanyaan'        => 'Jika f(x) = 2x + 1 dan g(x) = x², maka (f∘g)(x) = ...',
            'jenis'             => 'pilihan_ganda',
            'pilihan'           => ['2x² + 1', '4x² + 1', '(2x + 1)²', '2x + 1', 'x² + 2'],
            'kunci'             => '0',
            'bobot'             => 20,
            'kesulitan'         => 'mudah',
            'kompetensi_dasar'  => '3.1 Fungsi Komposisi',
        ]);
        SoalUjian::create([
            'mata_pelajaran_id' => $mtk->id,
            'ujian_id'          => $ujianMtk->id,
            'pertanyaan'        => 'Jika f(x) = x + 3 dan g(x) = 2x, nilai (g∘f)(2) adalah ...',
            'jenis'             => 'pilihan_ganda',
            'pilihan'           => ['7', '10', '13', '5', '8'],
            'kunci'             => '1',
            'bobot'             => 20,
            'kesulitan'         => 'sedang',
            'kompetensi_dasar'  => '3.1 Fungsi Komposisi',
        ]);

        $ahmad = Siswa::where('nisn', '0012345678')->first();
        $sesiSpp = SesiSpp::create([
            'judul'           => 'SPP Desember 2026',
            'bulan'           => 12,
            'tahun'           => 2026,
            'tahun_ajaran_id' => $ta->id,
            'kelas_id'        => null,
            'nominal'         => 350000,
            'jatuh_tempo'     => '2026-12-31',
            'status'          => 'aktif',
            'keterangan'      => 'Pembayaran SPP bulan Desember 2026 seluruh siswa.',
            'dibuat_oleh'     => $admin->id,
        ]);
        foreach (Siswa::all() as $sw) {
            Tagihan::create([
                'siswa_id'    => $sw->id,
                'sesi_spp_id' => $sesiSpp->id,
                'judul'       => $sesiSpp->judul,
                'jenis'       => 'spp',
                'nominal'     => $sesiSpp->nominal,
                'jatuh_tempo' => $sesiSpp->jatuh_tempo,
                'status'      => Tagihan::STATUS_BELUM_DIBAYAR,
            ]);
        }
        Tagihan::create(['siswa_id' => $ahmad->id, 'judul' => 'Kegiatan P5 Semester Ganjil', 'jenis' => 'kegiatan', 'nominal' => 150000, 'jatuh_tempo' => '2026-12-25', 'status' => Tagihan::STATUS_BELUM_DIBAYAR]);

        Notifikasi::create([
            'user_id' => $ahmad->user_id,
            'jenis'   => 'tugas',
            'judul'   => 'Tugas baru: Latihan Soal Fungsi Komposisi',
            'isi'     => 'Matematika · Tenggat 3 hari lagi',
        ]);
        Notifikasi::create([
            'user_id' => $ahmad->user_id,
            'jenis'   => 'ujian',
            'judul'   => 'Kuis Harian: Fungsi Komposisi sedang dibuka',
            'isi'     => 'Durasi 20 menit, segera kerjakan di menu Ujian',
        ]);

        PengajuanIzin::create([
            'siswa_id'   => Siswa::where('nisn', '0012345682')->first()->id,
            'jenis'      => 'sakit',
            'tanggal'    => now()->toDateString(),
            'keterangan' => 'Demam tinggi, ada surat dokter',
            'status'     => 'menunggu',
        ]);

        Pengumuman::create([
            'judul'          => 'Jadwal PTS Ganjil',
            'kategori'       => 'Ujian',
            'isi'            => 'PTS dimulai sesuai jadwal terpusat, cek menu Ujian secara berkala.',
            'status'         => 'Terbit',
            'tanggal_terbit' => now(),
            'dibuat_oleh'    => $admin->id,
        ]);
    }
}
