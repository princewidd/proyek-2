<?php

namespace Tests\Feature;

use App\Models\AkunGame;
use App\Models\Pembayaran;
use App\Models\TransaksiAkun;
use App\Models\User;
use App\Services\MidtransService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MidtransWebhookRaceConditionTest extends TestCase
{
    use RefreshDatabase;

    public function test_notifikasi_expire_duplikat_tidak_mengembalikan_stok_dua_kali(): void
    {
        $akun = AkunGame::create([
            'game' => 'Mobile Legends',
            'judul' => 'Akun Stok',
            'harga' => 50000,
            'status' => 'terjual',
            'multiple_quantity' => true,
            'quantity' => 1,
        ]);

        $transaksi = TransaksiAkun::create([
            'user_id' => User::factory()->create()->id,
            'akun_game_id' => $akun->id,
            'harga_final' => 50000,
            'status' => 'pending',
        ]);

        $pembayaran = Pembayaran::create([
            'transaksi_akun_id' => $transaksi->id,
            'kode_pembayaran' => 'PAY-DUP-1',
            'metode' => 'qris',
            'jumlah' => 50000,
            'status' => 'pending',
            'midtrans_order_id' => 'PAY-DUP-1',
        ]);

        $p1 = Pembayaran::findOrFail($pembayaran->id);
        $p2 = Pembayaran::findOrFail($pembayaran->id);

        MidtransService::terapkanStatus($p1, 'expire');
        MidtransService::terapkanStatus($p2, 'expire');

        $akun->refresh();
        $transaksi->refresh();
        $pembayaran->refresh();

        $this->assertSame('kadaluarsa', $pembayaran->status);
        $this->assertSame('batal', $transaksi->status);
        $this->assertSame(2, (int) $akun->quantity);
        $this->assertSame('tersedia', $akun->status);
    }
}
