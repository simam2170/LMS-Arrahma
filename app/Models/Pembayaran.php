<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    public const BANKS = [
        'bca' => 'BCA Virtual Account',
        'bni' => 'BNI Virtual Account',
        'bri' => 'BRI Virtual Account',
    ];

    protected $table = 'pembayarans';

    protected $fillable = [
        'tagihan_id', 'order_id', 'metode', 'bank', 'va_number', 'biller_code',
        'payment_type', 'transaction_id', 'transaction_status', 'midtrans_payload',
        'nominal', 'bukti', 'status', 'dibayar_pada', 'kadaluarsa_pada',
        'diverifikasi_oleh', 'catatan_admin',
    ];

    protected $casts = [
        'dibayar_pada'     => 'datetime',
        'kadaluarsa_pada'  => 'datetime',
        'midtrans_payload' => 'array',
    ];

    public function diverifikasiOleh()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class, 'tagihan_id');
    }

    public function qrUrl(): ?string
    {
        foreach ((array) ($this->midtrans_payload['actions'] ?? []) as $action) {
            if (($action['name'] ?? '') === 'generate-qr-code' && ! empty($action['url'])) {
                return $action['url'];
            }
        }

        return null;
    }
}
