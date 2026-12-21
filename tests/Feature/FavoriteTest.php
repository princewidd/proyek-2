<?php

namespace Tests\Feature;

use App\Models\AkunGame;
use App\Models\Game;
use App\Models\PaketJoki;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoriteTest extends TestCase
{
    use RefreshDatabase;

    private function buatGame(): Game
    {
        return Game::create([
            'name' => 'Mobile Legends',
            'slug' => 'mobile-legends',
            'img' => null,
        ]);
    }

    private function buatAkun(Game $game, array $atribut = []): AkunGame
    {
        return AkunGame::create(array_merge([
            'game' => $game->name,
            'judul' => 'Akun Mythic Glory 100 Skin',
            'harga' => 500000,
            'status' => 'tersedia',
            'quantity' => 1,
        ], $atribut));
    }

    private function buatPaket(Game $game, array $atribut = []): PaketJoki
    {
        return PaketJoki::create(array_merge([
            'nama_paket' => 'Push Mythic Immortal',
            'game' => $game->name,
            'kategori' => 'quest',
            'harga' => 150000,
            'estimasi_waktu' => '2 Hari',
        ], $atribut));
    }

    private function buatPelanggan(): User
    {
        return User::factory()->create(['role' => 'pelanggan']);
    }

    public function test_guest_tidak_dapat_menambahkan_favorit_akun_game(): void
    {
        $game = $this->buatGame();
        $akun = $this->buatAkun($game);

        $this->post('/favorites/akun/'.$akun->id)
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('favorites', 0);
    }

    public function test_guest_tidak_dapat_menambahkan_favorit_paket_joki(): void
    {
        $game = $this->buatGame();
        $paket = $this->buatPaket($game);

        $this->post('/favorites/joki/'.$paket->id)
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('favorites', 0);
    }

    public function test_pelanggan_dapat_menambahkan_dan_menghapus_favorit_akun_game(): void
    {
        $game = $this->buatGame();
        $akun = $this->buatAkun($game);
        $pelanggan = $this->buatPelanggan();

        $this->actingAs($pelanggan)
            ->post('/favorites/akun/'.$akun->id)
            ->assertRedirect();

        $this->assertDatabaseHas('favorites', [
            'user_id' => $pelanggan->id,
            'favoritable_type' => $akun->getMorphClass(),
            'favoritable_id' => $akun->id,
        ]);

        $this->actingAs($pelanggan)
            ->post('/favorites/akun/'.$akun->id)
            ->assertRedirect();

        $this->assertDatabaseMissing('favorites', [
            'user_id' => $pelanggan->id,
            'favoritable_type' => $akun->getMorphClass(),
            'favoritable_id' => $akun->id,
        ]);
    }

    public function test_pelanggan_dapat_menambahkan_dan_menghapus_favorit_paket_joki(): void
    {
        $game = $this->buatGame();
        $paket = $this->buatPaket($game);
        $pelanggan = $this->buatPelanggan();

        $this->actingAs($pelanggan)
            ->post('/favorites/joki/'.$paket->id)
            ->assertRedirect();

        $this->assertDatabaseHas('favorites', [
            'user_id' => $pelanggan->id,
            'favoritable_type' => $paket->getMorphClass(),
            'favoritable_id' => $paket->id,
        ]);

        $this->actingAs($pelanggan)
            ->post('/favorites/joki/'.$paket->id)
            ->assertRedirect();

        $this->assertDatabaseMissing('favorites', [
            'user_id' => $pelanggan->id,
            'favoritable_type' => $paket->getMorphClass(),
            'favoritable_id' => $paket->id,
        ]);
    }

    public function test_favorit_pelanggan_lain_tidak_terhapus_saat_pelanggan_lain_menekan_tombol(): void
    {
        $game = $this->buatGame();
        $akun = $this->buatAkun($game);
        $pelangganPertama = $this->buatPelanggan();
        $pelangganKedua = $this->buatPelanggan();

        $this->actingAs($pelangganPertama)->post('/favorites/akun/'.$akun->id);
        $this->actingAs($pelangganKedua)->post('/favorites/akun/'.$akun->id);

        $this->assertDatabaseHas('favorites', [
            'user_id' => $pelangganPertama->id,
            'favoritable_type' => $akun->getMorphClass(),
            'favoritable_id' => $akun->id,
        ]);
        $this->assertDatabaseHas('favorites', [
            'user_id' => $pelangganKedua->id,
            'favoritable_type' => $akun->getMorphClass(),
            'favoritable_id' => $akun->id,
        ]);
    }

    public function test_dashboard_pelanggan_menampilkan_favorit_akun_dan_paket_joki_miliknya(): void
    {
        $game = $this->buatGame();
        $akun = $this->buatAkun($game);
        $paket = $this->buatPaket($game);
        $pelanggan = $this->buatPelanggan();
        $pelangganLain = $this->buatPelanggan();
        $akunLain = $this->buatAkun($game, ['judul' => 'Akun Collector Sultan']);

        $this->actingAs($pelanggan)->post('/favorites/akun/'.$akun->id);
        $this->actingAs($pelanggan)->post('/favorites/joki/'.$paket->id);
        $this->actingAs($pelangganLain)->post('/favorites/akun/'.$akunLain->id);

        $this->actingAs($pelanggan)
            ->get(route('customer.dashboard'))
            ->assertOk()
            ->assertSee('My Favorite')
            ->assertSee($akun->judul)
            ->assertSee('Rp 500.000')
            ->assertSee(route('game.akun.show', ['slug' => $game->slug, 'akun' => $akun->id]))
            ->assertSee($paket->nama_paket)
            ->assertSee('Rp 150.000')
            ->assertSee(route('game.joki.show', ['slug' => $game->slug, 'kategori' => $paket->kategori, 'paket' => $paket->id]))
            ->assertSee('Hapus')
            ->assertDontSee($akunLain->judul);
    }

    public function test_halaman_game_menampilkan_tombol_favorit_pada_kartu_produk(): void
    {
        $game = $this->buatGame();
        $akun = $this->buatAkun($game);
        $paket = $this->buatPaket($game);
        $pelanggan = $this->buatPelanggan();

        $this->actingAs($pelanggan)
            ->get(route('game.show', ['slug' => $game->slug]))
            ->assertOk()
            ->assertSee('/favorites/akun/'.$akun->id, false)
            ->assertSee('/favorites/joki/'.$paket->id, false)
            ->assertSee('Tambah ke favorit');
    }

    public function test_halaman_detail_akun_menampilkan_status_dan_tombol_favorit(): void
    {
        $game = $this->buatGame();
        $akun = $this->buatAkun($game);
        $pelanggan = $this->buatPelanggan();

        $this->actingAs($pelanggan)
            ->get(route('game.akun.show', ['slug' => $game->slug, 'akun' => $akun->id]))
            ->assertOk()
            ->assertSee('/favorites/akun/'.$akun->id, false)
            ->assertSee('Tambah ke favorit');

        $this->actingAs($pelanggan)->post('/favorites/akun/'.$akun->id);

        $this->actingAs($pelanggan)
            ->get(route('game.akun.show', ['slug' => $game->slug, 'akun' => $akun->id]))
            ->assertOk()
            ->assertSee('Hapus dari favorit');
    }

    public function test_halaman_detail_joki_menampilkan_status_dan_tombol_favorit(): void
    {
        $game = $this->buatGame();
        $paket = $this->buatPaket($game);
        $pelanggan = $this->buatPelanggan();
        $url = route('game.joki.show', [
            'slug' => $game->slug,
            'kategori' => $paket->kategori,
            'paket' => $paket->id,
        ]);

        $this->actingAs($pelanggan)
            ->get($url)
            ->assertOk()
            ->assertSee('/favorites/joki/'.$paket->id, false)
            ->assertSee('Tambah ke favorit');

        $this->actingAs($pelanggan)->post('/favorites/joki/'.$paket->id);

        $this->actingAs($pelanggan)
            ->get($url)
            ->assertOk()
            ->assertSee('Hapus dari favorit');
    }
}
