<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembayaran {{ $pembayaran->kode_pembayaran }} - ZERO SHOP</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="font-sans bg-white text-gray-900 antialiased h-full flex flex-col">

    <!-- NAVBAR HEADER -->
    <header class="bg-[#1e2a44] sticky top-0 z-30 shadow-sm shrink-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <a href="{{ route('beranda') }}" class="flex items-center gap-2 shrink-0">
                    <img src="{{ asset('img/beranda/zeroshop-white-49a3bd4-1.png') }}" alt="ZERO SHOP" class="h-9 w-9 rounded object-cover">
                    <span class="text-white font-bold text-lg tracking-wide">ZERO SHOP</span>
                </a>
                <div class="flex items-center gap-3">
                    <a href="{{ auth()->user()->role === 'admin' ? route('dashboard') : route('customer.dashboard') }}" class="text-sm text-white/90 hover:text-white">Pesanan Saya</a>
                    <x-user-menu icon-class="w-6 h-6" />
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1 bg-white">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-4">

            @if (session('sukses'))
                <div class="rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-4 py-3">
                    {{ session('sukses') }}
                </div>
            @endif

            <!-- STATUS PEMBAYARAN -->
            <section class="rounded-xl bg-[#1e2a44] text-white p-6 sm:p-8">
                <div class="flex items-center justify-between gap-3">
                    <h1 class="text-lg sm:text-xl font-semibold">Status Pembayaran</h1>
                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold text-[#f5a844] border border-[#f5a844]/60">{{ $pembayaran->status_label }}</span>
                </div>

                <dl class="mt-5 space-y-3 text-sm sm:text-base">
                    <div class="flex justify-between gap-4 border-b border-white/20 pb-3">
                        <dt class="text-white/60">Kode Pembayaran</dt>
                        <dd class="font-semibold">{{ $pembayaran->kode_pembayaran }}</dd>
                    </div>
                    @php
                        $item = $pembayaran->transaksiAkun?->akunGame?->judul
                            ?? (($pembayaran->pesananJoki?->paketJoki?->nama_paket ?? '') . ' — ' . ($pembayaran->pesananJoki?->paketJoki?->game ?? ''));
                    @endphp
                    <div class="flex justify-between gap-4 border-b border-white/20 pb-3">
                        <dt class="text-white/60">Item</dt>
                        <dd class="text-right truncate max-w-[60%]" title="{{ $item }}">{{ $item }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 border-b border-white/20 pb-3">
                        <dt class="text-white/60">Metode</dt>
                        <dd class="font-semibold">{{ $pembayaran->metode === 'qris' ? 'QRIS' : 'Bank Transfer' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-white/60">Jumlah</dt>
                        <dd class="font-semibold text-[#f5a844]">Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}</dd>
                    </div>
                </dl>

                <div class="mt-6 rounded-lg bg-white/10 p-4 text-xs sm:text-sm text-white/70 leading-relaxed">
                    @if ($pembayaran->metode === 'qris' && ($snapToken || $pembayaran->status !== 'pending'))
                        Klik "Bayar Sekarang" untuk membuka QRIS — scan dengan aplikasi mobile banking atau e-wallet kamu. Setelah dibayar, status pesanan otomatis terupdate.
                    @else
                        Pesanan kamu menunggu konfirmasi admin. Setelah pembayaran dikonfirmasi, {{ $pembayaran->pesananJoki ? 'pilot akan mulai bekerja di akunmu' : 'data akun akan dikirim' }}.
                    @endif
                </div>

                @if ($pembayaran->metode === 'qris' && $snapToken && $pembayaran->status === 'pending')
                    <div class="mt-5 space-y-3">
                        <button type="button" id="bayar-snap"
                            class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#f5a844] text-[#1e2a44] font-bold hover:bg-[#f5b867] transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 7h4l2 10h10m1-10H9m6 14a1.5 1.5 0 100-3 1.5 1.5 0 000 3zm-8 0a1.5 1.5 0 100-3 1.5 1.5 0 000 3z" />
                            </svg>
                            Bayar Sekarang (QRIS)
                        </button>
                        <p class="text-center text-xs text-white/50">QRIS aktif 24 jam. Salin kode pembayaran kamu: <span class="font-semibold text-white">{{ $pembayaran->kode_pembayaran }}</span></p>
                    </div>
                @endif

                @if ($bolehBatalkan)
                    <div x-data="{ confirmBatal: false }" class="mt-4 pt-4 border-t border-white/15">
                        <button type="button" @click="confirmBatal = true"
                                class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-rose-400/50 bg-rose-500/10 text-rose-300 text-xs sm:text-sm font-semibold hover:bg-rose-500/20 transition">
                            Batalkan Pesanan
                        </button>

                        <!-- MODAL KONFIRMASI BATAL (GAYA ZEROSHOP) -->
                        <div x-show="confirmBatal" x-cloak class="fixed inset-0 z-50 grid place-items-center p-4" role="dialog" aria-modal="true">
                            <div class="absolute inset-0 bg-black/50" @click="confirmBatal = false"></div>

                            <div x-show="confirmBatal" x-transition.scale.origin.center.duration.200ms
                                 class="relative w-full max-w-md bg-[#1e2a44] text-white border border-white rounded-lg overflow-hidden">

                                <!-- HEADER -->
                                <header class="flex items-center gap-3 px-5 py-3.5 border-b-[3px] border-white">
                                    <img src="{{ asset('img/beranda/zeroshop-white-49a3bd4-1.png') }}" alt="ZeroShop" class="w-9 h-9 rounded-lg object-cover shrink-0">
                                    <h3 class="text-lg font-medium">ZeroShop</h3>
                                    <button type="button" @click="confirmBatal = false" aria-label="Tutup" class="ml-auto w-9 h-9 text-2xl leading-none rounded-md hover:bg-white/10 transition">&times;</button>
                                </header>

                                <!-- BODY -->
                                <div class="px-5 py-5 space-y-4">
                                    <div>
                                        <p class="text-base sm:text-lg font-semibold">Batalkan pesanan ini?</p>
                                        <p class="mt-1.5 text-xs sm:text-sm text-white/75 leading-relaxed">
                                            Kode pembayaran <span class="font-semibold text-[#f5a844]">{{ $pembayaran->kode_pembayaran }}</span> akan dibatalkan dan pesanan tidak dilanjutkan.
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-3 pt-2">
                                        <button type="button" @click="confirmBatal = false"
                                                class="flex-1 h-11 rounded-full border border-white text-white text-sm font-semibold hover:bg-white/10 transition">
                                            Kembali
                                        </button>
                                        <form method="POST" action="{{ route('pembayaran.batal', $pembayaran) }}" class="flex-1">
                                            @csrf
                                            <button type="submit"
                                                    class="w-full h-11 rounded-full bg-white text-[#1e2a44] text-sm font-bold hover:bg-gray-200 transition">
                                                Ya, Batalkan
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($pembayaran->transaksiAkun)
                    <a href="{{ route('game.akun.show', ['slug' => \Illuminate\Support\Str::slug($pembayaran->transaksiAkun->akunGame->game), 'akun' => $pembayaran->transaksiAkun->akunGame->id]) }}"
                       class="inline-block mt-5 text-sm text-[#f5a844] hover:underline">&larr; Kembali ke detail akun</a>
                @elseif ($pembayaran->pesananJoki)
                    <a href="{{ auth()->user()->role === 'admin' ? route('dashboard') : route('customer.dashboard') }}"
                       class="inline-block mt-5 text-sm text-[#f5a844] hover:underline">Lihat pesanan saya &rarr;</a>
                @endif
            </section>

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

                    @if (filled($pembayaran->alasan_tolak))
                        <div class="mt-4 rounded-lg bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800">
                            <p class="font-semibold text-rose-700">Bukti Pembayaran Ditolak</p>
                            <p class="mt-1 text-xs sm:text-sm text-rose-700/90 whitespace-pre-line">{{ $pembayaran->alasan_tolak }}</p>
                            <p class="mt-2 text-xs text-rose-600">Silakan unggah ulang bukti transfer yang valid di bawah ini.</p>
                        </div>
                    @endif
                    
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
            @if ($pembayaran->transaksiAkun)
                @php
                    $trxAkun = $pembayaran->transaksiAkun;
                    $sudahLunasAkun = $pembayaran->status === 'paid'
                        || in_array($trxAkun->status, ['proses', 'selesai'], true);
                @endphp

                <section class="rounded-xl bg-white border border-gray-200 p-6 sm:p-8" x-data="{ showPass: false, copiedField: null }">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-lg sm:text-xl font-semibold text-[#1e2a44]">Detail Akun Game</h2>
                        @if ($trxAkun->akun_dikirim_at)
                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Akun Terkirim
                            </span>
                        @endif
                    </div>

                    @if ($trxAkun->akun_dikirim_at && filled($trxAkun->email_akun))
                        <p class="mt-1 text-xs sm:text-sm text-gray-500">
                            Dikirim pada {{ $trxAkun->akun_dikirim_at->format('d M Y, H:i') }}. Segera login dan ubah password serta email pemulihan demi keamanan akunmu.
                        </p>

                        <div class="mt-4 space-y-3 rounded-xl bg-[#1e2a44] text-white p-4 sm:p-5 text-sm">
                            <!-- Email / Login -->
                            <div class="flex items-center justify-between gap-3 border-b border-white/15 pb-3">
                                <div class="min-w-0">
                                    <span class="block text-xs text-white/60">Email / ID Login</span>
                                    <span class="font-semibold text-white break-all">{{ $trxAkun->email_akun }}</span>
                                </div>
                                <button type="button"
                                        @click="navigator.clipboard.writeText(@js($trxAkun->email_akun)); copiedField = 'email'; setTimeout(() => copiedField = null, 2000)"
                                        class="shrink-0 px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-xs font-semibold text-[#f5a844] transition">
                                    <span x-text="copiedField === 'email' ? 'Tersalin!' : 'Salin'"></span>
                                </button>
                            </div>

                            <!-- Username / UID (jika ada) -->
                            @if (filled($trxAkun->username_akun))
                                <div class="flex items-center justify-between gap-3 border-b border-white/15 pb-3">
                                    <div class="min-w-0">
                                        <span class="block text-xs text-white/60">Username / UID</span>
                                        <span class="font-semibold text-white break-all">{{ $trxAkun->username_akun }}</span>
                                    </div>
                                    <button type="button"
                                            @click="navigator.clipboard.writeText(@js($trxAkun->username_akun)); copiedField = 'username'; setTimeout(() => copiedField = null, 2000)"
                                            class="shrink-0 px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-xs font-semibold text-[#f5a844] transition">
                                        <span x-text="copiedField === 'username' ? 'Tersalin!' : 'Salin'"></span>
                                    </button>
                                </div>
                            @endif

                            <!-- Password -->
                            <div class="flex items-center justify-between gap-3 {{ filled($trxAkun->catatan_akun) ? 'border-b border-white/15 pb-3' : '' }}">
                                <div class="min-w-0">
                                    <span class="block text-xs text-white/60">Password</span>
                                    <span class="font-mono font-semibold text-white break-all"
                                          x-text="showPass ? @js($trxAkun->password_akun) : '••••••••••••'"></span>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button type="button" @click="showPass = !showPass"
                                            class="px-2.5 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-xs text-white/80 transition">
                                        <span x-text="showPass ? 'Sembunyikan' : 'Lihat'"></span>
                                    </button>
                                    <button type="button"
                                            @click="navigator.clipboard.writeText(@js($trxAkun->password_akun)); copiedField = 'password'; setTimeout(() => copiedField = null, 2000)"
                                            class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-xs font-semibold text-[#f5a844] transition">
                                        <span x-text="copiedField === 'password' ? 'Tersalin!' : 'Salin'"></span>
                                    </button>
                                </div>
                            </div>

                            <!-- Catatan Admin -->
                            @if (filled($trxAkun->catatan_akun))
                                <div>
                                    <span class="block text-xs text-white/60 mb-1">Catatan dari Admin</span>
                                    <p class="text-xs sm:text-sm text-white/90 whitespace-pre-line">{{ $trxAkun->catatan_akun }}</p>
                                </div>
                            @endif
                        </div>
                    @elseif ($sudahLunasAkun)
                        <p class="mt-2 text-sm text-amber-600">
                            Pembayaran sudah dikonfirmasi. Admin sedang menyiapkan detail login akunmu — halaman ini akan menampilkan email &amp; password segera setelah dikirim.
                        </p>
                    @else
                        <p class="mt-2 text-sm text-gray-500">
                            Email &amp; password akun game akan muncul di sini setelah pembayaranmu dikonfirmasi oleh admin.
                        </p>
                    @endif
                </section>
            @endif
            @if ($pembayaran->pesananJoki)
                <section class="rounded-xl bg-white border border-gray-200 p-6 sm:p-8">
                    <h2 class="text-lg sm:text-xl font-semibold text-[#1e2a44]">Data Akun Game</h2>

                    @if ($bolehIsiDataAkun)
                        <p class="mt-1 text-sm text-gray-500">
                            Pembayaran sudah dikonfirmasi. Isi email &amp; password akun game supaya pilot bisa mulai memproses pesananmu.
                        </p>

                        @if ($errors->any())
                            <div class="mt-4 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3">
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('pembayaran.data-akun', $pembayaran) }}" class="mt-4 space-y-4">
                            @csrf
                            <div>
                                <label for="email_akun" class="block text-xs font-semibold text-gray-600 mb-1">Email / Username / ID Akun</label>
                                <input id="email_akun" type="text" name="email_akun" value="{{ old('email_akun') }}" required
                                    placeholder="Email / username / ID + server"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#f5a844] focus:border-[#f5a844]">
                            </div>
                            <div>
                                <label for="password_akun" class="block text-xs font-semibold text-gray-600 mb-1">Password Akun Game</label>
                                <input id="password_akun" type="text" name="password_akun" required
                                    placeholder="Password akun game"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#f5a844] focus:border-[#f5a844]">
                            </div>
                            <button type="submit"
                                class="w-full inline-flex items-center justify-center px-5 py-3 rounded-xl bg-[#f5a844] text-[#1e2a44] font-bold hover:bg-[#f5b867] transition">
                                Simpan Data Akun
                            </button>
                            <p class="text-xs text-gray-400">Password akun dienkripsi dan hanya dipakai untuk proses piloting.</p>
                        </form>
                    @elseif (filled($pembayaran->pesananJoki->email_akun))
                        <p class="mt-2 text-sm text-emerald-600 font-medium">Data akun sudah tersimpan. Pilot akan segera memproses pesananmu.</p>
                    @else
                        <p class="mt-2 text-sm text-gray-500">Form untuk mengisi email &amp; password akun game akan muncul setelah pembayaran dikonfirmasi.</p>
                    @endif
                </section>
            @endif

            @if ($review)
                <section id="ulasan" class="rounded-xl bg-white border border-gray-200 p-6 sm:p-8">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-lg sm:text-xl font-semibold text-[#1e2a44]">Ulasan Kamu</h2>
                        <span class="text-base text-[#f5a844] tracking-wider" aria-label="Rating {{ $review->rating }} dari 5">
                            {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                        </span>
                    </div>
                    @if ($review->komentar)
                        <p class="mt-3 text-sm text-gray-700 leading-relaxed">"{{ $review->komentar }}"</p>
                    @endif
                    <p class="mt-2 text-xs text-gray-400">Dikirim pada {{ $review->created_at?->format('d M Y, H:i') }}</p>
                </section>
            @elseif ($bolehReview)
                <section id="ulasan" class="rounded-xl bg-white border border-gray-200 p-6 sm:p-8" x-data="{ rating: {{ (int) old('rating', 5) }} }">
                    <h2 class="text-lg sm:text-xl font-semibold text-[#1e2a44]">Beri Ulasan</h2>
                    <p class="mt-1 text-sm text-gray-500">Pesanan kamu sudah selesai. Bagikan pengalamanmu untuk membantu pembeli lain.</p>

                    @if ($errors->hasAny(['rating', 'komentar', 'review']))
                        <div class="mt-4 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach (['rating', 'komentar', 'review'] as $field)
                                    @foreach ($errors->get($field) as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('pembayaran.review.store', $pembayaran) }}" class="mt-4 space-y-4">
                        @csrf
                        <div>
                            <span class="block text-xs font-semibold text-gray-600 mb-2">Rating</span>
                            <div class="flex items-center gap-1.5">
                                @for ($i = 1; $i <= 5; $i++)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="rating" value="{{ $i }}" x-model.number="rating" class="sr-only">
                                        <span class="text-2xl transition select-none"
                                              :class="rating >= {{ $i }} ? 'text-[#f5a844]' : 'text-gray-300'">★</span>
                                    </label>
                                @endfor
                                <span class="ml-2 text-xs font-semibold text-gray-500" x-text="rating + ' / 5'"></span>
                            </div>
                        </div>

                        <div>
                            <label for="komentar" class="block text-xs font-semibold text-gray-600 mb-1">Komentar (opsional)</label>
                            <textarea id="komentar" name="komentar" rows="3" maxlength="1000"
                                placeholder="Ceritakan pengalaman transaksi atau hasil jokimu..."
                                class="w-full rounded-lg border-gray-300 text-sm focus:ring-[#f5a844] focus:border-[#f5a844]">{{ old('komentar') }}</textarea>
                        </div>

                        <button type="submit"
                            class="w-full inline-flex items-center justify-center px-5 py-3 rounded-xl bg-[#f5a844] text-[#1e2a44] font-bold hover:bg-[#f5b867] transition">
                            Kirim Ulasan
                        </button>
                    </form>
                </section>
            @endif

        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-[#1e2a44] shrink-0 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 text-center text-white/70 text-sm">
            &copy; {{ date('Y') }} ZERO SHOP. Semua hak dilindungi.
        </div>
    </footer>

    @if ($pembayaran->metode === 'qris' && $snapToken)
        <script src="{{ config('midtrans.is_production')
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
            data-client-key="{{ config('midtrans.client_key') }}"></script>

        <script>
            const snapToken = @js($snapToken);

            const bayarBtn = document.getElementById('bayar-snap');
            if (bayarBtn) {
                bayarBtn.addEventListener('click', () => {
                    window.snap.pay(snapToken, {
                        onSuccess: () => window.location.reload(),
                        onPending: () => window.location.reload(),
                        onError: () => window.location.reload(),
                    });
                });
            }
        </script>
    @endif

</body>
</html>
