<?php

namespace App\Http\Controllers;

use App\Models\AkunGame;
use App\Models\Chat;
use App\Models\PaketJoki;
use App\Models\Pembayaran;
use App\Models\PesananJoki;
use App\Models\TransaksiAkun;
use App\Models\User;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BeliController extends Controller
{
    public function store(Request $request, AkunGame $akunGame)
    {
        $data = $request->validate([
            'metode' => ['required', 'in:qris,bank'],
        ]);

        $pembayaran = DB::transaction(function () use ($request, $akunGame, $data) {
            $akun = AkunGame::whereKey($akunGame->id)->lockForUpdate()->firstOrFail();

            abort_unless($akun->status === 'tersedia', 404);

            $stok = $akun->multiple_quantity ? (int) $akun->quantity : 1;

            abort_if($stok < 1, 404);

            $sisa = $stok - 1;

            $akun->update([
                'quantity' => $akun->multiple_quantity ? $sisa : $akun->quantity,
                'status' => $sisa > 0 ? 'tersedia' : 'terjual',
            ]);

            $transaksi = TransaksiAkun::create([
                'user_id' => $request->user()->id,
                'akun_game_id' => $akun->id,
                'harga_final' => $akun->harga,
                'status' => 'pending',
            ]);

            return Pembayaran::create([
                'transaksi_akun_id' => $transaksi->id,
                'kode_pembayaran' => 'PAY-'.strtoupper(Str::random(8)),
                'metode' => $data['metode'],
                'jumlah' => $akun->harga,
                'status' => 'pending',
            ]);
        });

        return redirect()
            ->route('pembayaran.show', $pembayaran)
            ->with('sukses', 'Pesanan berhasil dibuat, selesaikan pembayaran.');
    }

    public function storeJoki(Request $request)
    {
        $data = $request->validate([
            'paket_joki_id' => ['required', 'exists:paket_joki,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
            'metode' => ['required', 'in:qris,bank'],
            'catatan' => ['nullable', 'string'],
        ]);

        $paketJoki = PaketJoki::findOrFail($data['paket_joki_id']);
        $qty = (int) ($data['quantity'] ?? 1);
        $totalHarga = $paketJoki->harga * $qty;

        $catatan = trim((string) ($data['catatan'] ?? ''));
        if ($qty > 1) {
            $catatan = "[Jumlah: {$qty}x]".($catatan !== '' ? " {$catatan}" : '');
        }

        $pesanan = PesananJoki::create([
            'user_id' => $request->user()->id,
            'paket_joki_id' => $paketJoki->id,
            'catatan' => $catatan !== '' ? $catatan : null,
            'status' => 'pending',
        ]);

        $pembayaran = Pembayaran::create([
            'pesanan_joki_id' => $pesanan->id,
            'kode_pembayaran' => 'PAY-'.strtoupper(Str::random(8)),
            'metode' => $data['metode'],
            'jumlah' => $totalHarga,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('pembayaran.show', $pembayaran)
            ->with('sukses', 'Pesanan joki berhasil dibuat, selesaikan pembayaran.');
    }

    public function show(Request $request, Pembayaran $pembayaran)
    {
        $pembayaran->load([
            'transaksiAkun.akunGame',
            'transaksiAkun.user',
            'transaksiAkun.review',
            'pesananJoki.paketJoki',
            'pesananJoki.user',
            'pesananJoki.review',
        ]);

        $punyaAkses = $pembayaran->transaksiAkun?->user_id === $request->user()->id
            || $pembayaran->pesananJoki?->user_id === $request->user()->id
            || $request->user()->role === 'admin';

        abort_unless($punyaAkses, 403);

        $snapToken = null;

        if ($pembayaran->metode === 'qris'
            && $pembayaran->status === 'pending'
            && MidtransService::aktif()) {
            MidtransService::sinkronStatus($pembayaran->refresh());

            if (! $pembayaran->snap_token) {
                $snapToken = MidtransService::snapToken($pembayaran);

                if ($snapToken) {
                    $pembayaran->update([
                        'snap_token' => $snapToken,
                        'midtrans_order_id' => $pembayaran->kode_pembayaran,
                    ]);
                }
            }
        }

        $pembayaran = $pembayaran->refresh()->load([
            'transaksiAkun.akunGame',
            'transaksiAkun.user',
            'transaksiAkun.review',
            'pesananJoki.paketJoki',
            'pesananJoki.user',
            'pesananJoki.review',
        ]);

        return view('pembayaran', [
            'pembayaran' => $pembayaran,
            'snapToken' => $pembayaran->snap_token,
            'bolehIsiDataAkun' => $this->bolehIsiDataAkun($request, $pembayaran),
            'bolehUnggahBukti' => $this->bolehUnggahBukti($request, $pembayaran),
            'bolehBatalkan' => $this->bolehBatalkan($request, $pembayaran),
            'bolehReview' => $pembayaran->bolehDireviewOleh($request->user()),
            'review' => $pembayaran->order()?->review,
        ]);
    }

    public function simpanDataAkun(Request $request, Pembayaran $pembayaran)
    {
        $pesanan = $pembayaran->pesananJoki;

        abort_unless($pesanan !== null, 404);
        abort_unless($pesanan->user_id === $request->user()->id, 403);
        abort_unless($this->sudahDibayar($pembayaran), 403);

        if (filled($pesanan->email_akun)) {
            return back()->withErrors(['email_akun' => 'Data akun sudah pernah diisi.']);
        }

        $data = $request->validate([
            'email_akun' => ['required', 'string', 'max:255'],
            'password_akun' => ['required', 'string', 'max:255'],
        ]);

        $pesanan->update([
            'email_akun' => $data['email_akun'],
            'password_akun' => $data['password_akun'],
        ]);

        $user = $request->user();
        $chat = $user->chats()->latest()->first();

        if (! $chat || $chat->status === 'selesai') {
            $admin = User::where('role', 'admin')->orderBy('id')->first();
            if ($admin) {
                $chat = Chat::create([
                    'pelanggan_id' => $user->id,
                    'admin_id' => $admin->id,
                    'status' => 'aktif',
                ]);
            }
        }

        if ($chat) {
            $paketNama = $pesanan->paketJoki?->nama_paket ?? 'Layanan Joki';
            $orderKode = 'JOK-'.str_pad((string) $pesanan->id, 6, '0', STR_PAD_LEFT);
            $pesanOtomatis = "Halo Admin, berikut data akun game untuk pesanan joki saya:\n"
                ."- Order ID: {$orderKode}\n"
                ."- Paket: {$paketNama}\n"
                ."- Login: {$data['email_akun']}\n"
                ."- Password: {$data['password_akun']}";

            $chat->detailChats()->create([
                'pengirim_id' => $user->id,
                'pesan' => $pesanOtomatis,
            ]);

            $chat->update(['last_message_at' => now()]);
        }

        return back()->with('sukses', 'Data akun berhasil disimpan & otomatis terkirim ke chat admin. Pilot akan segera memproses pesananmu.');
    }

    public function unggahBukti(Request $request, Pembayaran $pembayaran)
    {
        $pemilikId = $pembayaran->pesananJoki?->user_id ?? $pembayaran->transaksiAkun?->user_id;

        abort_unless($pemilikId !== null && $pemilikId === $request->user()->id, 403);
        abort_unless($pembayaran->metode === 'bank', 403);
        abort_unless(in_array($pembayaran->status, ['pending', 'menunggu_verifikasi'], true), 403);

        $request->validate([
            'bukti' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $lama = $pembayaran->bukti;
        $path = $request->file('bukti')->store('bukti-pembayaran', 'public');

        $diperbarui = Pembayaran::whereKey($pembayaran->id)
            ->whereIn('status', ['pending', 'menunggu_verifikasi'])
            ->update([
                'bukti' => $path,
                'status' => 'menunggu_verifikasi',
                'alasan_tolak' => null,
            ]);

        if ($diperbarui !== 1) {
            Storage::disk('public')->delete($path);
            abort(403);
        }

        if ($lama) {
            Storage::disk('public')->delete($lama);
        }

        return back()->with('sukses', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.');
    }

    public function batalkan(Request $request, Pembayaran $pembayaran)
    {
        abort_unless($this->bolehBatalkan($request, $pembayaran), 403);

        DB::transaction(function () use ($pembayaran) {
            $bayar = Pembayaran::whereKey($pembayaran->id)->lockForUpdate()->firstOrFail();

            abort_unless($bayar->status === 'pending', 403);

            $bayar->update(['status' => 'batal']);

            if ($bayar->transaksiAkun) {
                $trx = TransaksiAkun::whereKey($bayar->transaksi_akun_id)->lockForUpdate()->first();
                if ($trx && $trx->status !== 'batal') {
                    $trx->update(['status' => 'batal']);
                    $this->kembalikanStokAkun($trx);
                }
            }

            if ($bayar->pesananJoki) {
                $joki = PesananJoki::whereKey($bayar->pesanan_joki_id)->lockForUpdate()->first();
                if ($joki && $joki->status !== 'batal') {
                    $joki->update(['status' => 'batal']);
                }
            }
        });

        return back()->with('sukses', 'Pesanan berhasil dibatalkan dan stok akun telah dikembalikan.');
    }

    private function bolehBatalkan(Request $request, Pembayaran $pembayaran): bool
    {
        $pemilikId = $pembayaran->pesananJoki?->user_id ?? $pembayaran->transaksiAkun?->user_id;

        if ($pemilikId === null || $pemilikId !== $request->user()->id) {
            return false;
        }

        if ($pembayaran->status !== 'pending') {
            return false;
        }

        $orderStatus = $pembayaran->transaksiAkun?->status ?? $pembayaran->pesananJoki?->status;

        return $orderStatus === 'pending';
    }

    private function kembalikanStokAkun(TransaksiAkun $transaksi): void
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

    private function bolehIsiDataAkun(Request $request, Pembayaran $pembayaran): bool
    {
        $pesanan = $pembayaran->pesananJoki;

        return $pesanan !== null
            && $pesanan->user_id === $request->user()->id
            && $this->sudahDibayar($pembayaran)
            && blank($pesanan->email_akun);
    }

    private function bolehUnggahBukti(Request $request, Pembayaran $pembayaran): bool
    {
        $pemilikId = $pembayaran->pesananJoki?->user_id ?? $pembayaran->transaksiAkun?->user_id;

        return $pemilikId !== null
            && $pemilikId === $request->user()->id
            && $pembayaran->metode === 'bank'
            && in_array($pembayaran->status, ['pending', 'menunggu_verifikasi'], true);
    }

    private function sudahDibayar(Pembayaran $pembayaran): bool
    {
        if ($pembayaran->status === 'paid') {
            return true;
        }

        return in_array($pembayaran->pesananJoki?->status, ['proses', 'menunggu_verifikasi', 'selesai'], true);
    }
}
