# Upload Bukti Pembayaran Bank Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Pembeli bank transfer bisa mengunggah bukti pembayaran; admin bisa memverifikasi atau menolaknya; status pembayaran dan pesanan ikut ter-update.

**Architecture:** Rekening tujuan dibaca dari `config/pembayaran.php`. Bukti disimpan di disk `public` (`bukti-pembayaran`). `Pembayaran` menyediakan accessor `status_label` dan `bukti_url`. Dua endpoint baru: satu untuk pembeli mengunggah, dua untuk admin memverifikasi/menolak. UI memakai form POST + redirect.

**Tech Stack:** Laravel 13, PHP 8.4, Blade, Alpine.js, PHPUnit, SQLite (test), disk `public`.

**Spec:** `docs/superpowers/specs/2026-12-07-upload-bukti-pembayaran-bank-design.md`

## Global Constraints

- Upload hanya untuk `pembayaran.metode === 'bank'`.
- Hanya pemilik pesanan/transaksi (`user_id`) yang boleh mengunggah.
- Upload hanya saat status `pending` atau `menunggu_verifikasi`.
- File: `jpg,jpeg,png,pdf`, maks `2048` KB, disk `public`, folder `bukti-pembayaran`.
- Verifikasi hanya saat `status === 'menunggu_verifikasi'` dan `bukti` terisi.
- Tolak hanya saat `status === 'menunggu_verifikasi'`; bukti dipertahankan.
- Rekening dummy default: `BCA`, `1234567890`, `ZeroShop`.
- Jangan commit tanpa persetujuan eksplisit dari user. Langkah commit di plan ini hanya dijalankan setelah user menyetujui.
- Semua test harus lulus (`php artisan test`) dan file yang diubah bersih menurut Pint.

## Review Focus

1. File >2MB atau tipe salah → ditolak, status dan bukti tidak berubah.
2. Upload saat pembayaran sudah `paid`/`batal` → 403, tidak ada file tersimpan.
3. Unggah ulang → file lama terhapus, tidak menumpuk.
4. Verifikasi tanpa bukti atau saat status bukan `menunggu_verifikasi` → 422.
5. Non-pemilik / non-admin → 403; bukti PDF tidak memecah tampilan (link tetap bisa dibuka).

---

### Task 1: Konfigurasi Rekening & Accessor Pembayaran

**Files:**
- Create: `config/pembayaran.php`
- Modify: `.env.example`
- Modify: `app/Models/Pembayaran.php`
- Test: `tests/Feature/PembayaranModelTest.php`

**Interfaces:**
- Consumes: kolom `pembayaran.status` dan `pembayaran.bukti`.
- Produces: `config('pembayaran.bank.nama|nomor|atas_nama')`; `Pembayaran::$status_label` (string); `Pembayaran::$bukti_url` (?string).

- [ ] **Step 1: Tulis test yang gagal**

```php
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
        $this->assertNull((new Pembayaran())->bukti_url);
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
```

- [ ] **Step 2: Jalankan test untuk memastikan gagal**

Run: `php artisan test --filter=PembayaranModelTest`
Expected: FAIL (config dan accessor belum ada).

- [ ] **Step 3: Buat `config/pembayaran.php`**

```php
<?php

return [
    'bank' => [
        'nama' => env('BANK_NAMA', 'BCA'),
        'nomor' => env('BANK_NOMOR', '1234567890'),
        'atas_nama' => env('BANK_ATAS_NAMA', 'ZeroShop'),
    ],
];
```

- [ ] **Step 4: Tambahkan env dummy ke `.env.example`**

```
BANK_NAMA=BCA
BANK_NOMOR=1234567890
BANK_ATAS_NAMA=ZeroShop
```

- [ ] **Step 5: Tambahkan accessor di `app/Models/Pembayaran.php`**

Tambahkan `use Illuminate\Support\Facades\Storage;` lalu dua method berikut di dalam class:

```php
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
```

- [ ] **Step 6: Jalankan test untuk memastikan lulus**

