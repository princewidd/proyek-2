<?php

namespace App\Http\Controllers;

use App\Models\AkunGame;
use App\Models\PaketJoki;
use App\Models\Pembayaran;
use App\Models\PesananJoki;
use Illuminate\Http\Request;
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

        $favorites = [];

        return view('customer.dashboard', compact('purchases', 'favorites'));
    }
}
