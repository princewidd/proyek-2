<?php

namespace Tests\Feature;

use App\Models\AkunGame;
use App\Models\Game;
use App\Models\PaketJoki;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SellerReviewTest extends TestCase
{
    use RefreshDatabase;

    private function game(): Game
    {
        return Game::query()->create([
            'name' => 'Test Game',
            'slug' => 'test-game',
            'image' => 'img/beranda/zenles.png',
            'banner' => 'img/beranda/zenles.png',
            'is_active' => true,
        ]);
    }

    public function test_halaman_detail_akun_menampilkan_ulasan_penjual(): void
    {
        $game = $this->game();
        $akun = AkunGame::create([
            'game' => $game->name,
            'judul' => 'Akun Demo',
            'harga' => 100000,
            'status' => 'tersedia',
            'quantity' => 1,
        ]);
        $user = User::factory()->create(['name' => 'Budi']);

        Review::create([
            'user_id' => $user->id,
            'item_title' => 'Joki Rank',
            'rating' => 5,
            'komentar' => 'Mantap banget',
        ]);
        Review::create([
            'user_id' => $user->id,
            'item_title' => 'Akun Lain',
            'rating' => 4,
            'komentar' => 'Bagus',
        ]);

        $response = $this->get(route('game.akun.show', ['slug' => $game->slug, 'akun' => $akun->id]));

        $response->assertOk();
        $response->assertSee('Ulasan Penjual (2)');
        $response->assertSee('4.5');
        $response->assertDontSee('2 ulasan');
        $response->assertDontSee('Ulasan toko dari pembeli');
        $response->assertSee('Budi');
        $response->assertSee('Mantap banget');
    }

    public function test_halaman_detail_joki_menampilkan_ulasan_penjual(): void
    {
        $game = $this->game();
        PaketJoki::create([
            'nama_paket' => 'Paket Bronze',
            'game' => $game->name,
            'kategori' => 'leveling-account',
            'harga' => 50000,
            'deskripsi' => 'Deskripsi paket',
        ]);
        $user = User::factory()->create(['name' => 'Sari']);

        Review::create([
            'user_id' => $user->id,
            'item_title' => 'Paket Bronze',
            'rating' => 5,
            'komentar' => 'Cepat selesai',
        ]);

        $response = $this->get(route('game.joki.show', ['slug' => $game->slug, 'kategori' => 'leveling-account']));

        $response->assertOk();
        $response->assertSee('Ulasan Penjual (1)');
        $response->assertSee('5.0');
        $response->assertDontSee('1 ulasan');
        $response->assertDontSee('Ulasan toko dari pembeli');
        $response->assertSee('Sari');
        $response->assertSee('Cepat selesai');
    }
}
