<?php

namespace Tests\Feature;

use App\Models\Pembayaran;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PembayaranModelTest extends TestCase
{
    public function test_label_status_pembayaran()
    {
        $this->assertSame('Menunggu Pembayaran', (new Pembayaran(['status' => 'pending']))->status_label);
        $this->assertSame('Menunggu Verifikasi', (new Pembayaran(['status' => 'menunggu_verifikasi']))->status_label);
        $this->assertSame('Lunas', (new Pembayaran(['status' => 'paid']))->status_label);
        $this->assertSame('Dibatalkan', (new Pembayaran(['status' => 'batal']))->status_label);
    }

    public function test_bukti_url_null_saat_tanpa_bukti()
    {
        $this->assertNull((new Pembayaran)->bukti_url);
    }

    public function test_bukti_url_memakai_disk_public()
    {
        $pembayaran = new Pembayaran(['bukti' => 'bukti-pembayaran/contoh.png']);

        $this->assertSame(
            Storage::disk('public')->url('bukti-pembayaran/contoh.png'),
            $pembayaran->bukti_url
        );
    }

    public function test_config_rekening_tersedia()
    {
        $this->assertSame('BCA', config('pembayaran.bank.nama'));
        $this->assertSame('1234567890', config('pembayaran.bank.nomor'));
        $this->assertSame('ZeroShop', config('pembayaran.bank.atas_nama'));
    }
}
