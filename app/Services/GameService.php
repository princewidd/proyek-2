<?php

namespace App\Services;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GameService
{
    public static function newGameRules(): array
    {
        return [
            'new_game_name' => 'nullable|string|max:255|unique:games,name',
            'new_game_img' => 'required_with:new_game_name|nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public static function normalize(Request $request): void
    {
        if ($request->has('new_game_name')) {
            $request->merge([
                'new_game_name' => trim((string) $request->input('new_game_name')),
            ]);
        }
    }

    public static function createFromRequest(Request $request): ?Game
    {
        if (! $request->filled('new_game_name')) {
            return null;
        }

        $name = trim((string) $request->input('new_game_name'));

        return Game::create([
            'name' => $name,
            'slug' => self::uniqueSlug($name),
            'img' => $request->file('new_game_img')->store('games', 'public'),
        ]);
    }

    private static function uniqueSlug(string $name): string
    {
        $slug = Str::slug($name);
        $base = $slug;
        $i = 1;

        while (Game::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
