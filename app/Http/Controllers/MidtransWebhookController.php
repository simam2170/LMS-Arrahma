<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Services\MidtransService;
use Illuminate\Http\Request;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request, MidtransService $midtrans)
    {
        $payload = $request->all();

        if (! $midtrans->verifySignature($payload)) {
            return response()->json(['message' => 'Signature tidak valid.'], 403);
        }

        $pembayaran = Pembayaran::where('order_id', $payload['order_id'] ?? '')->first();
        if (! $pembayaran) {
            return response()->json(['message' => 'Transaksi tidak ditemukan.'], 404);
        }

        $midtrans->applyNotification($pembayaran, $payload);

        return response()->json(['ok' => true]);
    }
}
