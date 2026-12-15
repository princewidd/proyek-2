<?php

namespace App\Http\Controllers;

use App\Models\AkunGame;
use App\Models\Game;
use App\Models\PaketJoki;
use App\Models\Review;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public static function games(): Collection
    {
        return Game::orderBy('id')->get();
    }

    private function sellerReviews(): array
    {
        $reviews = Review::with('user')->latest()->get();
        $count = $reviews->count();
        $average = $count > 0 ? round((float) $reviews->avg('rating'), 1) : 0.0;

        return [
            'sellerReviews' => $reviews,
            'sellerRatingAverage' => $average,
            'sellerReviewCount' => $count,
        ];
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));

        $games = Game::query()
            ->when($search !== '', fn ($q) => $q->where('name', 'like', '%'.$search.'%'))
            ->orderBy('id')
            ->get();

        return view('beranda', ['games' => $games, 'search' => $search]);
    }

    public function show(string $slug)
    {
        $game = Game::where('slug', $slug)->firstOrFail();

        $name = $game->name;

        return view('game', [
            'game' => $game,
            'slug' => $slug,
            'akun' => AkunGame::where('game', $name)->where('status', 'tersedia')->latest()->get(),
            'paket' => PaketJoki::where('game', $name)->latest()->get(),
            'kategorijoki' => PaketJoki::KATEGORI,
        ]);
    }

    public function showAkun(string $slug, string $akun)
    {
        $game = Game::where('slug', $slug)->firstOrFail();

        $akunGame = AkunGame::where('game', $game->name)
            ->findOrFail((int) $akun);

        return view('akun', array_merge([
            'game' => $game,
            'slug' => $slug,
            'akunGame' => $akunGame,
            'kategorijoki' => PaketJoki::KATEGORI,
        ], $this->sellerReviews()));
    }

    public function showJoki(string $slug, ?string $kategori = null)
    {
        $game = Game::where('slug', $slug)->firstOrFail();

        if ($kategori !== null && ! isset(PaketJoki::KATEGORI[$kategori])) {
            abort(404);
        }

        $paket = PaketJoki::where('game', $game->name)
            ->when($kategori !== null, fn ($q) => $q->where('kategori', $kategori))
            ->orderBy('harga')
            ->get();

        return view('joki', array_merge([
            'game' => $game,
            'slug' => $slug,
            'kategori' => $kategori,
            'labelKategori' => $kategori !== null ? PaketJoki::KATEGORI[$kategori] : null,
            'paket' => $paket,
        ], $this->sellerReviews()));
    }
}
