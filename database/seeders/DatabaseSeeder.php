<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\PengampuKelas;
use App\Models\Pengumuman;
use App\Models\Siswa;
use App\Models\Tagihan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Semua akun contoh memakai kata sandi: password
        $buatUser = fn (string $nama, string $username, string $role) => User::unguarded(fn () => User::create([
            'name' => $nama,
            'username' => $username,
            'email' => $username . '@arrahma.test',
            'password' => Hash::make('password'),
            'role' => $role,
        ]));

        // Guru
        $rina = Guru::create([
            'user_id' => $buatUser('Rina Wulandari, S.Pd', '199001012015032001', 'guru')->id,
            'nip' => '199001012015032001', 'nama' => 'Rina Wulandari, S.Pd',
        ]);
        $dedi = Guru::create([
            'user_id' => $buatUser('Dedi Kurniawan, S.Si', '198805052012011002', 'guru')->id,
            'nip' => '198805052012011002', 'nama' => 'Dedi Kurniawan, S.Si',
        ]);

        // Kelas (Rina = wali kelas XI IPA 1)
        $ipa1 = Kelas::create(['nama' => 'XI IPA 1', 'tingkat' => 'XI', 'jurusan' => 'IPA', 'tahun_ajaran' => '2026/2027', 'wali_guru_id' => $rina->id]);
        $ipa2 = Kelas::create(['nama' => 'XI IPA 2', 'tingkat' => 'XI', 'jurusan' => 'IPA', 'tahun_ajaran' => '2026/2027', 'wali_guru_id' => $dedi->id]);

        // Mata pelajaran dan pengampu
        $mtk = MataPelajaran::create(['kode' => 'MTK', 'nama' => 'Matematika', 'kktp' => 75]);
        $fis = MataPelajaran::create(['kode' => 'FIS', 'nama' => 'Fisika', 'kktp' => 75]);

        $mtk1 = PengampuKelas::create(['guru_id' => $rina->id, 'mata_pelajaran_id' => $mtk->id, 'kelas_id' => $ipa1->id]);
        PengampuKelas::create(['guru_id' => $rina->id, 'mata_pelajaran_id' => $mtk->id, 'kelas_id' => $ipa2->id]);
        $fis1 = PengampuKelas::create(['guru_id' => $dedi->id, 'mata_pelajaran_id' => $fis->id, 'kelas_id' => $ipa1->id]);

        JadwalPelajaran::create(['pengampu_kelas_id' => $mtk1->id, 'hari' => 'Senin', 'jam_mulai' => '07:00', 'jam_selesai' => '08:30', 'ruangan' => 'R.201']);
        JadwalPelajaran::create(['pengampu_kelas_id' => $fis1->id, 'hari' => 'Selasa', 'jam_mulai' => '07:00', 'jam_selesai' => '08:30', 'ruangan' => 'Lab IPA']);

        // Siswa (NISN = nama pengguna untuk login)
        $nama = ['Ahmad Fauzi', 'Aisyah Putri', 'Budi Santoso', 'Citra Dewi', 'Dimas Pratama', 'Eka Lestari', 'Farhan Maulana', 'Gita Permata'];
        foreach ($nama as $i => $n) {
            $nisn = sprintf('00123456%02d', 78 + $i);
            Siswa::create([
                'user_id' => $buatUser($n, $nisn, 'siswa')->id,
                'kelas_id' => $i < 6 ? $ipa1->id : $ipa2->id,
                'nisn' => $nisn, 'nama' => $n,
            ]);
        }

        // Contoh tagihan dan pengumuman
        $ahmad = Siswa::where('nisn', '0012345678')->first();
        Tagihan::create(['siswa_id' => $ahmad->id, 'judul' => 'SPP Desember 2026', 'jenis' => 'spp', 'nominal' => 350000, 'jatuh_tempo' => '2026-12-31']);
        Pengumuman::create(['judul' => 'Jadwal PTS Ganjil', 'isi' => 'PTS dimulai 14 Desember, cek menu Ujian.']);
    }
}
