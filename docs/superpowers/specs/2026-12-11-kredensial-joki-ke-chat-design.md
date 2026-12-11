# Kredensial Akun Joki Otomatis Masuk Chat Admin

Tanggal: 2026-12-11
Status: menunggu persetujuan

## Intent

Mitra joki adalah admin itu sendiri. Setelah pembeli menyimpan email & password akun game pada halaman pembayaran, data tersebut harus otomatis masuk ke chat pelanggan↔admin agar admin (mitra) langsung bisa memproses pesanan tanpa membuka database.

## Tujuan

- Saat `BeliController::simpanDataAkun` berhasil, satu pesan berisi kredensial akun game otomatis dibuat di chat pelanggan tersebut dengan admin.
- Pesan muncul sebagai pesan pembeli dan menambah unread admin, sehingga terlihat di Inbox Chat admin.
- Jika pelanggan belum punya chat aktif, chat baru dibuat otomatis ke admin pertama (perilaku sama dengan `ChatController::send`).
- Data pesanan tetap tersimpan seperti sekarang (password tetap terenkripsi di `pesanan_joki`).

## Non-goals

- Tidak menambah role/akun mitra baru.
- Tidak mengirim via email/WhatsApp/Telegram.
- Tidak mengubah dashboard admin atau menambah panel kredensial.
- Tidak mengubah format chat yang ada.

## Anti-goals

- Jangan sampai penyimpanan data akun gagal hanya karena pembuatan chat/pesan gagal.
- Jangan sampai muncul pesan ganda untuk satu pesanan (form memang sudah dikunci sekali isi).

## Pendekatan terpilih

**A. Kirim isi data langsung ke chat.** Opsi B (notifikasi + reveal di dashboard) ditolak karena mitra menginginkan data langsung di chat dan menerima konsekuensi password tersimpan plaintext di pesan chat.

## Cara kerja

1. Di `simpanDataAkun`, setelah `$pesanan->update(...)` berhasil:
   - Ambil chat terakhir pelanggan (`$request->user()->chats()->latest()->first()`).
   - Jika tidak ada atau `status === 'selesai'`, buat `Chat` baru: `pelanggan_id` = user, `admin_id` = user admin pertama (berdasarkan id), `status` = `aktif`.
   - Buat `DetailChat` dengan `pengirim_id` = pelanggan, `dibaca` = false, `pesan` berformat:

     ```
     [Data Akun Game]
     Pesanan: JKI-000001 — Push Mythic (Mobile Legends)
     Email: akun@mail.com
     Password: rahasia123
     ```

   - Update `last_message_at` chat.
2. Pembuatan chat/pesan dibungkus try/catch + `report()`; kegagalan tidak membatalkan respons sukses penyimpanan data.
3. Jika tidak ada admin sama sekali, lewati pengiriman chat (data akun tetap tersimpan).

## Risiko

- Password akun game tersimpan plaintext di `detail_chats.pesan` dan riwayat chat. Ini disetujui pengguna. Enkripsi di `pesanan_joki` tidak diubah.

## Rencana pengujian

- Simpan data akun berhasil → chat dibuat (jika belum ada) dan berisi satu pesan dengan email + password, pengirim = pelanggan, `dibaca` = false.
- Pelanggan sudah punya chat aktif → pesan ditambahkan ke chat yang sama, bukan chat baru.
- Penyimpanan data akun tetap sukses dan pesanan terisi meskipun chat gagal dibuat.
- Regresi: test `JokiCheckoutTest` yang ada tetap hijau.

## File yang disentuh

- `app/Http/Controllers/BeliController.php` — kirim pesan setelah simpan.
- `app/Models/Chat.php` — opsional: helper `openForCustomer(User $customer): ?Chat` agar logika pembuatan chat tidak diduplikasi.
- `tests/Feature/ChatKredensialJokiTest.php` — test baru.
