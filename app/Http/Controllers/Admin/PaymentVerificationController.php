<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentVerificationController extends Controller
{
    public function verifikasi(Pembayaran $pembayaran): RedirectResponse
    {
        abort_unless(filled($pembayaran->bukti), 422);
        abort_unless(Storage::disk('public')->exists($pembayaran->bukti), 422);

        $diperbarui = Pembayaran::whereKey($pembayaran->id)
            ->where('status', 'menunggu_verifikasi')
            ->update([
                'status' => 'paid',
                'alasan_tolak' => null,
            ]);

        abort_unless($diperbarui === 1, 422);

        if ($pembayaran->pesananJoki?->status === 'pending') {
            $pembayaran->pesananJoki->update(['status' => 'proses']);
        }

        if ($pembayaran->transaksiAkun?->status === 'pending') {
            $pembayaran->transaksiAkun->update(['status' => 'proses']);
        }

        return to_route('dashboard', ['tab' => 'dashboard'])->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    public function tolak(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        $data = $request->validate([
            'alasan_tolak' => ['required', 'string', 'max:500'],
        ], [
            'alasan_tolak.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $buktiLama = $pembayaran->bukti;

        $diperbarui = Pembayaran::whereKey($pembayaran->id)
            ->where('status', 'menunggu_verifikasi')
            ->update([
                'status' => 'pending',
                'alasan_tolak' => trim($data['alasan_tolak']),
            ]);

        abort_unless($diperbarui === 1, 422);

        if ($buktiLama && Storage::disk('public')->exists($buktiLama)) {
            Storage::disk('public')->delete($buktiLama);
            $pembayaran->update(['bukti' => null]);
        }

        return to_route('dashboard', ['tab' => 'dashboard'])->with('success', 'Bukti pembayaran ditolak beserta alasannya. Pembeli dapat mengunggah ulang.');
    }
}