Run: `php artisan test --filter=PembayaranModelTest`
Expected: PASS.

- [ ] **Step 7: Commit (hanya jika user menyetujui)**

```powershell
git add config/pembayaran.php .env.example app/Models/Pembayaran.php tests/Feature/PembayaranModelTest.php
git commit -m "feat: tambah konfigurasi rekening dan label status pembayaran"
```

---

### Task 2: Upload Bukti oleh Pembeli

**Files:**
- Modify: `routes/web.php:46` (di grup `auth`)
- Modify: `app/Http/Controllers/BeliController.php`
- Modify: `resources/views/pembayaran.blade.php`
- Test: `tests/Feature/PembayaranBuktiTest.php`

**Interfaces:**
- Consumes: `config('pembayaran.bank.*')`, `Pembayaran::$status_label`, `Pembayaran::$bukti_url`.
- Produces: route `pembayaran.bukti` (`POST /pembayaran/{pembayaran}/bukti`); `BeliController@unggahBukti`; view variable `$bolehUnggahBukti` (bool).

- [ ] **Step 1: Tulis test yang gagal**

```php
<?php

namespace Tests\Feature;

use App\Models\PaketJoki;
use App\Models\Pembayaran;
use App\Models\PesananJoki;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PembayaranBuktiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function pembayaranBank(string $status = 'pending'): array
    {
        $pelanggan = User::factory()->create();
        $paket = PaketJoki::create([
            'nama_paket' => 'Push Mythic',
            'game' => 'Mobile Legends',
            'harga' => 100000,
        ]);
        $pesanan = PesananJoki::create([
            'user_id' => $pelanggan->id,
            'paket_joki_id' => $paket->id,
            'status' => 'pending',
        ]);
        $pembayaran = Pembayaran::create([
            'pesanan_joki_id' => $pesanan->id,
            'kode_pembayaran' => 'PAY-BUKTI'.$pesanan->id,
            'metode' => 'bank',
            'jumlah' => 100000,
            'status' => $status,
        ]);

        return [$pembayaran, $pelanggan];
    }

    public function test_pemilik_dapat_mengunggah_bukti_bank()
    {
        [$pembayaran, $pelanggan] = $this->pembayaranBank();

        $this->actingAs($pelanggan)
            ->post(route('pembayaran.bukti', $pembayaran), [
                'bukti' => UploadedFile::fake()->create('bukti.png', 100, 'image/png'),
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $pembayaran->refresh();

        $this->assertSame('menunggu_verifikasi', $pembayaran->status);
        $this->assertNotNull($pembayaran->bukti);
        Storage::disk('public')->assertExists($pembayaran->bukti);
    }

    public function test_bukan_pemilik_tidak_dapat_mengunggah_bukti()
    {
        [$pembayaran] = $this->pembayaranBank();
        $orangLain = User::factory()->create();

        $this->actingAs($orangLain)
            ->post(route('pembayaran.bukti', $pembayaran), [
                'bukti' => UploadedFile::fake()->create('bukti.png', 100, 'image/png'),
            ])
            ->assertForbidden();

        $this->assertNull($pembayaran->fresh()->bukti);
    }

    public function test_metode_qris_tidak_dapat_mengunggah_bukti()
    {
        [$pembayaran, $pelanggan] = $this->pembayaranBank();
        $pembayaran->update(['metode' => 'qris']);

        $this->actingAs($pelanggan)
            ->post(route('pembayaran.bukti', $pembayaran), [
                'bukti' => UploadedFile::fake()->create('bukti.png', 100, 'image/png'),
            ])
            ->assertForbidden();
    }

    public function test_pembayaran_lunas_tidak_dapat_mengunggah_bukti()
    {
        [$pembayaran, $pelanggan] = $this->pembayaranBank('paid');

        $this->actingAs($pelanggan)
            ->post(route('pembayaran.bukti', $pembayaran), [
                'bukti' => UploadedFile::fake()->create('bukti.png', 100, 'image/png'),
            ])
            ->assertForbidden();
    }

    public function test_file_tidak_valid_ditolak()
    {
        [$pembayaran, $pelanggan] = $this->pembayaranBank();

        $this->actingAs($pelanggan)
            ->post(route('pembayaran.bukti', $pembayaran), [
                'bukti' => UploadedFile::fake()->create('bukti.txt', 10, 'text/plain'),
            ])
            ->assertSessionHasErrors('bukti');

        $this->assertSame('pending', $pembayaran->fresh()->status);
        $this->assertNull($pembayaran->fresh()->bukti);
    }

    public function test_unggah_ulang_menghapus_file_lama()
    {
        [$pembayaran, $pelanggan] = $this->pembayaranBank();

        $this->actingAs($pelanggan)
            ->post(route('pembayaran.bukti', $pembayaran), [
                'bukti' => UploadedFile::fake()->create('lama.png', 100, 'image/png'),
            ]);

        $lama = $pembayaran->fresh()->bukti;
        Storage::disk('public')->assertExists($lama);

        $this->actingAs($pelanggan)
            ->post(route('pembayaran.bukti', $pembayaran), [
                'bukti' => UploadedFile::fake()->create('baru.png', 100, 'image/png'),
            ]);

        $baru = $pembayaran->fresh()->bukti;

        $this->assertNotSame($lama, $baru);
        Storage::disk('public')->assertMissing($lama);
        Storage::disk('public')->assertExists($baru);
    }

    public function test_halaman_pembayaran_menampilkan_rekening_dan_form_upload()
    {
        [$pembayaran, $pelanggan] = $this->pembayaranBank();

        $this->actingAs($pelanggan)
            ->get(route('pembayaran.show', $pembayaran))
            ->assertOk()
            ->assertSee('BCA')
            ->assertSee('1234567890')
            ->assertSee('Unggah Bukti');
    }
}
```

