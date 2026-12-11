<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GameManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);
    }

    public function test_beranda_menampilkan_game_dari_database()
    {
        Game::create([
            'name' => 'Apex Legends',
            'slug' => 'apex-legends',
            'img' => 'games/apex.png',
        ]);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Apex Legends');
    }

    public function test_admin_dapat_menambah_game_baru_saat_membuat_listing_akun()
    {
        Storage::fake('public');

        $this->actingAs($this->admin())
            ->post(route('admin.akun.store'), [
                'game' => 'Apex Legends',
                'new_game_name' => 'Apex Legends',
                'new_game_img' => UploadedFile::fake()->image('apex.png'),
                'judul' => 'Wraith Heirloom',
                'harga' => '1.250.000',
                'status' => 'tersedia',
            ])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasNoErrors();

        $game = Game::where('name', 'Apex Legends')->firstOrFail();

        $this->assertStringStartsWith('games/', $game->img);
        Storage::disk('public')->assertExists($game->img);

        $this->assertDatabaseHas('akun_game', [
            'game' => 'Apex Legends',
            'judul' => 'Wraith Heirloom',
        ]);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Apex Legends');
    }

    public function test_admin_dapat_menambah_game_baru_saat_membuat_paket_joki()
    {
        Storage::fake('public');

        $this->actingAs($this->admin())
            ->post(route('admin.joki.store'), [
                'game' => 'Apex Legends',
                'new_game_name' => 'Apex Legends',
                'new_game_img' => UploadedFile::fake()->image('apex.png'),
                'nama_paket' => 'Joki Rank Master',
                'harga' => '250.000',
            ])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('games', ['name' => 'Apex Legends']);
        $this->assertDatabaseHas('paket_joki', [
            'game' => 'Apex Legends',
            'nama_paket' => 'Joki Rank Master',
        ]);
    }

    public function test_menambah_game_baru_wajib_upload_gambar()
    {
        $this->actingAs($this->admin())
            ->post(route('admin.akun.store'), [
                'game' => 'Apex Legends',
                'new_game_name' => 'Apex Legends',
                'judul' => 'Tanpa Gambar',
                'harga' => '100.000',
                'status' => 'tersedia',
            ])
            ->assertSessionHasErrors('new_game_img');

        $this->assertDatabaseMissing('games', ['name' => 'Apex Legends']);
    }

    public function test_nama_game_baru_harus_unik()
    {
        Game::create([
            'name' => 'Apex Legends',
            'slug' => 'apex-legends',
            'img' => 'games/apex.png',
        ]);

        $this->actingAs($this->admin())
            ->post(route('admin.akun.store'), [
                'game' => 'Apex Legends',
                'new_game_name' => 'Apex Legends',
                'new_game_img' => UploadedFile::fake()->image('apex.png'),
                'judul' => 'Duplikat',
                'harga' => '100.000',
                'status' => 'tersedia',
            ])
            ->assertSessionHasErrors('new_game_name');

        $this->assertSame(1, Game::where('name', 'Apex Legends')->count());
    }

    public function test_listing_game_lama_tidak_membuat_game_baru()
    {
        $sebelum = Game::count();

        $this->actingAs($this->admin())
            ->post(route('admin.akun.store'), [
                'game' => 'Genshin Impact',
                'judul' => 'AR 60 Asia',
                'harga' => '500.000',
                'status' => 'tersedia',
            ])
            ->assertRedirect(route('dashboard'));

        $this->assertSame($sebelum, Game::count());
        $this->assertDatabaseHas('akun_game', ['game' => 'Genshin Impact']);
    }
}
