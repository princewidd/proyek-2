<?php

namespace Tests\Feature;

use App\Models\AkunGame;
use App\Models\PaketJoki;
use App\Models\Pembayaran;
use App\Models\PesananJoki;
use App\Models\TransaksiAkun;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PembayaranBuktiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function pembayaranBank(string $status = 'pending'): array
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
            'kode_pembayaran' => 'PAY-BUKTI'.$pesanan->id,
            'metode' => 'bank',
            'jumlah' => 100000,
            'status' => $status,
        ]);

        return [$pembayaran, $pelanggan];
    }

    public function test_pemilik_dapat_mengunggah_bukti_bank()
    {
        [$pembayaran, $pelanggan] = $this->pembayaranBank();

        $this->actingAs($pelanggan)
            ->post(route('pembayaran.bukti', $pembayaran), [
                'bukti' => UploadedFile::fake()->create('bukti.png', 100, 'image/png'),
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $pembayaran->refresh();

        $this->assertSame('menunggu_verifikasi', $pembayaran->status);
        $this->assertNotNull($pembayaran->bukti);
        Storage::disk('public')->assertExists($pembayaran->bukti);
    }

    public function test_bukan_pemilik_tidak_dapat_mengunggah_bukti()
    {
        [$pembayaran] = $this->pembayaranBank();
        $orangLain = User::factory()->create();

        $this->actingAs($orangLain)
            ->post(route('pembayaran.bukti', $pembayaran), [
                'bukti' => UploadedFile::fake()->create('bukti.png', 100, 'image/png'),
            ])
            ->assertForbidden();

        $this->assertNull($pembayaran->fresh()->bukti);
    }

    public function test_metode_qris_tidak_dapat_mengunggah_bukti()
    {
        [$pembayaran, $pelanggan] = $this->pembayaranBank();
        $pembayaran->update(['metode' => 'qris']);

        $this->actingAs($pelanggan)
            ->post(route('pembayaran.bukti', $pembayaran), [
                'bukti' => UploadedFile::fake()->create('bukti.png', 100, 'image/png'),
            ])
            ->assertForbidden();
    }

    public function test_pembayaran_lunas_tidak_dapat_mengunggah_bukti()
    {
        [$pembayaran, $pelanggan] = $this->pembayaranBank('paid');

        $this->actingAs($pelanggan)
            ->post(route('pembayaran.bukti', $pembayaran), [
                'bukti' => UploadedFile::fake()->create('bukti.png', 100, 'image/png'),
            ])
            ->assertForbidden();
    }

    public function test_file_tidak_valid_ditolak()
    {
        [$pembayaran, $pelanggan] = $this->pembayaranBank();

        $this->actingAs($pelanggan)
            ->post(route('pembayaran.bukti', $pembayaran), [
                'bukti' => UploadedFile::fake()->create('bukti.txt', 10, 'text/plain'),
            ])
            ->assertSessionHasErrors('bukti');

        $this->assertSame('pending', $pembayaran->fresh()->status);
        $this->assertNull($pembayaran->fresh()->bukti);
    }

    public function test_unggah_ulang_menghapus_file_lama()
    {
        [$pembayaran, $pelanggan] = $this->pembayaranBank();

        $this->actingAs($pelanggan)
            ->post(route('pembayaran.bukti', $pembayaran), [
                'bukti' => UploadedFile::fake()->create('lama.png', 100, 'image/png'),
            ]);

        $lama = $pembayaran->fresh()->bukti;
        Storage::disk('public')->assertExists($lama);

        $this->actingAs($pelanggan)
            ->post(route('pembayaran.bukti', $pembayaran), [
                'bukti' => UploadedFile::fake()->create('baru.png', 100, 'image/png'),
            ]);

        $baru = $pembayaran->fresh()->bukti;

        $this->assertNotSame($lama, $baru);
        Storage::disk('public')->assertMissing($lama);
        Storage::disk('public')->assertExists($baru);
    }

    public function test_halaman_pembayaran_menampilkan_rekening_dan_form_upload()
    {
        [$pembayaran, $pelanggan] = $this->pembayaranBank();

        $this->actingAs($pelanggan)
            ->get(route('pembayaran.show', $pembayaran))
            ->assertOk()
            ->assertSee('BCA')
            ->assertSee('1234567890')
            ->assertSee('Unggah Bukti');
    }

    public function test_pembayaran_batal_tidak_dapat_mengunggah_bukti()
    {
        [$pembayaran, $pelanggan] = $this->pembayaranBank('batal');

        $this->actingAs($pelanggan)
            ->post(route('pembayaran.bukti', $pembayaran), [
                'bukti' => UploadedFile::fake()->create('bukti.png', 100, 'image/png'),
            ])
            ->assertForbidden();

        $this->assertNull($pembayaran->fresh()->bukti);
        $this->assertSame('batal', $pembayaran->fresh()->status);
    }

    public function test_file_lebih_dari_2mb_ditolak()
    {
        [$pembayaran, $pelanggan] = $this->pembayaranBank();

        $this->actingAs($pelanggan)
            ->post(route('pembayaran.bukti', $pembayaran), [
                'bukti' => UploadedFile::fake()->create('besar.png', 3000, 'image/png'),
            ])
            ->assertSessionHasErrors('bukti');

        $this->assertNull($pembayaran->fresh()->bukti);
        $this->assertSame('pending', $pembayaran->fresh()->status);
    }

    public function test_unggah_ulang_tidak_valid_mempertahankan_bukti_lama()
    {
        [$pembayaran, $pelanggan] = $this->pembayaranBank();

        $this->actingAs($pelanggan)
            ->post(route('pembayaran.bukti', $pembayaran), [
                'bukti' => UploadedFile::fake()->create('lama.png', 100, 'image/png'),
            ]);

        $lama = $pembayaran->fresh()->bukti;

        $this->actingAs($pelanggan)
            ->post(route('pembayaran.bukti', $pembayaran), [
                'bukti' => UploadedFile::fake()->create('salah.txt', 10, 'text/plain'),
            ])
            ->assertSessionHasErrors('bukti');

        $this->assertSame($lama, $pembayaran->fresh()->bukti);
        Storage::disk('public')->assertExists($lama);
    }

    public function test_dashboard_pelanggan_menampilkan_pembelian_dan_tautan_pembayaran()
    {
        [$pembayaran, $pelanggan] = $this->pembayaranBank();
        [$pembayaranLain] = $this->pembayaranBank();

        $this->actingAs($pelanggan)
            ->get(route('customer.dashboard'))
            ->assertOk()
            ->assertSee($pembayaran->kode_pembayaran)
            ->assertDontSee($pembayaranLain->kode_pembayaran)
            ->assertSee(route('pembayaran.show', $pembayaran), false);
    }

    public function test_pemilik_pembayaran_akun_dapat_mengunggah_bukti_bank()
    {
        $pelanggan = User::factory()->create();
        $akun = AkunGame::create([
            'game' => 'Mobile Legends',
            'judul' => 'Akun Mythic',
            'harga' => 500000,
            'status' => 'terjual',
            'quantity' => 1,
        ]);
        $transaksi = TransaksiAkun::create([
            'user_id' => $pelanggan->id,
            'akun_game_id' => $akun->id,
            'harga_final' => 500000,
            'status' => 'pending',
        ]);
        $pembayaran = Pembayaran::create([
            'transaksi_akun_id' => $transaksi->id,
            'kode_pembayaran' => 'PAY-AKUN',
            'metode' => 'bank',
            'jumlah' => 500000,
            'status' => 'pending',
        ]);

        $this->actingAs($pelanggan)
            ->post(route('pembayaran.bukti', $pembayaran), [
                'bukti' => UploadedFile::fake()->create('bukti.png', 100, 'image/png'),
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertSame('menunggu_verifikasi', $pembayaran->fresh()->status);
        Storage::disk('public')->assertExists($pembayaran->fresh()->bukti);
    }
}