- [ ] **Step 2: Jalankan test untuk memastikan gagal**

Run: `php artisan test --filter=PembayaranBuktiTest`
Expected: FAIL (route `pembayaran.bukti` belum ada).

- [ ] **Step 3: Tambahkan route di grup `auth` (`routes/web.php`)**

Setelah route `pembayaran.data-akun`:

```php
Route::post('/pembayaran/{pembayaran}/bukti', [BeliController::class, 'unggahBukti'])
    ->name('pembayaran.bukti');
```

- [ ] **Step 4: Tambahkan `unggahBukti`, `bolehUnggahBukti`, dan flag di `show` pada `BeliController`**

Tambahkan `use Illuminate\Support\Facades\Storage;` di bagian import.

Method publik:

```php
public function unggahBukti(Request $request, Pembayaran $pembayaran)
{
    $pemilikId = $pembayaran->pesananJoki?->user_id ?? $pembayaran->transaksiAkun?->user_id;

    abort_unless($pemilikId !== null && $pemilikId === $request->user()->id, 403);
    abort_unless($pembayaran->metode === 'bank', 403);
    abort_unless(in_array($pembayaran->status, ['pending', 'menunggu_verifikasi'], true), 403);

    $request->validate([
        'bukti' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
    ]);

    if ($pembayaran->bukti) {
        Storage::disk('public')->delete($pembayaran->bukti);
    }

    $path = $request->file('bukti')->store('bukti-pembayaran', 'public');

    $pembayaran->update([
        'bukti' => $path,
        'status' => 'menunggu_verifikasi',
    ]);

    return back()->with('sukses', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.');
}
```

Method privat:

```php
private function bolehUnggahBukti(Request $request, Pembayaran $pembayaran): bool
{
    $pemilikId = $pembayaran->pesananJoki?->user_id ?? $pembayaran->transaksiAkun?->user_id;

    return $pemilikId !== null
        && $pemilikId === $request->user()->id
        && $pembayaran->metode === 'bank'
        && in_array($pembayaran->status, ['pending', 'menunggu_verifikasi'], true);
}
```

Di `show()`, ganti blok return terakhir menjadi:

