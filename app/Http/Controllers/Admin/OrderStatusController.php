<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AkunGame;
use App\Models\Chat;
use App\Models\PesananJoki;
use App\Models\TransaksiAkun;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderStatusController extends Controller
{
    public function update(Request $request, string $type, int $id): JsonResponse
    {
        abort_unless(in_array($type, ['akun', 'joki'], true), 404);

        $validated = $request->validate([
            'status' => 'required|in:pending,proses,menunggu_verifikasi,selesai,batal',
        ]);

        $order = DB::transaction(function () use ($type, $id, $validated) {
            $order = $type === 'akun'
                ? TransaksiAkun::whereKey($id)->lockForUpdate()->firstOrFail()
                : PesananJoki::whereKey($id)->lockForUpdate()->firstOrFail();

            $statusLama = $order->status;
            $statusBaru = $validated['status'];

            $order->update(['status' => $statusBaru]);

            if (in_array($statusBaru, ['proses', 'selesai'], true)) {
                $order->pembayarans()
                    ->where('status', 'pending')
                    ->where('metode', '!=', 'bank')
                    ->update(['status' => 'paid']);
            }

            if ($statusBaru === 'batal' && $statusLama !== 'batal' && $type === 'akun') {
                $pembayaranAktif = $order->pembayarans()
                    ->whereIn('status', ['pending', 'menunggu_verifikasi'])
                    ->exists();

                $pembayaranSudahGagal = $order->pembayarans()
                    ->whereIn('status', ['batal', 'gagal', 'kadaluarsa'])
                    ->exists();

                $order->pembayarans()
                    ->whereIn('status', ['pending', 'menunggu_verifikasi'])
                    ->update(['status' => 'batal']);

                if ($pembayaranAktif || ! $pembayaranSudahGagal) {
                    $this->kembalikanStok($order);
                }
            }

            return $order->fresh();
        });

        $statusRaw = strtolower($order->status);

        $category = match (true) {
            in_array($statusRaw, ['selesai', 'completed', 'paid', 'berhasil']) => 'completed',
            in_array($statusRaw, ['hold', 'on_hold', 'menunggu_verifikasi']) => 'on_hold',
            in_array($statusRaw, ['batal', 'cancel', 'cancelled']) => 'cancelled',
            default => 'on_going',
        };

        return response()->json([
            'status_raw' => $statusRaw,
            'category' => $category,
            'status_label' => match ($category) {
                'completed' => 'Good Delivery',
                'on_hold' => 'On Hold',
                'cancelled' => 'Dibatalkan',
                default => ucfirst($statusRaw),
            },
        ]);
    }

    private function kembalikanStok(TransaksiAkun $transaksi): void
    {
        $akun = AkunGame::whereKey($transaksi->akun_game_id)->lockForUpdate()->first();

        if (! $akun) {
            return;
        }

        if ($akun->multiple_quantity) {
            $akun->update([
                'quantity' => (int) $akun->quantity + 1,
                'status' => 'tersedia',
            ]);
        } else {
            $akun->update(['status' => 'tersedia']);
        }
    }

    public function kirimAkun(Request $request, TransaksiAkun $transaksiAkun): RedirectResponse
    {
        abort_unless($transaksiAkun->pembayarans()->where('status', 'paid')->exists(), 422);

        $data = $request->validate([
            'email_akun' => ['required', 'string', 'max:255'],
            'username_akun' => ['nullable', 'string', 'max:255'],
            'password_akun' => ['required', 'string', 'max:255'],
            'catatan_akun' => ['nullable', 'string', 'max:1000'],
        ]);

        $sudahPernahDikirim = $transaksiAkun->akun_dikirim_at !== null;

        DB::transaction(function () use ($transaksiAkun, $data) {
            $transaksiAkun->update([
                'email_akun' => $data['email_akun'],
                'username_akun' => $data['username_akun'] ?? null,
                'password_akun' => $data['password_akun'],
                'catatan_akun' => $data['catatan_akun'] ?? null,
                'akun_dikirim_at' => now(),
                'status' => in_array($transaksiAkun->status, ['pending', 'proses'], true) ? 'selesai' : $transaksiAkun->status,
            ]);

            $transaksiAkun->pembayarans()
                ->where('status', 'pending')
                ->where('metode', '!=', 'bank')
                ->update(['status' => 'paid']);
        });

        // Kirim otomatis ke chat pembeli sebagai notifikasi serah-terima
        $pembeli = $transaksiAkun->user;
        if ($pembeli) {
            $chat = $pembeli->chats()->latest()->first();

            if (! $chat || $chat->status === 'selesai') {
                $chat = Chat::create([
                    'pelanggan_id' => $pembeli->id,
                    'admin_id' => $request->user()->id,
                    'status' => 'aktif',
                ]);
            }

            $orderKode = 'AKN-'.str_pad((string) $transaksiAkun->id, 6, '0', STR_PAD_LEFT);
            $judulAkun = $transaksiAkun->akunGame?->judul ?? 'Akun Game';
            $labelInfo = $sudahPernahDikirim ? '[PEMBARUAN DATA AKUN]' : '[DATA AKUN DIKIRIM]';

            $baris = [
                "{$labelInfo} Halo {$pembeli->name}, berikut detail login akun game pesananmu:",
                "- Order ID: {$orderKode}",
                "- Produk: {$judulAkun}",
                "- Email / Login: {$data['email_akun']}",
            ];

            if (filled($data['username_akun'] ?? null)) {
                $baris[] = "- Username / UID: {$data['username_akun']}";
            }

            $baris[] = "- Password: {$data['password_akun']}";

            if (filled($data['catatan_akun'] ?? null)) {
                $baris[] = "- Catatan Admin: {$data['catatan_akun']}";
            }

            $baris[] = 'Segera login dan ubah password/email pemulihan demi keamanan akunmu.';

            $chat->detailChats()->create([
                'pengirim_id' => $request->user()->id,
                'pesan' => implode("\n", $baris),
            ]);

            $chat->update(['last_message_at' => now()]);
        }

        return to_route('dashboard', ['tab' => 'dashboard'])
            ->with('success', 'Data akun berhasil disimpan & dikirim ke pembeli.');
    }
}
