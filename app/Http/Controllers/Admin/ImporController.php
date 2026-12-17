<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\NilaiSemester;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ImporController extends Controller
{
    public const PASSWORD_DEFAULT = 'password123';

    public function index()
    {
        $daftarTahun = TahunAjaran::orderByDesc('aktif')->orderByDesc('tanggal_mulai')->get();
        return view('admin.impor.index', compact('daftarTahun'));
    }

    public function template(string $jenis)
    {
        $kolom = match ($jenis) {
            'guru'  => ['nama', 'email', 'password', 'nip', 'jenis_kelamin', 'no_hp', 'alamat'],
            'siswa' => ['nama', 'email', 'password', 'nis', 'nisn', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'no_hp', 'alamat', 'rombel'],
            'nilai' => ['nis', 'kode_mapel', 'tugas', 'uts', 'uas'],
            default => abort(404),
        };

        $contoh = match ($jenis) {
            'guru'  => ['Ahmad Hidayat, S.Pd', 'ahmad.hidayat@arrahma.test', '', '199102022019031001', 'L', '081234567890', 'Jl. Pendidikan No. 1'],
            'siswa' => ['Nadia Putri', 'nadia.putri@arrahma.test', '', '2026001', '0012345699', 'P', 'Jakarta', '2009-05-12', '081298765432', 'Jl. Melati No. 5', 'XI IPA 1'],
            'nilai' => ['2026001', 'MTK', '85', '82', '88'],
        };

        return response()->streamDownload(function () use ($kolom, $contoh) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM untuk Excel
            fputcsv($out, $kolom);
            fputcsv($out, $contoh);
            fclose($out);
        }, "template-impor-{$jenis}.csv", [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function proses(Request $request)
    {
        $data = $request->validate([
            'jenis'           => ['required', 'in:guru,siswa,nilai'],
            'tahun_ajaran_id' => ['required_if:jenis,nilai', 'nullable', 'exists:tahun_ajarans,id'],
            'file'            => ['required', 'file', 'mimes:csv,txt,xlsx,xls,pdf', 'max:5120'],
        ], [
            'file.required'               => 'Pilih file yang akan diimpor.',
            'file.mimes'                  => 'Format file harus csv, xlsx, xls, atau pdf.',
            'file.max'                    => 'Ukuran file maksimal 5 MB.',
            'tahun_ajaran_id.required_if' => 'Pilih semester untuk impor nilai.',
        ]);

        $file = $request->file('file');
        $ext  = strtolower($file->getClientOriginalExtension());

        if ($ext !== 'csv' && $ext !== 'txt') {
            return back()->withInput()->with('error', 'Server PHP saat ini mendukung impor langsung format CSV (.csv). Silakan simpan template Excel/PDF Anda sebagai CSV UTF-8 lalu unggah kembali.');
        }

        $rows = $this->bacaCsv($file->getRealPath());
        if (count($rows) < 2) {
            return back()->withInput()->with('error', 'File kosong atau hanya berisi header kolom.');
        }

        $header = array_map(fn ($h) => strtolower(trim((string) $h)), array_shift($rows));
        $berhasil = 0;
        $gagal = [];

        foreach ($rows as $idx => $baris) {
            $noBaris = $idx + 2;
            if (count(array_filter($baris, fn ($v) => trim((string) $v) !== '')) === 0) {
                continue;
            }
            $row = [];
            foreach ($header as $i => $key) {
                if ($key !== '') {
                    $row[$key] = isset($baris[$i]) ? trim((string) $baris[$i]) : '';
                }
            }

            try {
                match ($data['jenis']) {
                    'guru'  => $this->imporGuru($row),
                    'siswa' => $this->imporSiswa($row),
                    'nilai' => $this->imporNilai($row, (int) $data['tahun_ajaran_id']),
                };
                $berhasil++;
            } catch (\Throwable $e) {
                $gagal[] = "Baris {$noBaris}: {$e->getMessage()}";
            }
        }

        return redirect()->route('admin.impor.index')->with('hasil_impor', [
            'jenis'    => $data['jenis'],
            'berhasil' => $berhasil,
            'gagal'    => $gagal,
        ])->with('success', "Proses impor selesai: {$berhasil} data berhasil diproses.");
    }

    private function bacaCsv(string $path): array
    {
        $content = file_get_contents($path);
        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);
        $lines = preg_split("/\r\n|\n|\r/", trim($content));
        if (empty($lines)) {
            return [];
        }

        $delimiter = substr_count($lines[0], ';') > substr_count($lines[0], ',') ? ';' : ',';
        return array_map(fn ($l) => str_getcsv($l, $delimiter), $lines);
    }

    private function imporGuru(array $row): void
    {
        if (empty($row['nama']) || empty($row['email'])) {
            throw new \RuntimeException('Kolom nama dan email wajib diisi.');
        }
        if (User::where('email', $row['email'])->exists()) {
            throw new \RuntimeException("Email {$row['email']} sudah terdaftar.");
        }
        $nip = $row['nip'] ?? null;
        if ($nip && Guru::where('nip', $nip)->exists()) {
            throw new \RuntimeException("NIP {$nip} sudah terdaftar.");
        }

        DB::transaction(function () use ($row, $nip) {
            $username = $nip ?: $row['email'];
            if (User::where('username', $username)->exists()) {
                $username = $row['email'];
            }

            $user = User::create([
                'name'     => $row['nama'],
                'username' => $username,
                'email'    => $row['email'],
                'password' => Hash::make(! empty($row['password']) ? $row['password'] : self::PASSWORD_DEFAULT),
                'role'     => 'guru',
            ]);

            Guru::create([
                'user_id'       => $user->id,
                'nip'           => $nip ?: null,
                'nama'          => $row['nama'],
                'jenis_kelamin' => in_array(strtoupper($row['jenis_kelamin'] ?? ''), ['L', 'P']) ? strtoupper($row['jenis_kelamin']) : null,
                'telepon'       => ($row['no_hp'] ?? null) ?: null,
                'no_hp'         => ($row['no_hp'] ?? null) ?: null,
                'alamat'        => ($row['alamat'] ?? null) ?: null,
            ]);
        });
    }

    private function imporSiswa(array $row): void
    {
        if (empty($row['nama']) || empty($row['email'])) {
            throw new \RuntimeException('Kolom nama dan email wajib diisi.');
        }
        if (User::where('email', $row['email'])->exists()) {
            throw new \RuntimeException("Email {$row['email']} sudah terdaftar.");
        }

        $nis  = $row['nis'] ?: null;
        $nisn = $row['nisn'] ?: null;
        if ($nis && Siswa::where('nis', $nis)->exists()) {
            throw new \RuntimeException("NIS {$nis} sudah terdaftar.");
        }
        if ($nisn && Siswa::where('nisn', $nisn)->exists()) {
            throw new \RuntimeException("NISN {$nisn} sudah terdaftar.");
        }

        $kelasId = null;
        if (! empty($row['rombel'])) {
            $kelasId = Kelas::where('nama', $row['rombel'])->value('id');
        }

        DB::transaction(function () use ($row, $nis, $nisn, $kelasId) {
            $username = $nisn ?: ($nis ?: $row['email']);
            if (User::where('username', $username)->exists()) {
                $username = $row['email'];
            }

            $user = User::create([
                'name'     => $row['nama'],
                'username' => $username,
                'email'    => $row['email'],
                'password' => Hash::make(! empty($row['password']) ? $row['password'] : self::PASSWORD_DEFAULT),
                'role'     => 'siswa',
            ]);

            Siswa::create([
                'user_id'       => $user->id,
                'kelas_id'      => $kelasId,
                'nis'           => $nis,
                'nisn'          => $nisn,
                'nama'          => $row['nama'],
                'jenis_kelamin' => in_array(strtoupper($row['jenis_kelamin'] ?? ''), ['L', 'P']) ? strtoupper($row['jenis_kelamin']) : null,
                'tempat_lahir'  => ($row['tempat_lahir'] ?? null) ?: null,
                'tanggal_lahir' => ! empty($row['tanggal_lahir']) ? $row['tanggal_lahir'] : null,
                'no_hp'         => ($row['no_hp'] ?? null) ?: null,
                'alamat'        => ($row['alamat'] ?? null) ?: null,
            ]);
        });
    }

    private function imporNilai(array $row, int $tahunAjaranId): void
    {
        if (empty($row['nis']) || empty($row['kode_mapel'])) {
            throw new \RuntimeException('Kolom nis dan kode_mapel wajib diisi.');
        }

        $siswa = Siswa::where('nis', $row['nis'])->orWhere('nisn', $row['nis'])->first();
        if (! $siswa) {
            throw new \RuntimeException("Siswa dengan NIS/NISN {$row['nis']} tidak ditemukan.");
        }

        $mapel = MataPelajaran::where('kode', strtoupper($row['kode_mapel']))->first();
        if (! $mapel) {
            throw new \RuntimeException("Kode mapel {$row['kode_mapel']} tidak ditemukan.");
        }

        $tugas = (float) ($row['tugas'] ?? 0);
        $uts   = (float) ($row['uts'] ?? 0);
        $uas   = (float) ($row['uas'] ?? 0);
        foreach ([$tugas, $uts, $uas] as $n) {
            if ($n < 0 || $n > 100) {
                throw new \RuntimeException('Nilai harus berada di rentang 0-100.');
            }
        }

        NilaiSemester::updateOrCreate(
            [
                'siswa_id'        => $siswa->id,
                'mapel_id'        => $mapel->id,
                'tahun_ajaran_id' => $tahunAjaranId,
            ],
            [
                'tugas' => $tugas,
                'uts'   => $uts,
                'uas'   => $uas,
                'akhir' => NilaiSemester::hitungAkhir($tugas, $uts, $uas),
            ]
        );
    }
}