```php
$pembayaran = $pembayaran->refresh();

return view('pembayaran', [
    'pembayaran' => $pembayaran,
    'snapToken' => $pembayaran->snap_token,
    'bolehIsiDataAkun' => $this->bolehIsiDataAkun($request, $pembayaran),
    'bolehUnggahBukti' => $this->bolehUnggahBukti($request, $pembayaran),
]);
```

- [ ] **Step 5: Perbarui `resources/views/pembayaran.blade.php`**

Ganti badge status (baris 39) menjadi:

```blade
<span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold text-[#f5a844] border border-[#f5a844]/60">{{ $pembayaran->status_label }}</span>
```

Ganti isi blok `@else` pada baris 69 (hapus "Fitur upload bukti pembayaran menyusul."):

```blade
Pesanan kamu menunggu konfirmasi admin. Setelah pembayaran dikonfirmasi, {{ $pembayaran->pesananJoki ? 'pilot akan mulai bekerja di akunmu' : 'data akun akan dikirim' }}.
```

Sisipkan section berikut **setelah** `</section>` Status Pembayaran dan **sebelum** `@if ($pembayaran->pesananJoki)`:

```blade
@if ($pembayaran->metode === 'bank')
    <section class="rounded-xl bg-white border border-gray-200 p-6 sm:p-8">
        <h2 class="text-lg sm:text-xl font-semibold text-[#1e2a44]">Pembayaran Bank Transfer</h2>

        <div class="mt-3 rounded-lg bg-gray-50 border border-gray-200 p-4 text-sm">
            <p class="text-gray-600">Transfer ke rekening berikut:</p>
            <p class="mt-2 font-bold text-[#1e2a44]">
                {{ config('pembayaran.bank.nama') }} — {{ config('pembayaran.bank.nomor') }}
            </p>
            <p class="text-gray-500">a.n. {{ config('pembayaran.bank.atas_nama') }}</p>
            <p class="mt-2 text-xs text-gray-500">
                Nominal: Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }} ·
                Berita transfer: {{ $pembayaran->kode_pembayaran }}
            </p>
        </div>

        @if ($pembayaran->bukti)
            <div class="mt-4">
                <p class="text-xs font-semibold text-gray-600 mb-1">Bukti terunggah</p>
                <a href="{{ $pembayaran->bukti_url }}" target="_blank"
                   class="text-sm text-[#1e2a44] underline">Lihat bukti pembayaran</a>
                @unless (\Illuminate\Support\Str::endsWith(strtolower($pembayaran->bukti), '.pdf'))
                    <img src="{{ $pembayaran->bukti_url }}" alt="Bukti pembayaran"
                         class="mt-2 w-full max-h-56 object-contain rounded-lg border border-gray-200 bg-gray-50">
                @endunless
            </div>
        @endif

        @if ($bolehUnggahBukti)
            <form method="POST" action="{{ route('pembayaran.bukti', $pembayaran) }}"
                  enctype="multipart/form-data" class="mt-4 space-y-3">
                @csrf
                <input type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf" required
                       class="block w-full text-sm text-gray-600 file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-[#1e2a44] file:text-white file:text-xs file:font-semibold">
                @error('bukti')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror
                <button type="submit"
                        class="w-full inline-flex items-center justify-center px-5 py-3 rounded-xl bg-[#f5a844] text-[#1e2a44] font-bold hover:bg-[#f5b867] transition">
                    {{ $pembayaran->bukti ? 'Ganti Bukti' : 'Unggah Bukti' }}
                </button>
                <p class="text-xs text-gray-400">JPG/PNG/PDF, maks 2MB.</p>
            </form>
        @elseif ($pembayaran->status === 'menunggu_verifikasi')
            <p class="mt-4 text-sm text-amber-600">Bukti sedang menunggu verifikasi admin.</p>
        @elseif ($pembayaran->status === 'paid')
            <p class="mt-4 text-sm text-emerald-600 font-medium">Pembayaran sudah diverifikasi.</p>
        @elseif ($pembayaran->status === 'batal')
            <p class="mt-4 text-sm text-rose-600">Pembayaran dibatalkan.</p>
        @endif
    </section>
@endif
```

