<?php

namespace App\Services;

use App\Models\AkunGame;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService
{
    public static function aktif(): bool
    {
        return (bool) config('midtrans.server_key') && (bool) config('midtrans.client_key');
    }

    public static function boot(): void
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$clientKey = config('midtrans.client_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized = (bool) config('midtrans.is_sanitized');
        Config::$is3ds = (bool) config('midtrans.is_3ds');
    }

    public static function snapToken(Pembayaran $pembayaran): ?string
    {
        if (! self::aktif()) {
            return null;
        }

        self::boot();

        $user = $pembayaran->transaksiAkun?->user ?? $pembayaran->pesananJoki?->user;

        $namaItem = $pembayaran->transaksiAkun?->akunGame?->judul
            ?? (($pembayaran->pesananJoki?->paketJoki?->nama_paket ?? '').' '.($pembayaran->pesananJoki?->paketJoki?->game ?? ''));
        $namaItem = trim($namaItem) ?: 'Pembayaran Pesanan';
        $namaItem = mb_substr($namaItem, 0, 50);

        $params = [
            'transaction_details' => [
                'order_id' => $pembayaran->kode_pembayaran,
                'gross_amount' => (int) $pembayaran->jumlah,
            ],
            'item_details' => [
                [
                    'id' => (string) ($pembayaran->transaksi_akun_id ?? $pembayaran->pesanan_joki_id),
                    'price' => (int) $pembayaran->jumlah,
                    'quantity' => 1,
                    'name' => $namaItem,
                ],
            ],
            'customer_details' => [
                'first_name' => $user?->name ?? 'Pelanggan',
                'email' => $user?->email ?? 'pelanggan@zeroshop.test',
            ],
        ];

        try {
            return Snap::getSnapToken($params);
        } catch (\Throwable $e) {
            Log::error('Midtrans snap token gagal: '.$e->getMessage());

            return null;
        }
    }

    public static function sinkronStatus(Pembayaran $pembayaran): Pembayaran
    {
        if (! self::aktif() || ! $pembayaran->midtrans_order_id) {
            return $pembayaran;
        }

        self::boot();

        try {
            $status = Transaction::status($pembayaran->midtrans_order_id);
            $status = is_array($status) ? (object) $status : $status;

            self::terapkanStatus(
                $pembayaran,
                $status->transaction_status ?? null,
                $status->fraud_status ?? null
            );

            return $pembayaran;
        } catch (\Throwable $e) {
            return $pembayaran;
        }
    }

    public static function terapkanStatus(Pembayaran $pembayaran, ?string $transactionStatus, ?string $fraudStatus = null): void
    {
        if ($transactionStatus === null) {
            return;
        }

        DB::transaction(function () use ($pembayaran, $transactionStatus, $fraudStatus) {
            $pembayaran = Pembayaran::whereKey($pembayaran->id)->lockForUpdate()->first();

            if (! $pembayaran) {
                return;
            }

            $statusLama = $pembayaran->status;
            $targetStatus = match (true) {
                $transactionStatus === 'settlement' => 'paid',
                $transactionStatus === 'capture' && $fraudStatus !== 'challenge' => 'paid',
                in_array($transactionStatus, ['cancel', 'deny'], true) => 'gagal',
                $transactionStatus === 'expire' => 'kadaluarsa',
                default => null,
            };

            if ($targetStatus === null) {
                $pembayaran->update(['midtrans_status' => $transactionStatus]);

                return;
            }

            if (in_array($statusLama, ['paid', 'gagal', 'kadaluarsa', 'batal'], true)) {
                if ($pembayaran->midtrans_status !== $transactionStatus) {
                    $pembayaran->update(['midtrans_status' => $transactionStatus]);
                }

                return;
            }

            $pembayaran->midtrans_status = $transactionStatus;
            $pembayaran->status = $targetStatus;
            $pembayaran->save();

            if ($targetStatus === 'paid') {
                $pembayaran->transaksiAkun?->update(['status' => 'proses']);
                $pembayaran->pesananJoki?->update(['status' => 'proses']);

                return;
            }

            $transaksi = $pembayaran->transaksiAkun;
            if ($transaksi && $transaksi->status !== 'batal') {
                $transaksi->update(['status' => 'batal']);
            }

            $pesanan = $pembayaran->pesananJoki;
            if ($pesanan && $pesanan->status !== 'batal') {
                $pesanan->update(['status' => 'batal']);
            }

            if ($statusLama === 'pending') {
                self::kembalikanStok($pembayaran);
            }
        });
    }

    private static function kembalikanStok(Pembayaran $pembayaran): void
    {
        $akunId = $pembayaran->transaksiAkun?->akun_game_id;

        if (! $akunId) {
            return;
        }

        $akun = AkunGame::whereKey($akunId)->lockForUpdate()->first();

        if (! $akun) {
            return;
        }

        if ($akun->multiple_quantity) {
            $akun->update([
                'quantity' => (int) $akun->quantity + 1,
                'status' => 'tersedia',
            ]);
        } else {
            $akun->update(['status' => 'tersedia']);
        }
    }
}
