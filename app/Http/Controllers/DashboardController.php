<?php

namespace App\Http\Controllers;

use App\Models\AkunGame;
use App\Models\Favorite;
use App\Models\Game;
use App\Models\PaketJoki;
use App\Models\Pembayaran;
use App\Models\PesananJoki;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'my-listing');
        $tabs = ['my-listing', 'dashboard', 'payout', 'purchases', 'favourites', 'reviews'];

        if (! in_array($tab, $tabs)) {
            $tab = 'my-listing';
        }

        if ($request->user()->role !== 'admin') {
            $pesanan = PesananJoki::with('paketJoki')->where('user_id', $request->user()->id)->latest()->get();
        } else {
            $pesanan = PesananJoki::with('paketJoki')->latest()->get();
        }

        return view('dashboard', [
            'tab' => $tab,
            'tabs' => [
                'my-listing' => 'My Listing',
                'dashboard' => 'Dashboard',
                'payout' => 'Payout Options',
                'purchases' => 'My Purchases',
                'favourites' => 'My Favourites',
                'reviews' => 'My Reviews',
            ],
            'listingAkun' => AkunGame::latest()->get(),
            'listingJoki' => PaketJoki::latest()->get(),
            'pesanan' => $pesanan,
        ]);
    }

    public function customer(Request $request)
    {
        $purchases = Pembayaran::with([
            'pesananJoki.paketJoki',
            'pesananJoki.review',
            'transaksiAkun.akunGame',
            'transaksiAkun.review',
        ])
            ->where(function ($query) use ($request) {
                $query->whereHas('pesananJoki', fn ($q) => $q->where('user_id', $request->user()->id))
                    ->orWhereHas('transaksiAkun', fn ($q) => $q->where('user_id', $request->user()->id));
            })
            ->latest()
            ->get();

        $favorites = Favorite::with('favoritable')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get()
            ->filter(fn (Favorite $favorite): bool => $favorite->favoritable instanceof AkunGame || $favorite->favoritable instanceof PaketJoki)
            ->values();

        $gameSlugs = Game::whereIn(
            'name',
            $favorites->map(fn (Favorite $favorite): string => $favorite->favoritable->game)->unique()->values()->all()
        )->pluck('slug', 'name');

        $favorites = $favorites->map(function (Favorite $favorite) use ($gameSlugs): array {
            $item = $favorite->favoritable;
            $slug = $gameSlugs->get($item->game) ?? Str::slug((string) $item->game);

            if ($item instanceof AkunGame) {
                return [
                    'kategori' => 'Akun Game',
                    'judul' => $item->judul,
                    'harga' => $item->harga,
                    'url' => route('game.akun.show', ['slug' => $slug, 'akun' => $item->id]),
                    'hapus_url' => route('favorites.akun.toggle', $item),
                ];
            }

            return [
                'kategori' => PaketJoki::KATEGORI[$item->kategori] ?? 'Service Piloting',
                'judul' => $item->nama_paket,
                'harga' => $item->harga,
                'url' => route('game.joki.show', ['slug' => $slug, 'kategori' => $item->kategori, 'paket' => $item->id]),
                'hapus_url' => route('favorites.joki.toggle', $item),
            ];
        });

        return view('customer.dashboard', compact('purchases', 'favorites'));
    }
}
