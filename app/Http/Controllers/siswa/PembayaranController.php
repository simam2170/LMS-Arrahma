<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Siswa;
use App\Models\Tagihan;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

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

        $tagihans = Tagihan::with(['sesiSpp', 'pembayaranTerbaru'])
            ->where('siswa_id', $siswa->id)
            ->where(function ($q) {
                $q->whereNull('sesi_spp_id')
                  ->orWhereHas('sesiSpp', fn ($s) => $s->where('status', 'aktif'))
                  ->orWhere('status', Tagihan::STATUS_LUNAS);
            })
            ->orderBy('jatuh_tempo')
            ->get();

        $riwayat = Pembayaran::with('tagihan')
            ->whereHas('tagihan', fn ($q) => $q->where('siswa_id', $siswa->id))
            ->latest()
            ->get();

        $belum = $tagihans->where('status', Tagihan::STATUS_BELUM_DIBAYAR)->sum('nominal');
        $lunas = $tagihans->where('status', Tagihan::STATUS_LUNAS)->sum('nominal');
        $jatuhTempoTerdekat = $tagihans
            ->where('status', Tagihan::STATUS_BELUM_DIBAYAR)
            ->sortBy('jatuh_tempo')
            ->first()?->jatuh_tempo?->format('d M') ?? '–';

        return view('siswa.pembayaran', compact('tagihans', 'riwayat', 'belum', 'lunas', 'jatuhTempoTerdekat'));
    }

    public function bayar(Request $request, Tagihan $tagihan, MidtransService $midtrans)
    {
        $siswa = $this->siswa();
        abort_unless($tagihan->siswa_id === $siswa->id, 403);

        if ($tagihan->sesiSpp && $tagihan->sesiSpp->status !== 'aktif') {
            return back()->withErrors(['pembayaran' => 'Sesi pembayaran SPP ini sudah ditutup oleh admin.']);
        }

        if ($tagihan->status === Tagihan::STATUS_LUNAS) {
            return back()->withErrors(['pembayaran' => 'Tagihan ini sudah lunas.']);
        }

        $data = $request->validate([
            'metode' => ['required', 'in:va,qris'],
            'bank'   => [$request->input('metode') === 'va' ? 'required' : 'nullable', 'in:bca,bni,bri'],
            'bukti'  => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'metode.required' => 'Pilih metode pembayaran.',
            'bank.required'   => 'Pilih bank Virtual Account.',
            'bukti.mimes'     => 'Bukti harus berupa gambar (JPG/PNG) atau PDF.',
            'bukti.max'       => 'Ukuran bukti maksimal 5 MB.',
        ]);

        $orderId = 'SPP-' . $tagihan->id . '-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4));

        try {
            $res = $data['metode'] === 'va'
                ? $midtrans->chargeVa($tagihan, $data['bank'], $orderId)
                : $midtrans->chargeQris($tagihan, $orderId);
        } catch (\Throwable $e) {
            Log::error('Midtrans payment charge failed', [
                'tagihan_id' => $tagihan->id,
                'order_id'   => $orderId,
                'metode'     => $data['metode'],
                'error'      => $e->getMessage(),
            ]);
            return back()->withErrors(['pembayaran' => 'Pembayaran gagal diproses. Coba sesaat lagi atau hubungi admin.']);
        }

        $buktiPath = $request->hasFile('bukti')
            ? $request->file('bukti')->store('pembayaran', 'local')
            : null;

        $sudahUploadBukti = $buktiPath !== null;

        DB::transaction(function () use ($tagihan, $data, $orderId, $res, $buktiPath, $sudahUploadBukti) {
            Pembayaran::create([
                'tagihan_id'         => $tagihan->id,
                'order_id'           => $orderId,
                'metode'             => $data['metode'],
                'bank'               => $data['metode'] === 'va' ? $data['bank'] : null,
                'va_number'          => $res['va_number'],
                'biller_code'        => $res['biller_code'],
                'payment_type'       => $res['payment_type'],
                'transaction_id'     => $res['transaction_id'],
                'transaction_status' => $res['transaction_status'],
                'midtrans_payload'   => $res['raw'],
                'nominal'            => $tagihan->nominal,
                'bukti'              => $buktiPath,
                'status'             => $sudahUploadBukti ? 'berhasil' : 'menunggu',
                'dibayar_pada'       => $sudahUploadBukti ? now() : null,
                'kadaluarsa_pada'    => $res['kadaluarsa_pada'],
            ]);

            if ($sudahUploadBukti) {
                $tagihan->update(['status' => Tagihan::STATUS_LUNAS]);
            }
        });

        if ($sudahUploadBukti) {
            return back()->with('success', "Pembayaran dan bukti untuk \"{$tagihan->judul}\" berhasil dikirim. Status tagihan: Lunas.");
        }

        $pesan = $data['metode'] === 'va'
            ? 'Nomor Virtual Account ' . strtoupper($data['bank']) . ' (' . $res['va_number'] . ') berhasil dibuat. Silakan lakukan pembayaran lalu unggah bukti bayar.'
            : 'Kode QRIS berhasil dibuat. Silakan pindai QR lalu unggah bukti bayar.';

        return back()->with('success', $pesan);
    }

    public function cekStatus(Tagihan $tagihan, MidtransService $midtrans)
    {
        $siswa = $this->siswa();
        abort_unless($tagihan->siswa_id === $siswa->id, 403);

        $pembayaran = $tagihan->pembayaranTerbaru;
        if (! $pembayaran || ! $pembayaran->order_id) {
            return back()->withErrors(['pembayaran' => 'Pembayaran gagal diproses. Coba sesaat lagi atau hubungi admin.']);
        }

        try {
            $statusPayload = $midtrans->checkStatus($pembayaran->order_id);
            $midtrans->applyNotification($pembayaran, $statusPayload);
        } catch (\Throwable $e) {
            Log::error('Midtrans check status failed', [
                'tagihan_id' => $tagihan->id,
                'order_id'   => $pembayaran->order_id,
                'error'      => $e->getMessage(),
            ]);
            return back()->withErrors(['pembayaran' => 'Pembayaran gagal diproses. Coba sesaat lagi atau hubungi admin.']);
        }

        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }

    public function unggahBukti(Request $request, Tagihan $tagihan)
    {
        $siswa = $this->siswa();
        abort_unless($tagihan->siswa_id === $siswa->id, 403);

        if ($tagihan->status === Tagihan::STATUS_LUNAS) {
            return back()->withErrors(['pembayaran' => 'Tagihan ini sudah berstatus Lunas.']);
        }

        $pembayaranAktif = $tagihan->pembayaranTerbaru;
        if (! $pembayaranAktif || $pembayaranAktif->status === 'ditolak' || (! $pembayaranAktif->va_number && ! $pembayaranAktif->qrUrl())) {
            return back()->withErrors(['pembayaran' => 'Silakan klik Bayar Sekarang untuk membuat Virtual Account atau QRIS terlebih dahulu.']);
        }

        $request->validate([
            'bukti' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'bukti.required' => 'Pilih file bukti pembayaran.',
            'bukti.mimes'    => 'Bukti harus berupa gambar (JPG/PNG) atau PDF.',
            'bukti.max'      => 'Ukuran bukti maksimal 5 MB.',
        ]);

        $path = $request->file('bukti')->store('pembayaran', 'local');

        DB::transaction(function () use ($tagihan, $path) {
            $pembayaran = $tagihan->pembayaranTerbaru;

            if ($pembayaran) {
                $pembayaran->update([
                    'bukti'        => $path,
                    'status'       => 'berhasil',
                    'dibayar_pada' => $pembayaran->dibayar_pada ?? now(),
                ]);
            } else {
                Pembayaran::create([
                    'tagihan_id'   => $tagihan->id,
                    'metode'       => 'va',
                    'nominal'      => $tagihan->nominal,
                    'bukti'        => $path,
                    'status'       => 'berhasil',
                    'dibayar_pada' => now(),
                ]);
            }

            $tagihan->update([
                'status'        => Tagihan::STATUS_LUNAS,
                'catatan_admin' => null,
            ]);
        });

        return back()->with('success', "Bukti pembayaran untuk \"{$tagihan->judul}\" berhasil diunggah. Status tagihan kini Lunas.");
    }
}
