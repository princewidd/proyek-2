<?php

namespace Tests\Feature;

use App\Models\AkunGame;
use App\Models\Pembayaran;
use App\Models\TransaksiAkun;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminKirimAkunTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);
    }

    private function transaksiDenganPembayaran(string $statusPembayaran = 'pending', string $metode = 'bank'): TransaksiAkun
    {
        $akun = AkunGame::create([
            'game' => 'Mobile Legends',
            'judul' => 'Akun Sultan',
            'harga' => 150000,
            'status' => 'terjual',
            'quantity' => 1,
        ]);

        $transaksi = TransaksiAkun::create([
            'user_id' => User::factory()->create()->id,
            'akun_game_id' => $akun->id,
            'harga_final' => 150000,
            'status' => 'pending',
        ]);

        Pembayaran::create([
            'transaksi_akun_id' => $transaksi->id,
            'kode_pembayaran' => 'PAY-AKN-'.$transaksi->id,
            'metode' => $metode,
            'jumlah' => 150000,
            'status' => $statusPembayaran,
        ]);

        return $transaksi;
    }

    public function test_admin_tidak_bisa_kirim_akun_sebelum_pembayaran_lunas(): void
    {
        $transaksi = $this->transaksiDenganPembayaran('menunggu_verifikasi');

        $this->actingAs($this->admin())
            ->post(route('admin.orders.kirim-akun', $transaksi), [
                'email_akun' => 'buyer@mail.com',
                'password_akun' => 'rahasia123',
            ])
            ->assertStatus(422);

        $transaksi->refresh();
        $this->assertSame('pending', $transaksi->status);
        $this->assertNull($transaksi->akun_dikirim_at);
        $this->assertDatabaseHas('pembayaran', [
            'transaksi_akun_id' => $transaksi->id,
            'status' => 'menunggu_verifikasi',
        ]);
    }

    public function test_admin_bisa_kirim_akun_setelah_pembayaran_lunas(): void
    {
        $transaksi = $this->transaksiDenganPembayaran('paid');

        $this->actingAs($this->admin())
            ->post(route('admin.orders.kirim-akun', $transaksi), [
                'email_akun' => 'buyer@mail.com',
                'password_akun' => 'rahasia123',
            ])
            ->assertRedirect(route('dashboard', ['tab' => 'dashboard']));

        $transaksi->refresh();
        $this->assertSame('selesai', $transaksi->status);
        $this->assertNotNull($transaksi->akun_dikirim_at);
        $this->assertSame('buyer@mail.com', $transaksi->email_akun);
    }
}
