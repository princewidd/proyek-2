<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->string('img')->nullable();
            $table->timestamps();
        });

        $now = now();

        $games = [
            ['Genshin Impact', 'gensin inpak.png'],
            ['Valorant', 'valo.png'],
            ['Solo Leveling: Arise', 'solo.png'],
            ['Seven Knights Re:BIRTH', 'seven1.png'],
            ['Wuthering Waves', 'waves.png'],
            ['Neverness to Everness', 'nte.png'],
            ['Roblox', 'image-10.png'],
            ['Aniimo', 'animo.png'],
            ['Zenless Zone Zero', 'zenles.png'],
            ['Persona 5: The Phantom X', 'pesona.png'],
        ];

        foreach ($games as [$name, $img]) {
            DB::table('games')->insert([
                'name' => $name,
                'slug' => Str::slug($name),
                'img' => $img,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
