<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
            'pesanan_joki_id',
            'transaksi_akun_id',
            'kode_pembayaran',
            'metode',
            'jumlah',
            'status',
            'bukti',
            'alasan_tolak',
            'snap_token',
            'midtrans_order_id',
            'midtrans_status',
        ];

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Pembayaran',
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'paid' => 'Lunas',
            'batal' => 'Dibatalkan',
            'gagal' => 'Gagal',
            'kadaluarsa' => 'Kadaluarsa',
            default => ucfirst((string) $this->status),
        };
    }

    public function getBuktiUrlAttribute(): ?string
    {
        return $this->bukti ? Storage::disk('public')->url($this->bukti) : null;
    }

    public function getNamaItemAttribute(): string
    {
        if ($this->transaksiAkun?->akunGame?->judul) {
            return $this->transaksiAkun->akunGame->judul;
        }

        $paket = $this->pesananJoki?->paketJoki;

        if ($paket) {
            return trim($paket->nama_paket.' — '.$paket->game);
        }

        return 'Pesanan Game';
    }

    public function pesananJoki()
    {
        return $this->belongsTo(PesananJoki::class);
    }

    public function transaksiAkun()
    {
        return $this->belongsTo(TransaksiAkun::class);
    }

    public function order(): TransaksiAkun|PesananJoki|null
    {
        return $this->transaksiAkun ?? $this->pesananJoki;
    }

    public function bolehDireviewOleh(?User $user): bool
    {
        $order = $this->order();

        if (! $user || ! $order) {
            return false;
        }

        return $order->user_id === $user->id
            && $order->status === 'selesai'
            && $order->review === null;
    }

    public function getQuantityJokiAttribute(): int
    {
        $pesanan = $this->pesananJoki;

        if (! $pesanan) {
            return 1;
        }

        if ($pesanan->catatan && preg_match('/^\[Jumlah:\s*(\d+)x\]/i', $pesanan->catatan, $matches)) {
            return max(1, (int) $matches[1]);
        }

        $hargaSatuan = (int) ($pesanan->paketJoki?->harga ?? 0);
        if ($hargaSatuan > 0 && $this->jumlah > $hargaSatuan) {
            return max(1, (int) round($this->jumlah / $hargaSatuan));
        }

        return 1;
    }
}
