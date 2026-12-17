<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Siswa;
use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    private function siswa(): Siswa
    {
        $siswa = auth()->user()->siswa;
        abort_if(! $siswa, 403, 'Akun ini belum terhubung ke data siswa.');
        return $siswa;
    }

    public function index()
    {
        $siswa = $this->siswa();

        $tagihans = Tagihan::where('siswa_id', $siswa->id)
            ->orderBy('jatuh_tempo')
            ->get();

        $riwayat = Pembayaran::with('tagihan')
            ->whereHas('tagihan', fn ($q) => $q->where('siswa_id', $siswa->id))
            ->latest()
            ->get();

        $belum = $tagihans->where('status', 'belum')->sum('nominal');
        $lunas = $tagihans->where('status', 'lunas')->sum('nominal');
        $jatuhTempoTerdekat = $tagihans->where('status', 'belum')->sortBy('jatuh_tempo')->first()?->jatuh_tempo?->format('d M') ?? '–';

        return view('siswa.pembayaran', compact('tagihans', 'riwayat', 'belum', 'lunas', 'jatuhTempoTerdekat'));
    }

    public function bayar(Request $request, Tagihan $tagihan)
    {
        $siswa = $this->siswa();
        abort_unless($tagihan->siswa_id === $siswa->id, 403);

        if ($tagihan->status !== 'belum') {
            return back()->withErrors(['pembayaran' => 'Tagihan ini sudah dibayar atau sedang menunggu verifikasi.']);
        }

        $data = $request->validate([
            'metode' => ['required', 'in:va,qris,manual'],
            'bukti'  => [$request->input('metode') === 'manual' ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'metode.required' => 'Pilih metode pembayaran.',
            'bukti.required'  => 'Unggah bukti transfer untuk pembayaran manual.',
            'bukti.mimes'     => 'Bukti harus berupa gambar (JPG/PNG) atau PDF.',
            'bukti.max'       => 'Ukuran bukti maksimal 5 MB.',
        ]);

        $buktiPath = $request->hasFile('bukti')
            ? $request->file('bukti')->store('pembayaran', 'local')
            : null;

        DB::transaction(function () use ($tagihan, $data, $buktiPath) {
            Pembayaran::create([
                'tagihan_id'   => $tagihan->id,
                'metode'       => $data['metode'],
                'nominal'      => $tagihan->nominal,
                'bukti'        => $buktiPath,
                'status'       => 'menunggu',
                'dibayar_pada' => now(),
            ]);

            $tagihan->update(['status' => 'menunggu']);
        });

        return back()->with('success', "Konfirmasi pembayaran untuk \"{$tagihan->judul}\" dikirim dan menunggu verifikasi.");
    }

    public function kuitansi(Tagihan $tagihan)
    {
        $siswa = $this->siswa();
        abort_unless($tagihan->siswa_id === $siswa->id && $tagihan->status === 'lunas', 404);

        $pembayaran = $tagihan->pembayarans()->where('status', 'berhasil')->latest()->first()
            ?? $tagihan->pembayarans()->latest()->first();

        $teks = "KUITANSI PEMBAYARAN - LMS MA AR-RAHMA\n"
            . "========================================\n"
            . "Nama Siswa   : {$siswa->nama}\n"
            . "NISN         : " . ($siswa->nisn ?? '-') . "\n"
            . "Tagihan      : {$tagihan->judul}\n"
            . "Jenis        : " . strtoupper($tagihan->jenis) . "\n"
            . "Nominal      : Rp " . number_format($tagihan->nominal, 0, ',', '.') . "\n"
            . "Metode       : " . strtoupper($pembayaran->metode ?? '-') . "\n"
            . "Tanggal Bayar: " . ($pembayaran?->dibayar_pada?->format('d/m/Y H:i') ?? $tagihan->updated_at->format('d/m/Y H:i')) . "\n"
            . "Status       : LUNAS\n";

        return response($teks, 200, [
            'Content-Type'        => 'text/plain; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="kuitansi-' . $tagihan->id . '.txt"',
        ]);
    }
}
