<?php

namespace Tests\Feature;

use App\Models\PaketJoki;
use App\Models\Pembayaran;
use App\Models\PesananJoki;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class JokiCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function paket(): PaketJoki
    {
        return PaketJoki::create([
            'nama_paket' => 'Push Mythic',
            'game' => 'Mobile Legends',
            'harga' => 100000,
        ]);
    }

    public function test_password_akun_joki_tersimpan_terenkripsi()
    {
        $pesanan = PesananJoki::create([
            'user_id' => User::factory()->create()->id,
            'paket_joki_id' => $this->paket()->id,
            'email_akun' => 'akun@mail.com',
            'password_akun' => 'rahasia123',
            'status' => 'pending',
        ]);

        $raw = DB::table('pesanan_joki')->where('id', $pesanan->id)->value('password_akun');

        $this->assertNotSame('rahasia123', $raw);
        $this->assertStringNotContainsString('rahasia123', $raw);
        $this->assertSame('rahasia123', $pesanan->fresh()->password_akun);
    }

    public function test_checkout_joki_tanpa_data_akun_membuat_pesanan_dan_pembayaran()
    {
        $pelanggan = User::factory()->create();
        $paket = $this->paket();

        $this->actingAs($pelanggan)
            ->post(route('beli.joki.store'), [
                'paket_joki_id' => $paket->id,
                'metode' => 'qris',
                'catatan' => 'Tolong cepat',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $pesanan = PesananJoki::firstOrFail();

        $this->assertNull($pesanan->email_akun);
        $this->assertNull($pesanan->password_akun);
        $this->assertSame('Tolong cepat', $pesanan->catatan);

        $this->assertDatabaseHas('pembayaran', [
            'pesanan_joki_id' => $pesanan->id,
            'jumlah' => 100000,
            'status' => 'pending',
        ]);
    }

    public function test_data_akun_dapat_disimpan_setelah_pembayaran_lunas()
    {
        [$pesanan, $pembayaran] = $this->pesananDenganPembayaran('paid');

        $this->actingAs($pesanan->user)
            ->post(route('pembayaran.data-akun', $pembayaran), [
                'email_akun' => 'akun@mail.com',
                'password_akun' => 'rahasia123',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $pesanan->refresh();

        $this->assertSame('akun@mail.com', $pesanan->email_akun);
        $this->assertSame('rahasia123', $pesanan->password_akun);

        $raw = DB::table('pesanan_joki')->where('id', $pesanan->id)->value('password_akun');
        $this->assertNotSame('rahasia123', $raw);
    }

    public function test_data_akun_tidak_dapat_disimpan_sebelum_pembayaran()
    {
        [$pesanan, $pembayaran] = $this->pesananDenganPembayaran('pending');

        $this->actingAs($pesanan->user)
            ->post(route('pembayaran.data-akun', $pembayaran), [
                'email_akun' => 'akun@mail.com',
                'password_akun' => 'rahasia123',
            ])
            ->assertForbidden();

        $this->assertNull($pesanan->fresh()->email_akun);
    }

    public function test_data_akun_hanya_bisa_diisi_pemilik()
    {
        [$pesanan, $pembayaran] = $this->pesananDenganPembayaran('paid');
        $orangLain = User::factory()->create();

        $this->actingAs($orangLain)
            ->post(route('pembayaran.data-akun', $pembayaran), [
                'email_akun' => 'akun@mail.com',
                'password_akun' => 'rahasia123',
            ])
            ->assertForbidden();

        $this->assertNull($pesanan->fresh()->email_akun);
    }

    public function test_data_akun_tidak_bisa_diisi_dua_kali()
    {
        [$pesanan, $pembayaran] = $this->pesananDenganPembayaran('paid', [
            'email_akun' => 'lama@mail.com',
            'password_akun' => 'lama',
        ]);

        $this->actingAs($pesanan->user)
            ->post(route('pembayaran.data-akun', $pembayaran), [
                'email_akun' => 'baru@mail.com',
                'password_akun' => 'baru',
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('email_akun');

        $this->assertSame('lama@mail.com', $pesanan->fresh()->email_akun);
    }

    public function test_halaman_pembayaran_menampilkan_form_data_akun_setelah_lunas()
    {
        [$pesanan, $pembayaran] = $this->pesananDenganPembayaran('paid');

        $this->actingAs($pesanan->user)
            ->get(route('pembayaran.show', $pembayaran))
            ->assertOk()
            ->assertSee('Data Akun Game')
            ->assertSee('Simpan Data Akun');
    }

    public function test_halaman_pembayaran_tidak_menampilkan_form_sebelum_lunas()
    {
        [$pesanan, $pembayaran] = $this->pesananDenganPembayaran('pending');
        $pembayaran->update(['metode' => 'bank']);

        $this->actingAs($pesanan->user)
            ->get(route('pembayaran.show', $pembayaran))
            ->assertOk()
            ->assertDontSee('Simpan Data Akun');
    }

    public function test_admin_konfirmasi_pesanan_joki_menandai_pembayaran_lunas()
    {
        [$pesanan, $pembayaran] = $this->pesananDenganPembayaran('pending');
        $admin = User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);

        $this->actingAs($admin)
            ->patchJson(route('admin.orders.status', ['joki', $pesanan->id]), ['status' => 'proses'])
            ->assertOk();

        $this->assertSame('paid', $pembayaran->fresh()->status);
    }

    private function pesananDenganPembayaran(string $statusPembayaran, array $atributPesanan = []): array
    {
        $pelanggan = User::factory()->create();

        $pesanan = PesananJoki::create(array_merge([
            'user_id' => $pelanggan->id,
            'paket_joki_id' => $this->paket()->id,
            'status' => 'pending',
        ], $atributPesanan));

        $pembayaran = Pembayaran::create([
            'pesanan_joki_id' => $pesanan->id,
            'kode_pembayaran' => 'PAY-TEST'.$pesanan->id,
            'metode' => 'qris',
            'jumlah' => 100000,
            'status' => $statusPembayaran,
        ]);

        return [$pesanan, $pembayaran];
    }
}
