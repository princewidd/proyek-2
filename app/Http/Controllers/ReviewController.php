<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function store(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        $pembayaran->load([
            'transaksiAkun.akunGame',
            'transaksiAkun.review',
            'pesananJoki.paketJoki',
            'pesananJoki.review',
        ]);

        $order = $pembayaran->order();

        abort_unless($order !== null && $order->user_id === $request->user()->id, 403);
        abort_unless($order->status === 'selesai', 403);

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['nullable', 'string', 'max:1000'],
        ]);

        $komentar = trim((string) ($data['komentar'] ?? ''));

        $sudahAda = DB::transaction(function () use ($order, $pembayaran, $request, $data, $komentar): bool {
            $lockedOrder = $order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            $exists = Review::query()
                ->where('reviewable_type', $lockedOrder->getMorphClass())
                ->where('reviewable_id', $lockedOrder->id)
                ->exists();

            if ($exists) {
                return true;
            }

            $lockedOrder->review()->create([
                'user_id' => $request->user()->id,
                'item_title' => $pembayaran->nama_item,
                'rating' => (int) $data['rating'],
                'komentar' => $komentar !== '' ? $komentar : null,
            ]);

            return false;
        });

        if ($sudahAda) {
            return back()->withErrors(['review' => 'Pesanan ini sudah pernah diberi ulasan.']);
        }

        return back()->with('sukses', 'Terima kasih! Ulasan kamu berhasil dikirim.');
    }
}
