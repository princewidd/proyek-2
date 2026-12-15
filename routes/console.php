<?php

use App\Models\AkunGame;
use App\Models\Pembayaran;
use App\Models\PesananJoki;
use App\Models\TransaksiAkun;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('pesanan:auto-expire', function () {
    $batasWaktu = now()->subHours(24);
    $jumlahExpired = 0;

    Pembayaran::where('status', 'pending')
        ->where('created_at', '<=', $batasWaktu)
        ->chunkById(50, function ($daftarPembayaran) use (&$jumlahExpired) {
            foreach ($daftarPembayaran as $item) {
                DB::transaction(function () use ($item, &$jumlahExpired) {
                    $bayar = Pembayaran::whereKey($item->id)->lockForUpdate()->first();

                    if (! $bayar || $bayar->status !== 'pending') {
                        return;
                    }

                    $bayar->update(['status' => 'kadaluarsa']);

                    if ($bayar->transaksi_akun_id) {
                        $trx = TransaksiAkun::whereKey($bayar->transaksi_akun_id)->lockForUpdate()->first();
                        if ($trx && $trx->status === 'pending') {
                            $trx->update(['status' => 'batal']);

                            $akun = AkunGame::whereKey($trx->akun_game_id)->lockForUpdate()->first();
                            if ($akun) {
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
                    }

                    if ($bayar->pesanan_joki_id) {
                        $joki = PesananJoki::whereKey($bayar->pesanan_joki_id)->lockForUpdate()->first();
                        if ($joki && $joki->status === 'pending') {
                            $joki->update(['status' => 'batal']);
                        }
                    }

                    $jumlahExpired++;
                });
            }
        });

    $this->info("Selesai: {$jumlahExpired} pesanan kedaluwarsa telah dibatalkan dan stok dikembalikan.");
})->purpose('Batalkan otomatis pesanan pending yang melewati batas 24 jam');

Schedule::command('pesanan:auto-expire')->hourly();
