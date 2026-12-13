<?php

namespace Tests\Feature;

use App\Models\AkunGame;
use App\Models\PaketJoki;
use App\Models\Pembayaran;
use App\Models\PesananJoki;
use App\Models\TransaksiAkun;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PembayaranVerifikasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);
    }

    private function pembayaranJoki(string $status = 'menunggu_verifikasi', ?string $bukti = 'bukti-pembayaran/bukti.png'): array
    {
        $pelanggan = User::factory()->create();
        $paket = PaketJoki::create([
            'nama_paket' => 'Push Mythic',
            'game' => 'Mobile Legends',
            'harga' => 100000,
        ]);
        $pesanan = PesananJoki::create([
            'user_id' => $pelanggan->id,
            'paket_joki_id' => $paket->id,
            'status' => 'pending',
        ]);
        $pembayaran = Pembayaran::create([
            'pesanan_joki_id' => $pesanan->id,
            'kode_pembayaran' => 'PAY-VERIF'.$pesanan->id,
            'metode' => 'bank',
            'jumlah' => 100000,
            'status' => $status,
            'bukti' => $bukti,
        ]);

        if ($bukti) {
            Storage::disk('public')->put($bukti, 'isi');
        }

        return [$pesanan, $pembayaran, $pelanggan];
    }

    public function test_admin_memverifikasi_bukti_joki()
    {
        [$pesanan, $pembayaran] = $this->pembayaranJoki();

        $this->actingAs($this->admin())
            ->patch(route('admin.pembayaran.verifikasi', $pembayaran))
            ->assertRedirect();

        $this->assertSame('paid', $pembayaran->fresh()->status);
        $this->assertSame('proses', $pesanan->fresh()->status);
    }

    public function test_admin_memverifikasi_bukti_akun()
    {
        $akun = AkunGame::create([
            'game' => 'Mobile Legends',
            'judul' => 'Akun Mythic',
            'harga' => 500000,
            'status' => 'terjual',
            'quantity' => 1,
        ]);
        $transaksi = TransaksiAkun::create([
            'user_id' => User::factory()->create()->id,
            'akun_game_id' => $akun->id,
            'harga_final' => 500000,
            'status' => 'pending',
        ]);
        $pembayaran = Pembayaran::create([
            'transaksi_akun_id' => $transaksi->id,
            'kode_pembayaran' => 'PAY-VERIFAKUN'.$transaksi->id,
            'metode' => 'bank',
            'jumlah' => 500000,
            'status' => 'menunggu_verifikasi',
            'bukti' => 'bukti-pembayaran/akun.png',
        ]);
        Storage::disk('public')->put('bukti-pembayaran/akun.png', 'isi');

        $this->actingAs($this->admin())
            ->patch(route('admin.pembayaran.verifikasi', $pembayaran))
            ->assertRedirect();

        $this->assertSame('paid', $pembayaran->fresh()->status);
        $this->assertSame('proses', $transaksi->fresh()->status);
    }

    public function test_admin_menolak_bukti()
    {
        [, $pembayaran] = $this->pembayaranJoki();

        $this->actingAs($this->admin())
            ->patch(route('admin.pembayaran.tolak', $pembayaran), [
                'alasan_tolak' => 'Bukti tidak jelas.',
            ])
            ->assertRedirect();

        $pembayaran->refresh();

        $this->assertSame('pending', $pembayaran->status);
        $this->assertNull($pembayaran->bukti);
        $this->assertSame('Bukti tidak jelas.', $pembayaran->alasan_tolak);
        Storage::disk('public')->assertMissing('bukti-pembayaran/bukti.png');
    }

    public function test_verifikasi_tanpa_bukti_ditolak()
    {
        [, $pembayaran] = $this->pembayaranJoki('pending', null);

        $this->actingAs($this->admin())
            ->patch(route('admin.pembayaran.verifikasi', $pembayaran))
            ->assertStatus(422);
    }

    public function test_tolak_setelah_lunas_ditolak()
    {
        [, $pembayaran] = $this->pembayaranJoki('paid');

        $this->actingAs($this->admin())
            ->patch(route('admin.pembayaran.tolak', $pembayaran), [
                'alasan_tolak' => 'Terlambat.',
            ])
            ->assertStatus(422);
    }

    public function test_pelanggan_tidak_dapat_memverifikasi()
    {
        [, $pembayaran, $pelanggan] = $this->pembayaranJoki();

        $this->actingAs($pelanggan)
            ->patch(route('admin.pembayaran.verifikasi', $pembayaran))
            ->assertForbidden();
    }

    public function test_dashboard_admin_memuat_data_bukti()
    {
        $this->pembayaranJoki();

        $this->actingAs($this->admin())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Lihat Bukti')
            ->assertSee("'/admin/pembayaran/' + selectedOrder.pembayaran_id + '/verifikasi'", false)
            ->assertSee('bukti-pembayaran');
    }

    public function test_verifikasi_saat_status_bukan_menunggu_verifikasi_ditolak()
    {
        [, $pembayaran] = $this->pembayaranJoki('paid');

        $this->actingAs($this->admin())
            ->patch(route('admin.pembayaran.verifikasi', $pembayaran))
            ->assertStatus(422);
    }

    public function test_non_admin_tidak_dapat_menolak_bukti()
    {
        [, $pembayaran, $pelanggan] = $this->pembayaranJoki();

        $this->actingAs($pelanggan)
            ->patch(route('admin.pembayaran.tolak', $pembayaran))
            ->assertForbidden();
    }

    public function test_status_pesanan_on_hold_tidak_menandai_pembayaran_bank_lunas()
    {
        [$pesanan, $pembayaran] = $this->pembayaranJoki('pending');

        $this->actingAs($this->admin())
            ->patchJson(route('admin.orders.status', ['joki', $pesanan->id]), ['status' => 'menunggu_verifikasi'])
            ->assertOk();

        $this->assertSame('pending', $pembayaran->fresh()->status);
    }

    public function test_status_pesanan_proses_tidak_menandai_pembayaran_bank_lunas()
    {
        [$pesanan, $pembayaran] = $this->pembayaranJoki('pending');

        $this->actingAs($this->admin())
            ->patchJson(route('admin.orders.status', ['joki', $pesanan->id]), ['status' => 'proses'])
            ->assertOk();

        $this->assertSame('pending', $pembayaran->fresh()->status);
    }
}
