<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Notifikasi;
use App\Models\Pembayaran;
use App\Models\SesiSpp;
use App\Models\Siswa;
use App\Models\Tagihan;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SppController extends Controller
{
    public function index()
    {
        $daftar = SesiSpp::with(['tahunAjaran', 'kelas', 'pembuat'])
            ->withCount([
                'tagihans as total_tagihan',
                'tagihans as belum_count' => fn ($q) => $q->where('status', Tagihan::STATUS_BELUM_DIBAYAR),
                'tagihans as lunas_count' => fn ($q) => $q->where('status', Tagihan::STATUS_LUNAS),
            ])
            ->orderByDesc('tahun')
            ->orderByDesc('bulan')
            ->latest()
            ->get();

        $totalLunas = Tagihan::where('status', Tagihan::STATUS_LUNAS)->count();
        $totalBelum = Tagihan::where('status', Tagihan::STATUS_BELUM_DIBAYAR)->count();

        return view('admin.spp.index', compact('daftar', 'totalLunas', 'totalBelum'));
    }

    public function create()
    {
        $daftarTahun  = TahunAjaran::orderByDesc('aktif')->orderByDesc('tanggal_mulai')->get();
        $daftarRombel = Kelas::with('tahunAjaran')->orderBy('tingkat')->orderBy('nama')->get();

        return view('admin.spp.create', compact('daftarTahun', 'daftarRombel'));
    }

    public function store(Request $request)
    {
        $data = $this->validateSesi($request);
        $data['dibuat_oleh'] = auth('admin')->id();

        $sesi = DB::transaction(function () use ($data) {
            $sesi = SesiSpp::create($data);

            $siswas = Siswa::when($sesi->kelas_id, fn ($q) => $q->where('kelas_id', $sesi->kelas_id))->get();

            foreach ($siswas as $siswa) {
                Tagihan::firstOrCreate(
                    ['sesi_spp_id' => $sesi->id, 'siswa_id' => $siswa->id],
                    [
                        'judul'       => $sesi->judul,
                        'jenis'       => 'spp',
                        'nominal'     => $sesi->nominal,
                        'jatuh_tempo' => $sesi->jatuh_tempo,
                        'status'      => Tagihan::STATUS_BELUM_DIBAYAR,
                    ]
                );

                if ($siswa->user_id) {
                    Notifikasi::create([
                        'user_id' => $siswa->user_id,
                        'jenis'   => 'pengumuman',
                        'judul'   => 'Tagihan SPP Baru: ' . $sesi->judul,
                        'isi'     => 'Nominal Rp ' . number_format($sesi->nominal, 0, ',', '.') . ' · Jatuh tempo ' . $sesi->jatuh_tempo->format('d M Y'),
                    ]);
                }
            }

            return $sesi;
        });

        return redirect()->route('admin.spp.show', $sesi)
            ->with('success', "Sesi penagihan \"{$sesi->judul}\" berhasil dibuka untuk {$sesi->tagihans()->count()} siswa.");
    }

    public function show(Request $request, SesiSpp $spp)
    {
        $spp->load(['tahunAjaran', 'kelas']);

        $statusFilter = $request->query('status');
        $kelasFilter  = $request->query('kelas_id');
        $cari         = trim((string) $request->query('q', ''));

        $semuaTagihan = Tagihan::where('sesi_spp_id', $spp->id)->get();
        $rekap = [
            'total'         => $semuaTagihan->count(),
            'belum_dibayar' => $semuaTagihan->where('status', Tagihan::STATUS_BELUM_DIBAYAR)->count(),
            'lunas'         => $semuaTagihan->where('status', Tagihan::STATUS_LUNAS)->count(),
            'nominal_lunas' => $semuaTagihan->where('status', Tagihan::STATUS_LUNAS)->sum('nominal'),
        ];

        $tagihans = Tagihan::with(['siswa.kelas', 'pembayaranTerbaru'])
            ->where('sesi_spp_id', $spp->id)
            ->when($statusFilter && in_array($statusFilter, [
                Tagihan::STATUS_BELUM_DIBAYAR,
                Tagihan::STATUS_LUNAS,
            ], true), fn ($q) => $q->where('status', $statusFilter))
            ->when($kelasFilter, fn ($q) => $q->whereHas('siswa', fn ($s) => $s->where('kelas_id', $kelasFilter)))
            ->when($cari !== '', fn ($q) => $q->whereHas('siswa', fn ($s) => $s
                ->where('nama', 'like', "%{$cari}%")
                ->orWhere('nisn', 'like', "%{$cari}%")
                ->orWhere('nis', 'like', "%{$cari}%")))
            ->get()
            ->sortBy(fn ($t) => $t->siswa->nama ?? '')
            ->values();

        $daftarRombel = Kelas::orderBy('tingkat')->orderBy('nama')->get();

        return view('admin.spp.show', compact('spp', 'tagihans', 'rekap', 'daftarRombel', 'statusFilter', 'kelasFilter', 'cari'));
    }

    public function edit(SesiSpp $spp)
    {
        $daftarTahun  = TahunAjaran::orderByDesc('aktif')->orderByDesc('tanggal_mulai')->get();
        $daftarRombel = Kelas::with('tahunAjaran')->orderBy('tingkat')->orderBy('nama')->get();

        return view('admin.spp.edit', compact('spp', 'daftarTahun', 'daftarRombel'));
    }

    public function update(Request $request, SesiSpp $spp)
    {
        $data = $this->validateSesi($request);

        DB::transaction(function () use ($spp, $data) {
            $spp->update($data);

            // Sinkronkan tagihan yang belum dibayar bila judul/nominal/jatuh tempo diperbarui
            $spp->tagihans()
                ->where('status', Tagihan::STATUS_BELUM_DIBAYAR)
                ->update([
                    'judul'       => $spp->judul,
                    'nominal'     => $spp->nominal,
                    'jatuh_tempo' => $spp->jatuh_tempo,
                ]);
        });

        return redirect()->route('admin.spp.index')->with('success', 'Sesi penagihan SPP berhasil diperbarui.');
    }

    public function toggleStatus(SesiSpp $spp)
    {
        $baru = $spp->status === 'aktif' ? 'tutup' : 'aktif';
        $spp->update(['status' => $baru]);

        return back()->with('success', "Status sesi \"{$spp->judul}\" diubah menjadi " . ($baru === 'aktif' ? 'Aktif' : 'Ditutup') . '.');
    }

    public function destroy(SesiSpp $spp)
    {
        if ($spp->tagihans()->where('status', '!=', Tagihan::STATUS_BELUM_DIBAYAR)->exists()) {
            return back()->with('error', 'Sesi SPP tidak bisa dihapus karena sudah ada transaksi pembayaran dari siswa.');
        }

        $spp->delete();
        return redirect()->route('admin.spp.index')->with('success', 'Sesi penagihan SPP berhasil dihapus.');
    }

    public function verifikasi(Request $request, Tagihan $tagihan)
    {
        $data = $request->validate([
            'keputusan'     => ['required', 'in:setujui,tolak'],
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($tagihan, $data) {
            /** @var Tagihan $locked */
            $locked = Tagihan::lockForUpdate()->findOrFail($tagihan->id);
            $pembayaran = $locked->pembayarans()->latest()->first();
            $adminId = auth('admin')->id();

            if ($data['keputusan'] === 'setujui') {
                $locked->update([
                    'status'        => Tagihan::STATUS_LUNAS,
                    'catatan_admin' => $data['catatan_admin'] ?? null,
                ]);

                if ($pembayaran) {
                    $pembayaran->update([
                        'status'            => 'berhasil',
                        'dibayar_pada'      => $pembayaran->dibayar_pada ?? now(),
                        'diverifikasi_oleh' => $adminId,
                        'catatan_admin'     => $data['catatan_admin'] ?? null,
                    ]);
                } else {
                    Pembayaran::create([
                        'tagihan_id'        => $locked->id,
                        'metode'            => 'manual',
                        'nominal'           => $locked->nominal,
                        'status'            => 'berhasil',
                        'dibayar_pada'      => now(),
                        'diverifikasi_oleh' => $adminId,
                        'catatan_admin'     => $data['catatan_admin'] ?? 'Disetujui langsung oleh admin.',
                    ]);
                }

                if ($locked->siswa?->user_id) {
                    Notifikasi::create([
                        'user_id' => $locked->siswa->user_id,
                        'jenis'   => 'pengumuman',
                        'judul'   => 'Pembayaran Lunas: ' . $locked->judul,
                        'isi'     => 'Pembayaran SPP Anda telah diverifikasi dan disetujui admin.',
                    ]);
                }
            } else {
                $locked->update([
                    'status'        => Tagihan::STATUS_BELUM_DIBAYAR,
                    'catatan_admin' => $data['catatan_admin'] ?? 'Pembayaran ditolak oleh admin.',
                ]);

                if ($pembayaran) {
                    $pembayaran->update([
                        'status'            => 'ditolak',
                        'diverifikasi_oleh' => $adminId,
                        'catatan_admin'     => $data['catatan_admin'] ?? 'Pembayaran ditolak oleh admin.',
                    ]);
                }

                if ($locked->siswa?->user_id) {
                    Notifikasi::create([
                        'user_id' => $locked->siswa->user_id,
                        'jenis'   => 'pengumuman',
                        'judul'   => 'Pembayaran Ditolak: ' . $locked->judul,
                        'isi'     => $data['catatan_admin'] ?? 'Silakan lakukan pembayaran ulang atau unggah bukti yang valid.',
                    ]);
                }
            }
        });

        $pesan = $data['keputusan'] === 'setujui'
            ? "Tagihan \"{$tagihan->judul}\" disetujui dan berstatus Lunas."
            : "Pembayaran untuk \"{$tagihan->judul}\" ditolak dan dikembalikan ke Belum Dibayar.";

        return back()->with('success', $pesan);
    }

    public function bukti(Pembayaran $pembayaran)
    {
        abort_unless($pembayaran->bukti && Storage::disk('local')->exists($pembayaran->bukti), 404, 'Bukti pembayaran tidak ditemukan.');

        return response()->file(Storage::disk('local')->path($pembayaran->bukti));
    }

    private function validateSesi(Request $request): array
    {
        return $request->validate([
            'judul'           => ['required', 'string', 'max:150'],
            'bulan'           => ['required', 'integer', 'min:1', 'max:12'],
            'tahun'           => ['required', 'integer', 'min:2020', 'max:2100'],
            'tahun_ajaran_id' => ['nullable', 'exists:tahun_ajarans,id'],
            'kelas_id'        => ['nullable', 'exists:kelas,id'],
            'nominal'         => ['required', 'integer', 'min:1000'],
            'jatuh_tempo'     => ['required', 'date'],
            'status'          => ['required', 'in:aktif,tutup'],
            'keterangan'      => ['nullable', 'string', 'max:1000'],
        ], [
            'judul.required'       => 'Judul sesi SPP wajib diisi.',
            'bulan.required'       => 'Bulan wajib dipilih.',
            'tahun.required'       => 'Tahun wajib diisi.',
            'nominal.required'     => 'Nominal SPP wajib diisi.',
            'nominal.min'          => 'Nominal SPP minimal Rp 1.000.',
            'jatuh_tempo.required' => 'Tanggal jatuh tempo wajib diisi.',
        ]);
    }
}
