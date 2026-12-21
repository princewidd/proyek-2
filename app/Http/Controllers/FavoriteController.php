<?php

namespace App\Http\Controllers;

use App\Models\AkunGame;
use App\Models\PaketJoki;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function toggleAkun(Request $request, AkunGame $akunGame): RedirectResponse
    {
        return $this->toggle($request, $akunGame);
    }

    public function toggleJoki(Request $request, PaketJoki $paketJoki): RedirectResponse
    {
        return $this->toggle($request, $paketJoki);
    }

    private function toggle(Request $request, Model $item): RedirectResponse
    {
        $favorite = $request->user()->favorites()
            ->where('favoritable_type', $item->getMorphClass())
            ->where('favoritable_id', $item->getKey())
            ->first();

        if ($favorite !== null) {
            $favorite->delete();

            return back();
        }

        $request->user()->favorites()->create([
            'favoritable_type' => $item->getMorphClass(),
            'favoritable_id' => $item->getKey(),
        ]);

        return back();
    }
}
