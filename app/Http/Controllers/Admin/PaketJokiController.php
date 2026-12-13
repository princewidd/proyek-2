<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\PaketJoki;
use App\Services\GameService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaketJokiController extends Controller
{
    public function store(Request $request)
    {
        $request->merge(['harga' => preg_replace('/\D/', '', (string) $request->input('harga'))]);
        GameService::normalize($request);

        $validated = $request->validate([
            'game' => 'required|string|max:255',
            'nama_paket' => 'required|string|max:255',
            'kategori' => 'nullable|in:'.implode(',', array_keys(PaketJoki::KATEGORI)),
            'harga' => 'required|integer|min:0',
            'estimasi_waktu' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            ...GameService::newGameRules(),
        ]);

        $newGame = GameService::createFromRequest($request);

        if ($newGame !== null) {
            $validated['game'] = $newGame->name;
        }

        PaketJoki::create($validated);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Paket joki berhasil ditambahkan!');
    }

    public function edit(PaketJoki $paketJoki): View
    {
        return view('admin.joki.edit', [
            'paketJoki' => $paketJoki,
            'kategoriOptions' => PaketJoki::KATEGORI,
            'games' => Game::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, PaketJoki $paketJoki)
    {
        $request->merge(['harga' => preg_replace('/\D/', '', (string) $request->input('harga'))]);

        $validated = $request->validate([
            'game' => ['required', 'string', 'max:255', Rule::exists('games', 'name')],
            'nama_paket' => 'required|string|max:255',
            'kategori' => 'nullable|in:'.implode(',', array_keys(PaketJoki::KATEGORI)),
            'harga' => 'required|integer|min:0',
            'estimasi_waktu' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $paketJoki->update($validated);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Paket joki berhasil diperbarui!');
    }

    public function destroy(PaketJoki $paketJoki)
    {
        if ($paketJoki->pesananJokis()->exists()) {
            return back()->with('error', 'Paket joki sudah memiliki pesanan dan tidak bisa dihapus.');
        }

        $paketJoki->delete();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Paket joki berhasil dihapus!');
    }
}
