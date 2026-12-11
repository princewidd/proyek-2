<?php

namespace Tests\Feature;

use App\Models\AkunGame;
use App\Models\Game;
use App\Models\PaketJoki;
use App\Models\Pembayaran;
use App\Models\PesananJoki;
use App\Models\Review;
use App\Models\TransaksiAkun;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    private function createAkunPembayaran(string $statusOrder = 'selesai', ?User $owner = null): array
    {
        $pelanggan = $owner ?? User::factory()->create(['role' => 'pelanggan']);

        $akun = AkunGame::create([
            'game' => 'Mobile Legends',
            'judul' => 'Akun Mythic Glory 100 Skin',
            'harga' => 500000,
            'status' => 'terjual',
            'quantity' => 1,
        ]);

        $transaksi = TransaksiAkun::create([
            'user_id' => $pelanggan->id,
            'akun_game_id' => $akun->id,
            'harga_final' => 500000,
            'status' => $statusOrder,
        ]);

        $pembayaran = Pembayaran::create([
            'transaksi_akun_id' => $transaksi->id,
            'kode_pembayaran' => 'PAY-REVAKN'.$transaksi->id,
            'metode' => 'bank',
            'jumlah' => 500000,
            'status' => 'paid',
        ]);

        return [$pembayaran, $transaksi, $pelanggan];
    }

    private function createJokiPembayaran(string $statusOrder = 'selesai', ?User $owner = null): array
    {
        $pelanggan = $owner ?? User::factory()->create(['role' => 'pelanggan']);

        $paket = PaketJoki::create([
            'nama_paket' => 'Push Mythic Immortal',
            'game' => 'Mobile Legends',
            'harga' => 150000,
        ]);

        $pesanan = PesananJoki::create([
            'user_id' => $pelanggan->id,
            'paket_joki_id' => $paket->id,
            'email_akun' => 'player@mail.com',
            'password_akun' => 'rahasia',
            'status' => $statusOrder,
        ]);

        $pembayaran = Pembayaran::create([
            'pesanan_joki_id' => $pesanan->id,
            'kode_pembayaran' => 'PAY-REVJKI'.$pesanan->id,
            'metode' => 'qris',
            'jumlah' => 150000,
            'status' => 'paid',
        ]);

        return [$pembayaran, $pesanan, $pelanggan];
    }

    public function test_guest_tidak_dapat_mengirim_review(): void
    {
        [$pembayaran] = $this->createAkunPembayaran();

        $this->post(route('pembayaran.review.store', $pembayaran), [
            'rating' => 5,
            'komentar' => 'Mantap',
        ])->assertRedirect(route('login'));
    }

    public function test_pelanggan_dapat_mengirim_review_untuk_pembelian_akun_selesai(): void
    {
        [$pembayaran, $transaksi, $pelanggan] = $this->createAkunPembayaran('selesai');

        $this->actingAs($pelanggan)
            ->post(route('pembayaran.review.store', $pembayaran), [
                'rating' => 5,
                'komentar' => 'Akun sesuai deskripsi dan cepat prosesnya.',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors()
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('reviews', [
            'user_id' => $pelanggan->id,
            'reviewable_type' => $transaksi->getMorphClass(),
            'reviewable_id' => $transaksi->id,
            'item_title' => 'Akun Mythic Glory 100 Skin',
            'rating' => 5,
            'komentar' => 'Akun sesuai deskripsi dan cepat prosesnya.',
        ]);

        $admin = User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);

        $this->actingAs($admin)
            ->get(route('dashboard', ['tab' => 'reviews']))
            ->assertOk()
            ->assertSee('Akun Mythic Glory 100 Skin')
            ->assertSee('Akun sesuai deskripsi dan cepat prosesnya.')
            ->assertSee('★★★★★');
    }

    public function test_pelanggan_dapat_mengirim_review_untuk_pesanan_joki_selesai(): void
    {
        [$pembayaran, $pesanan, $pelanggan] = $this->createJokiPembayaran('selesai');

        $this->actingAs($pelanggan)
            ->post(route('pembayaran.review.store', $pembayaran), [
                'rating' => 4,
                'komentar' => 'Pilot ramah dan winrate bagus.',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('reviews', [
            'user_id' => $pelanggan->id,
            'reviewable_type' => $pesanan->getMorphClass(),
            'reviewable_id' => $pesanan->id,
            'item_title' => 'Push Mythic Immortal — Mobile Legends',
            'rating' => 4,
            'komentar' => 'Pilot ramah dan winrate bagus.',
        ]);
    }

    public function test_review_ditolak_jika_pesanan_belum_selesai(): void
    {
        [$pembayaran, , $pelanggan] = $this->createAkunPembayaran('proses');

        $this->actingAs($pelanggan)
            ->post(route('pembayaran.review.store', $pembayaran), [
                'rating' => 5,
                'komentar' => 'Belum selesai',
            ])
            ->assertForbidden();

        $this->assertSame(0, Review::count());
    }

    public function test_orang_lain_tidak_dapat_mengirim_review_untuk_pesanan_pengguna_lain(): void
    {
        [$pembayaran] = $this->createAkunPembayaran('selesai');
        $orangLain = User::factory()->create(['role' => 'pelanggan']);

        $this->actingAs($orangLain)
            ->post(route('pembayaran.review.store', $pembayaran), [
                'rating' => 1,
                'komentar' => 'Fake review',
            ])
            ->assertForbidden();

        $this->assertSame(0, Review::count());
    }

    public function test_pesanan_tidak_dapat_direview_dua_kali(): void
    {
        [$pembayaran, $transaksi, $pelanggan] = $this->createAkunPembayaran('selesai');

        $transaksi->review()->create([
            'user_id' => $pelanggan->id,
            'item_title' => $pembayaran->nama_item,
            'rating' => 5,
            'komentar' => 'Ulasan pertama',
        ]);

        $this->actingAs($pelanggan)
            ->post(route('pembayaran.review.store', $pembayaran), [
                'rating' => 2,
                'komentar' => 'Ulasan kedua',
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('review');

        $this->assertSame(1, Review::count());
    }

    public function test_validasi_rating_tidak_valid_ditolak(): void
    {
        [$pembayaran, , $pelanggan] = $this->createAkunPembayaran('selesai');

        $this->actingAs($pelanggan)
            ->post(route('pembayaran.review.store', $pembayaran), [
                'rating' => 6,
            ])
            ->assertSessionHasErrors('rating');

        $this->assertSame(0, Review::count());
    }

    public function test_halaman_pembayaran_dan_dashboard_pelanggan_menampilkan_form_dan_hasil_review(): void
    {
        [$pembayaranBelumSelesai, , $pelanggan] = $this->createAkunPembayaran('proses');
        [$pembayaranSelesai] = $this->createJokiPembayaran('selesai', $pelanggan);

        $this->actingAs($pelanggan)
            ->get(route('pembayaran.show', $pembayaranBelumSelesai))
            ->assertOk()
            ->assertDontSee('Beri Ulasan');

        $this->actingAs($pelanggan)
            ->get(route('pembayaran.show', $pembayaranSelesai))
            ->assertOk()
            ->assertSee('Beri Ulasan')
            ->assertSee(route('pembayaran.review.store', $pembayaranSelesai), false);

        $this->actingAs($pelanggan)
            ->get(route('customer.dashboard'))
            ->assertOk()
            ->assertSee('Beri Ulasan')
            ->assertSee(route('pembayaran.review.store', $pembayaranSelesai), false);

        $this->actingAs($pelanggan)
            ->post(route('pembayaran.review.store', $pembayaranSelesai), [
                'rating' => 5,
                'komentar' => 'Mantap jaya',
            ])
            ->assertRedirect();

        $this->actingAs($pelanggan)
            ->get(route('pembayaran.show', $pembayaranSelesai))
            ->assertOk()
            ->assertSee('Ulasan Kamu')
            ->assertSee('Mantap jaya')
            ->assertDontSee('Kirim Ulasan');

        $this->actingAs($pelanggan)
            ->get(route('customer.dashboard'))
            ->assertOk()
            ->assertSee('Ulasan kamu:')
            ->assertSee('Mantap jaya');
    }

    public function test_navbar_game_dan_akun_mengarahkan_pelanggan_ke_customer_dashboard(): void
    {
        Game::create([
            'name' => 'Mobile Legends',
            'slug' => 'mobile-legends',
            'img' => 'ml.png',
        ]);

        $akun = AkunGame::create([
            'game' => 'Mobile Legends',
            'judul' => 'Akun Sultan',
            'harga' => 300000,
            'status' => 'tersedia',
            'quantity' => 1,
        ]);

        $pelanggan = User::factory()->create(['role' => 'pelanggan']);

        $this->actingAs($pelanggan)
            ->get(route('game.show', 'mobile-legends'))
            ->assertOk()
            ->assertSee(route('customer.dashboard'), false)
            ->assertDontSee(route('profile.edit'), false);

        $this->actingAs($pelanggan)
            ->get(route('game.akun.show', ['slug' => 'mobile-legends', 'akun' => $akun->id]))
            ->assertOk()
            ->assertSee(route('customer.dashboard'), false)
            ->assertDontSee(route('profile.edit'), false);

        $this->actingAs($pelanggan)
            ->get(route('chat'))
            ->assertOk()
            ->assertSee(route('customer.dashboard'), false)
            ->assertDontSee(route('profile.edit'), false);
    }
}
