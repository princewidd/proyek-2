<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class PaymentVerificationController extends Controller
{
    public function verifikasi(Pembayaran $pembayaran): RedirectResponse
    {
        abort_unless(filled($pembayaran->bukti), 422);
        abort_unless(Storage::disk('public')->exists($pembayaran->bukti), 422);

        $diperbarui = Pembayaran::whereKey($pembayaran->id)
            ->where('status', 'menunggu_verifikasi')
            ->update(['status' => 'paid']);

        abort_unless($diperbarui === 1, 422);

        if ($pembayaran->pesananJoki?->status === 'pending') {
            $pembayaran->pesananJoki->update(['status' => 'proses']);
        }

        if ($pembayaran->transaksiAkun?->status === 'pending') {
            $pembayaran->transaksiAkun->update(['status' => 'proses']);
        }

        return to_route('dashboard', ['tab' => 'dashboard'])->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    public function tolak(Pembayaran $pembayaran): RedirectResponse
    {
        $diperbarui = Pembayaran::whereKey($pembayaran->id)
            ->where('status', 'menunggu_verifikasi')
            ->update(['status' => 'pending']);

        abort_unless($diperbarui === 1, 422);

        return to_route('dashboard', ['tab' => 'dashboard'])->with('success', 'Bukti pembayaran ditolak. Pembeli dapat mengunggah ulang.');
    }
}