- [ ] **Step 6: Jalankan test untuk memastikan lulus**

Run: `php artisan test --filter=PembayaranBuktiTest`
Expected: PASS.

- [ ] **Step 7: Commit (hanya jika user menyetujui)**

```powershell
git add routes/web.php app/Http/Controllers/BeliController.php resources/views/pembayaran.blade.php tests/Feature/PembayaranBuktiTest.php
git commit -m "feat: unggah bukti pembayaran bank"
```

---

### Task 3: Verifikasi & Tolak oleh Admin

**Files:**
- Create: `app/Http/Controllers/Admin/PaymentVerificationController.php`
- Modify: `routes/web.php` (grup admin)
- Modify: `app/Http/Controllers/Admin/DashboardController.php`
- Modify: `resources/views/dashboard.blade.php`
- Test: `tests/Feature/PembayaranVerifikasiTest.php`

**Interfaces:**
- Consumes: `Pembayaran::$status_label`, `Pembayaran::$bukti_url`, route `dashboard`.
- Produces: route `admin.pembayaran.verifikasi` dan `admin.pembayaran.tolak`; field order baru `pembayaran_id`, `pembayaran_status`, `pembayaran_status_label`, `bukti_url`.

- [ ] **Step 1: Tulis test yang gagal**

```php
<?php

namespace Tests\Feature;

use App\Models\AkunGame;
use App\Models\PaketJoki;
use App\Models\Pembayaran;
use App\Models\PesananJoki;
use App\Models\TransaksiAkun;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PembayaranVerifikasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);
    }

    private function pembayaranJoki(string $status = 'menunggu_verifikasi', ?string $bukti = 'bukti-pembayaran/bukti.png'): array
    {
        $pelanggan = User::factory()->create();
        $paket = PaketJoki::create([
            'nama_paket' => 'Push Mythic',
            'game' => 'Mobile Legends',
            'harga' => 100000,
        ]);
        $pesanan = PesananJoki::create([
            'user_id' => $pelanggan->id,
            'paket_joki_id' => $paket->id,
            'status' => 'pending',
        ]);
        $pembayaran = Pembayaran::create([
            'pesanan_joki_id' => $pesanan->id,
            'kode_pembayaran' => 'PAY-VERIF'.$pesanan->id,
            'metode' => 'bank',
            'jumlah' => 100000,
            'status' => $status,
            'bukti' => $bukti,
        ]);

        if ($bukti) {
            Storage::disk('public')->put($bukti, 'isi');
        }

        return [$pesanan, $pembayaran, $pelanggan];
    }

    public function test_admin_memverifikasi_bukti_joki()
    {
        [$pesanan, $pembayaran] = $this->pembayaranJoki();

        $this->actingAs($this->admin())
            ->patch(route('admin.pembayaran.verifikasi', $pembayaran))
            ->assertRedirect();

        $this->assertSame('paid', $pembayaran->fresh()->status);
        $this->assertSame('proses', $pesanan->fresh()->status);
    }

    public function test_admin_memverifikasi_bukti_akun()
    {
        $akun = AkunGame::create([
            'game' => 'Mobile Legends',
            'judul' => 'Akun Mythic',
            'harga' => 500000,
            'status' => 'terjual',
            'quantity' => 1,
        ]);
        $transaksi = TransaksiAkun::create([
            'user_id' => User::factory()->create()->id,
            'akun_game_id' => $akun->id,
            'harga_final' => 500000,
            'status' => 'pending',
        ]);
        $pembayaran = Pembayaran::create([
            'transaksi_akun_id' => $transaksi->id,
            'kode_pembayaran' => 'PAY-VERIFAKUN'.$transaksi->id,
            'metode' => 'bank',
            'jumlah' => 500000,
            'status' => 'menunggu_verifikasi',
            'bukti' => 'bukti-pembayaran/akun.png',
        ]);
        Storage::disk('public')->put('bukti-pembayaran/akun.png', 'isi');

        $this->actingAs($this->admin())
            ->patch(route('admin.pembayaran.verifikasi', $pembayaran))
            ->assertRedirect();

        $this->assertSame('paid', $pembayaran->fresh()->status);
        $this->assertSame('proses', $transaksi->fresh()->status);
    }

    public function test_admin_menolak_bukti()
    {
        [, $pembayaran] = $this->pembayaranJoki();

        $this->actingAs($this->admin())
            ->patch(route('admin.pembayaran.tolak', $pembayaran))
            ->assertRedirect();

        $this->assertSame('pending', $pembayaran->fresh()->status);
        $this->assertNotNull($pembayaran->fresh()->bukti);
    }

    public function test_verifikasi_tanpa_bukti_ditolak()
    {
        [, $pembayaran] = $this->pembayaranJoki('pending', null);

        $this->actingAs($this->admin())
            ->patch(route('admin.pembayaran.verifikasi', $pembayaran))
            ->assertStatus(422);
    }

    public function test_tolak_setelah_lunas_ditolak()
    {
        [, $pembayaran] = $this->pembayaranJoki('paid');

        $this->actingAs($this->admin())
            ->patch(route('admin.pembayaran.tolak', $pembayaran))
            ->assertStatus(422);
    }

    public function test_pelanggan_tidak_dapat_memverifikasi()
    {
        [, $pembayaran, $pelanggan] = $this->pembayaranJoki();

        $this->actingAs($pelanggan)
            ->patch(route('admin.pembayaran.verifikasi', $pembayaran))
            ->assertForbidden();
    }

    public function test_dashboard_admin_memuat_data_bukti()
    {
        [, $pembayaran] = $this->pembayaranJoki();

        $this->actingAs($this->admin())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Verifikasi')
            ->assertSee('bukti-pembayaran');
    }
}
```

