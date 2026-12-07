# Desain: Upload Bukti Pembayaran Bank

Tanggal: 2026-12-07
Status: menunggu persetujuan

## Intent

Pembeli yang memilih **Bank Transfer** belum bisa mengunggah bukti pembayaran, dan admin
belum punya cara memverifikasinya. Kolom `pembayaran.bukti` sudah ada tetapi tidak terpakai.
Tujuan: pembeli upload bukti, admin verifikasi/tolak, lalu status pembayaran dan pesanan
ikut ter-update.

## Goals

- Form upload bukti di halaman pembayaran untuk metode `bank`.
- Admin melihat bukti dan punya tombol **Verifikasi** / **Tolak** terpisah.
- Verifikasi → `pembayaran.status = paid`, pesanan terkait → `proses`.
- Tolak → `pembayaran.status = pending`, pembeli bisa unggah ulang.
- Label status pembayaran yang rapi (bukan `Menunggu_verifikasi`).
- Info rekening tujuan tampil di halaman pembayaran (dummy, lewat config/env).

## Non-goals

- Integrasi payment gateway untuk bank (tetap manual).
- Notifikasi email/WhatsApp otomatis.
- Riwayat/alasan penolakan yang tersimpan.
- Multi-rekening per metode.

## Anti-goals

- Bukti langsung dianggap lunas tanpa admin (rawan bukti palsu).
- File bukti bisa diakses publik tanpa batas (tetap di disk `public`, path tidak ditebak).

## Approaches

1. **Tombol verifikasi terpisah (dipilih).** Aksi eksplisit admin, status jelas, aman.
2. Konfirmasi lewat dropdown status yang ada. Lebih sedikit UI, tapi tidak ada penanda bukti.
3. Auto-`paid` setelah upload. Ditolak: rawan penyalahgunaan.

## Keputusan

- Rekening dummy di `config/pembayaran.php` + env `BANK_NAMA`, `BANK_NOMOR`,
  `BANK_ATAS_NAMA` (default BCA / 1234567890 / ZeroShop).
- Tombol **Tolak** disertakan.
- Upload hanya untuk metode `bank`, hanya pemilik, hanya saat status
  `pending`/`menunggu_verifikasi`. Bisa unggah ulang (file lama dihapus).
- Validasi file: `jpg,jpeg,png,pdf`, maks 2MB, disk `public`, folder `bukti-pembayaran`.
- Tolak mempertahankan file bukti; pembeli bisa menggantinya.

## Perubahan teknis

- `config/pembayaran.php` baru + entri `.env.example`.
- `Pembayaran`: accessor `status_label` dan `bukti_url` (`Storage::url`).
- Route:
  - `POST /pembayaran/{pembayaran}/bukti` → `BeliController@unggahBukti` (`pembayaran.bukti`)
  - `PATCH /admin/pembayaran/{pembayaran}/verifikasi` → `Admin\PaymentVerificationController@verifikasi`
  - `PATCH /admin/pembayaran/{pembayaran}/tolak` → `Admin\PaymentVerificationController@tolak`
- `BeliController@show`: kirim `bolehUnggahBukti`.
- `Admin\DashboardController`: sertakan `pembayaran_id`, `pembayaran_status`,
  `pembayaran_status_label`, `bukti_url` di tiap order.
- `pembayaran.blade.php`: label status, info rekening, form upload/preview untuk bank.
- `dashboard.blade.php`: di modal detail, tampilkan status pembayaran, preview/link bukti,
  dan form Verifikasi/Tolak saat `menunggu_verifikasi`.
- Verifikasi/tolak memakai form POST + redirect (halaman reload), bukan fetch.

## Alur

1. Checkout bank → pembayaran `pending` → halaman pembayaran menampilkan rekening + upload.
2. Pembeli upload → `menunggu_verifikasi`, file tersimpan, preview tampil.
3. Admin buka detail order → lihat bukti → Verifikasi:
   `paid` + pesanan `proses` (joki otomatis memunculkan form data akun).
   Tolak: kembali `pending`.
4. Pembeli melihat status Lunas / diminta unggah ulang.

## Testing

- Upload oleh pemilik (bank, pending) berhasil; file ada di disk `public`.
- Non-pemilik 403; metode qris 403; status paid 403; tipe file salah ditolak.
- Unggah ulang menghapus file lama.
- Admin verifikasi → `paid` + pesanan `proses`; admin tolak → `pending`.
- Non-admin tidak bisa verifikasi/tolak.
- View: rekening + form muncul untuk bank pending; tombol verifikasi muncul di dashboard.

## Yang diserahkan ke builder

- Detail markup/tailwind mengikuti gaya halaman yang ada.
- Penamaan method/route boleh disesuaikan selama perilaku di atas terpenuhi.
