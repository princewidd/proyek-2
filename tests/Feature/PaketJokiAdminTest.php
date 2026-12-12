<?php

namespace Tests\Feature;

use App\Models\PaketJoki;
use App\Models\PesananJoki;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaketJokiAdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);
    }

    private function paket(): PaketJoki
    {
        return PaketJoki::create([
            'nama_paket' => 'Push Mythic',
            'game' => 'Mobile Legends',
            'kategori' => 'leveling-account',
            'harga' => 100000,
            'estimasi_waktu' => '1-2 hari',
            'deskripsi' => 'Cepat',
        ]);
    }

    public function test_admin_dapat_memperbarui_paket_joki(): void
    {
        $paket = $this->paket();

        $this->actingAs($this->admin())
            ->put(route('admin.joki.update', $paket), [
                'game' => 'Genshin Impact',
                'nama_paket' => 'Exploration 100%',
                'kategori' => 'explorasi',
                'harga' => '250000',
                'estimasi_waktu' => '3-5 hari',
                'deskripsi' => 'Full map',
            ])
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('paket_joki', [
            'id' => $paket->id,
            'game' => 'Genshin Impact',
            'nama_paket' => 'Exploration 100%',
            'kategori' => 'explorasi',
            'harga' => 250000,
            'estimasi_waktu' => '3-5 hari',
            'deskripsi' => 'Full map',
        ]);
    }

    public function test_admin_dapat_menghapus_paket_joki_tanpa_pesanan(): void
    {
        $paket = $this->paket();

        $this->actingAs($this->admin())
            ->delete(route('admin.joki.destroy', $paket))
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseMissing('paket_joki', ['id' => $paket->id]);
    }

    public function test_paket_joki_dengan_pesanan_tidak_bisa_dihapus(): void
    {
        $paket = $this->paket();
        PesananJoki::create([
            'user_id' => User::factory()->create()->id,
            'paket_joki_id' => $paket->id,
            'status' => 'pending',
        ]);

        $this->actingAs($this->admin())
            ->delete(route('admin.joki.destroy', $paket))
            ->assertRedirect();

        $this->assertDatabaseHas('paket_joki', ['id' => $paket->id]);
    }

    public function test_non_admin_tidak_dapat_memperbarui_paket_joki(): void
    {
        $paket = $this->paket();

        $this->actingAs(User::factory()->create(['role' => 'customer']))
            ->put(route('admin.joki.update', $paket), [
                'game' => 'Genshin Impact',
                'nama_paket' => 'Exploration 100%',
                'kategori' => 'explorasi',
                'harga' => '250000',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('paket_joki', ['id' => $paket->id, 'nama_paket' => 'Push Mythic']);
    }
}