- [ ] **Step 2: Jalankan test untuk memastikan gagal**

Run: `php artisan test --filter=PembayaranVerifikasiTest`
Expected: FAIL (route verifikasi/tolak belum ada).

- [ ] **Step 3: Buat `app/Http/Controllers/Admin/PaymentVerificationController.php`**

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\RedirectResponse;

class PaymentVerificationController extends Controller
{
    public function verifikasi(Pembayaran $pembayaran): RedirectResponse
    {
        abort_unless(filled($pembayaran->bukti), 422);
        abort_unless($pembayaran->status === 'menunggu_verifikasi', 422);

        $pembayaran->update(['status' => 'paid']);

        if ($pembayaran->pesananJoki?->status === 'pending') {
            $pembayaran->pesananJoki->update(['status' => 'proses']);
        }

        if ($pembayaran->transaksiAkun?->status === 'pending') {
            $pembayaran->transaksiAkun->update(['status' => 'proses']);
        }

        return back()->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    public function tolak(Pembayaran $pembayaran): RedirectResponse
    {
        abort_unless($pembayaran->status === 'menunggu_verifikasi', 422);

        $pembayaran->update(['status' => 'pending']);

        return back()->with('success', 'Bukti pembayaran ditolak. Pembeli dapat mengunggah ulang.');
    }
}
```

- [ ] **Step 4: Tambahkan route di grup admin (`routes/web.php`)**

Tambahkan import `use App\Http\Controllers\Admin\PaymentVerificationController;` lalu, setelah route `admin.orders.status`:

```php
Route::patch('/admin/pembayaran/{pembayaran}/verifikasi', [PaymentVerificationController::class, 'verifikasi'])
    ->name('admin.pembayaran.verifikasi');

Route::patch('/admin/pembayaran/{pembayaran}/tolak', [PaymentVerificationController::class, 'tolak'])
    ->name('admin.pembayaran.tolak');
```

- [ ] **Step 5: Tambahkan field pembayaran ke kedua array order di `Admin\DashboardController`**

Di dalam `return [...]` pada `$ordersAkun` **dan** `$ordersJoki`, setelah key `'metode'`, tambahkan:

```php
'pembayaran_id' => $pembayaran?->id,
'pembayaran_status' => $pembayaran?->status,
'pembayaran_status_label' => $pembayaran?->status_label,
'bukti_url' => $pembayaran?->bukti_url,
```

- [ ] **Step 6: Perbarui `resources/views/dashboard.blade.php`**

(a) Tampilkan flash. Sisipkan sebelum `<!-- Listing Overview -->` (sekitar baris 502):

```blade
@if (session('success'))
    <div class="mb-3 rounded-xl bg-emerald-600/15 border border-emerald-500/30 px-4 py-3 text-xs font-medium text-emerald-800">
        {{ session('success') }}
    </div>
@endif
```

(b) Di modal Detail Transaksi, setelah baris "Metode Pembayaran" dan sebelum baris "Total Harga", sisipkan:

```blade
<div class="flex justify-between">
    <span class="text-white/60">Status Pembayaran</span>
    <span class="font-semibold text-white" x-text="selectedOrder.pembayaran_status_label || '-'"></span>
</div>
<template x-if="selectedOrder.bukti_url">
    <div class="space-y-2">
        <span class="text-white/60 block">Bukti Pembayaran</span>
        <a :href="selectedOrder.bukti_url" target="_blank"
           class="inline-block text-[#f5a844] underline">Lihat Bukti</a>
        <img :src="selectedOrder.bukti_url" alt="Bukti pembayaran"
             x-show="!/\.pdf($|\?)/i.test(selectedOrder.bukti_url)"
             class="w-full max-h-56 object-contain rounded-lg border border-white/15 bg-white/5">
    </div>
</template>
<div x-show="selectedOrder.pembayaran_status === 'menunggu_verifikasi' && selectedOrder.pembayaran_id"
     class="flex gap-2 pt-2">
    <form :action="'/admin/pembayaran/' + selectedOrder.pembayaran_id + '/verifikasi'" method="POST" class="flex-1">
        @csrf
        @method('PATCH')
        <button type="submit"
                class="w-full px-4 py-2 rounded-xl bg-emerald-500 text-white text-xs font-bold hover:bg-emerald-600 transition">
            Verifikasi
        </button>
    </form>
    <form :action="'/admin/pembayaran/' + selectedOrder.pembayaran_id + '/tolak'" method="POST" class="flex-1"
          onsubmit="return confirm('Tolak bukti pembayaran ini?');">
        @csrf
        @method('PATCH')
        <button type="submit"
                class="w-full px-4 py-2 rounded-xl bg-rose-500 text-white text-xs font-bold hover:bg-rose-600 transition">
            Tolak
        </button>
    </form>
</div>
```

- [ ] **Step 7: Jalankan test untuk memastikan lulus**

Run: `php artisan test --filter=PembayaranVerifikasiTest`
Expected: PASS.

- [ ] **Step 8: Jalankan seluruh test dan Pint untuk file yang diubah**

Run: `php artisan test`
Expected: PASS (semua test).

Run: `vendor\bin\pint app\Http\Controllers\Admin\PaymentVerificationController.php app\Http\Controllers\Admin\DashboardController.php app\Http\Controllers\BeliController.php app\Models\Pembayaran.php config\pembayaran.php tests\Feature\PembayaranModelTest.php tests\Feature\PembayaranBuktiTest.php tests\Feature\PembayaranVerifikasiTest.php`
Expected: `passed` (atau memperbaiki format otomatis).

- [ ] **Step 9: Commit (hanya jika user menyetujui)**

```powershell
git add app/Http/Controllers/Admin/PaymentVerificationController.php routes/web.php app/Http/Controllers/Admin/DashboardController.php resources/views/dashboard.blade.php tests/Feature/PembayaranVerifikasiTest.php
git commit -m "feat: admin verifikasi dan tolak bukti pembayaran bank"
```
