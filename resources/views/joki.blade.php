<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $labelKategori ?? 'Service Piloting' }} {{ $game['name'] }} - ZERO SHOP</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
@php
    $selectedId = request('paket') ?? request('id');
    $selectedPaket = $selectedId ? $paket->firstWhere('id', $selectedId) : $paket->first();
@endphp
<body class="font-sans bg-white text-gray-900 antialiased h-full flex flex-col"
      x-data="{
          pay: false,
          qty: 1,
          pilih: {{ $selectedPaket?->id ?? 'null' }},
          harga: {{ $selectedPaket?->harga ?? 0 }},
          nama: @js($selectedPaket?->nama_paket ?? '')
      }">

    <!-- NAVBAR HEADER -->
    <header class="bg-[#1e2a44] sticky top-0 z-30 shadow-sm shrink-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <a href="{{ route('beranda') }}" class="flex items-center gap-2 shrink-0">
                    <img src="{{ asset('img/beranda/zeroshop-white-49a3bd4-1.png') }}" alt="ZERO SHOP" class="h-9 w-9 rounded object-cover">
                    <span class="text-white font-bold text-lg tracking-wide">ZERO SHOP</span>
                </a>

                <form action="{{ route('beranda') }}" method="GET" class="hidden sm:block flex-1 max-w-md">
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-white/60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <input type="text" name="search" placeholder="Cari game..." class="w-full rounded-full bg-white/10 text-white placeholder-white/60 pl-10 pr-4 py-2 text-sm border-0 focus:ring-2 focus:ring-white/40">
                    </div>
                </form>

                <div class="flex items-center gap-3">
                    @guest
                        <a href="{{ route('login') }}" class="hidden sm:inline-block text-sm text-white/90 hover:text-white">Masuk</a>
                        <a href="{{ route('register') }}" class="hidden sm:inline-block text-sm bg-white text-[#1e2a44] font-medium px-4 py-1.5 rounded-full hover:bg-white/90">Daftar</a>
                    @endguest
                    <a href="{{ auth()->check() ? (auth()->user()->role === 'admin' ? route('dashboard') : route('customer.dashboard')) : route('login') }}" class="text-white/90 hover:text-white" title="{{ auth()->check() && auth()->user()->role === 'admin' ? 'Dashboard Admin' : 'Dashboard Saya' }}">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/><circle cx="12" cy="9" r="3.2"/><path d="M5.5 19.5c1.2-3 3.6-4.5 6.5-4.5s5.3 1.5 6.5 4.5"/>
                        </svg>
                    </a>
                </div>
            </div>

            <form action="{{ route('beranda') }}" method="GET" class="sm:hidden pb-3">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-white/60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input type="text" name="search" placeholder="Cari game..." class="w-full rounded-full bg-white/10 text-white placeholder-white/60 pl-10 pr-4 py-2 text-sm border-0 focus:ring-2 focus:ring-white/40">
                </div>
            </form>
        </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="flex-1 bg-white">

        <!-- CAROUSEL BANNER PROMO -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
            <div x-data="{
                    activeSlide: 0,
                    totalSlides: 3,
                    timer: null,
                    init() {
                        this.timer = setInterval(() => {
                            this.next();
                        }, 4000);
                    },
                    next() {
                        this.activeSlide = (this.activeSlide + 1) % this.totalSlides;
                    },
                    prev() {
                        this.activeSlide = (this.activeSlide - 1 + this.totalSlides) % this.totalSlides;
                    }
                }"
                class="relative rounded-2xl overflow-hidden bg-[#1e2a44] shadow-md group">

                <div class="flex transition-transform duration-700 ease-in-out"
                    :style="'transform: translateX(-' + (activeSlide * 100) + '%);'">
                    <div class="w-full shrink-0">
                        <img src="{{ asset('img/beranda/banner1.png') }}" alt="Promo 1" class="w-full h-auto block object-cover">
                    </div>
                    <div class="w-full shrink-0">
                        <img src="{{ asset('img/beranda/banner2.png') }}" alt="Promo 2" class="w-full h-auto block object-cover">
                    </div>
                    <div class="w-full shrink-0">
                        <img src="{{ asset('img/beranda/banner3.png') }}" alt="Promo 3" class="w-full h-auto block object-cover">
                    </div>
                </div>

                <button @click="prev()"
                        class="absolute left-3 top-1/2 -translate-y-1/2 p-2 bg-black/40 hover:bg-black/70 text-white rounded-full transition opacity-0 group-hover:opacity-100 z-10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <button @click="next()"
                        class="absolute right-3 top-1/2 -translate-y-1/2 p-2 bg-black/40 hover:bg-black/70 text-white rounded-full transition opacity-0 group-hover:opacity-100 z-10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>

                <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex gap-2 z-10">
                    <button @click="activeSlide = 0" :class="activeSlide === 0 ? 'bg-white w-6' : 'bg-white/50 w-2'" class="h-2 rounded-full transition-all duration-300"></button>
                    <button @click="activeSlide = 1" :class="activeSlide === 1 ? 'bg-white w-6' : 'bg-white/50 w-2'" class="h-2 rounded-full transition-all duration-300"></button>
                    <button @click="activeSlide = 2" :class="activeSlide === 2 ? 'bg-white w-6' : 'bg-white/50 w-2'" class="h-2 rounded-full transition-all duration-300"></button>
                </div>
            </div>
        </section>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 space-y-4">

            <!-- BREADCRUMB -->
            <!-- BREADCRUMB -->
            <nav class="flex items-center gap-2 text-xs sm:text-sm text-gray-700 flex-wrap">
                <a href="{{ route('beranda') }}" class="hover:text-[#1e2a44] transition" title="Beranda">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/>
                    </svg>
                </a>
                <span>&rsaquo;</span>
                <a href="{{ route('game.show', $slug) }}" class="hover:text-[#1e2a44] transition truncate">{{ $game['name'] }}</a>
                <span>&rsaquo;</span>
                <a href="{{ route('game.show', ['slug' => $slug, 'tab' => 'joki']) }}" class="hover:text-[#1e2a44] transition">Service Piloting</a>
                @if ($labelKategori && $kategori)
                    <span>&rsaquo;</span>
                    <a href="{{ route('game.show', ['slug' => $slug, 'tab' => 'joki', 'cat' => $kategori]) }}" class="hover:text-[#1e2a44] transition">
                        {{ $labelKategori }}
                    </a>
                @endif
                @if ($selectedPaket)
                    <span>&rsaquo;</span>
                    <span class="font-semibold text-[#1e2a44] truncate">{{ $selectedPaket->nama_paket }}</span>
                @endif
            </nav>

            <!-- TABS (TANPA ICON, SERAGAM DENGAN HALAMAN GAME) -->
            <div class="flex gap-1.5">
                <a href="{{ route('game.show', $slug) }}"
                   class="px-3 py-1.5 rounded-md text-xs sm:text-sm font-semibold transition border border-transparent bg-[#1e2a44]/60 text-white hover:bg-[#1e2a44]/90">
                    Account
                </a>
                <a href="{{ route('game.show', ['slug' => $slug, 'tab' => 'joki']) }}"
                   class="px-3 py-1.5 rounded-md text-xs sm:text-sm font-semibold transition border border-transparent bg-[#1e2a44] text-white">
                    Service Piloting
                </a>
            </div>

            @if ($selectedPaket)
                <!-- DETAIL SERVICE -->
                <section class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_minmax(0,480px)] gap-6 lg:gap-10 items-start pb-10">

                    <!-- KIRI: GAMBAR GAME -->
                    <div class="rounded-lg overflow-hidden bg-[#172038] aspect-[667/366]">
                        <img src="{{ $game['gambar_url'] }}" alt="{{ $game['name'] }}" class="w-full h-full object-cover">
                    </div>

                    <!-- KANAN: IDENTITAS TOKO + CARD NAVY SIMPEL -->
                    <div class="space-y-4">

                        <!-- CARD HARGA & TOMBOL BELI -->
                        <div class="bg-[#1e2a44] text-white rounded-lg p-6 sm:p-8 flex flex-col justify-between">
                            <div>
                                <h1 class="text-xl sm:text-2xl font-semibold leading-snug">
                                    {{ $selectedPaket->nama_paket }}
                                </h1>
                            
                                @if ($selectedPaket->deskripsi)
                                    <p class="text-sm text-white/75 leading-relaxed mt-2">
                                        {{ $selectedPaket->deskripsi }}
                                    </p>
                                @endif

                                <div class="mt-6 pt-5 border-t border-white/15" x-data="{ showAllReviews: false }">
                                    <div class="flex items-start justify-between gap-3 mb-4">
                                        <div>
                                            <h2 class="text-base font-semibold">Ulasan Penjual</h2>
                                            <p class="text-xs text-white/60 mt-1">Ulasan toko dari pembeli</p>
                                        </div>
                                        <div class="text-right shrink-0">
                                            <div class="flex items-center justify-end gap-1.5">
                                                <span class="text-[#f5a844] text-sm">★</span>
                                                <span class="text-sm sm:text-base font-semibold">{{ number_format($sellerRatingAverage, 1) }}/5</span>
                                            </div>
                                            <p class="text-[11px] text-white/60 mt-0.5">{{ $sellerReviewCount }} ulasan</p>
                                        </div>
                                    </div>

                                    @if ($sellerReviews->isEmpty())
                                        <p class="text-sm text-white/60">Belum ada ulasan.</p>
                                    @else
                                        <div class="space-y-4">
                                            @foreach ($sellerReviews as $index => $review)
                                                <div class="flex items-start gap-3" x-show="showAllReviews || {{ $index }} < 5" x-cloak>
                                                    <div class="w-9 h-9 rounded-full bg-[#f5a844] text-[#1e2a44] font-bold text-xs flex items-center justify-center shrink-0 uppercase">
                                                        {{ substr($review->user?->name ?? 'P', 0, 1) }}
                                                    </div>
                                                    <div class="min-w-0 flex-1">
                                                        <div class="flex flex-wrap items-center gap-2">
                                                            <span class="text-sm font-semibold text-white">{{ $review->user?->name ?? 'Pembeli' }}</span>
                                                            <span class="text-xs text-[#f5a844] tracking-wide">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                                                            <span class="text-[11px] text-white/50">{{ $review->created_at?->format('d M Y') }}</span>
                                                        </div>
                                                        <p class="text-[11px] text-[#f5a844]/90 mt-0.5 truncate">{{ $review->item_title }}</p>
                                                        @if ($review->komentar)
                                                            <p class="text-xs sm:text-sm text-white/80 leading-relaxed mt-1">{{ $review->komentar }}</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>

                                        @if ($sellerReviewCount > 5)
                                            <button type="button"
                                                    @click="showAllReviews = !showAllReviews"
                                                    class="mt-4 text-xs sm:text-sm font-semibold text-[#f5a844] hover:text-[#ffbe63] transition">
                                                <span x-show="!showAllReviews">Tampilkan lebih banyak</span>
                                                <span x-show="showAllReviews" x-cloak>Tampilkan lebih sedikit</span>
                                            </button>
                                        @endif
                                    @endif
                                </div>
                                
                                <!-- HARGA (KIRI) & QUANTITY (KANAN) -->
                                <div class="mt-5 flex flex-wrap items-end justify-between gap-4">
                                    <div>
                                        <p class="text-2xl sm:text-3xl font-bold tracking-tight"
                                           x-text="'Rp ' + Number(harga * (qty || 1)).toLocaleString('id-ID')">
                                            Rp {{ number_format($selectedPaket->harga, 0, ',', '.') }}
                                        </p>
                                        <p x-show="qty > 1" x-cloak class="text-xs text-white/60 mt-1">
                                            Rp {{ number_format($selectedPaket->harga, 0, ',', '.') }} / paket
                                        </p>
                                    </div>
                                
                                    <!-- KONTROL QUANTITY (- | INPUT | +) -->
                                    <div class="flex flex-col items-end gap-1">
                                        <span class="text-[11px] text-white/60 font-medium">Jumlah</span>
                                        <div class="inline-flex items-center rounded-md border border-white/30 bg-white/10 overflow-hidden h-9">
                                            <button type="button"
                                                    @click="qty = Math.max(1, (parseInt(qty) || 1) - 1)"
                                                    class="w-9 h-full grid place-items-center text-white font-bold hover:bg-white/20 transition select-none">
                                                &minus;
                                            </button>
                                            <input type="number"
                                                   x-model.number="qty"
                                                   min="1"
                                                   max="99"
                                                   @blur="if (!qty || qty < 1) qty = 1; if (qty > 99) qty = 99;"
                                                   aria-label="Jumlah pesanan"
                                                   class="w-12 h-full bg-transparent text-center text-white text-sm font-semibold border-x border-white/20 focus:outline-none focus:bg-white/15 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                            <button type="button"
                                                    @click="qty = Math.min(99, (parseInt(qty) || 1) + 1)"
                                                    class="w-9 h-full grid place-items-center text-white font-bold hover:bg-white/20 transition select-none">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        
                            <!-- TOMBOL CHAT & BELI SEKARANG -->
                            <div class="flex items-center gap-3 mt-6">
                                <a :href="'{{ route('chat') }}?pesan=' + encodeURIComponent('Halo Admin, saya ingin tanya/order Service Piloting {{ $game['name'] }} - Paket {{ $labelKategori ?? 'Service Piloting' }} ({{ $selectedPaket->nama_paket }} x' + (qty || 1) + ' - Rp ' + Number(harga * (qty || 1)).toLocaleString('id-ID') + ').')"
                                   class="shrink-0 w-12 h-11 grid place-items-center rounded-md bg-white text-[#1e2a44] hover:bg-gray-200 transition"
                                   title="Chat penjual">
                                    <svg class="w-5 h-5" viewBox="0 0 30 30" fill="currentColor" aria-hidden="true">
                                        <path d="M5 4h20a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3H12l-7 5v-5a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3z"/>
                                        <circle cx="10" cy="13" r="1.8" fill="#fff"/>
                                        <circle cx="15" cy="13" r="1.8" fill="#fff"/>
                                        <circle cx="20" cy="13" r="1.8" fill="#fff"/>
                                    </svg>
                                </a>
                            
                                @guest
                                    <a href="{{ route('login') }}" class="flex-1 h-11 grid place-items-center rounded-md bg-white text-[#1e2a44] text-base sm:text-lg font-semibold hover:bg-gray-200 transition">
                                        Beli Sekarang
                                    </a>
                                @else
                                    <button type="button" @click="if (!qty || qty < 1) qty = 1; pay = true" class="flex-1 h-11 grid place-items-center rounded-md bg-white text-[#1e2a44] text-base sm:text-lg font-semibold hover:bg-gray-200 transition">
                                        Beli Sekarang
                                    </button>
                                @endguest
                            </div>
                        </div>
                    </div>
                </div>

            </section>
            @else
                <div class="rounded-lg border border-dashed border-gray-300 p-12 text-center text-sm text-gray-500">
                    Belum ada paket joki tersedia.
                    <a href="{{ route('game.show', ['slug' => $slug, 'tab' => 'joki']) }}" class="text-[#1e2a44] underline">Kembali</a>
                </div>
            @endif

        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-[#1e2a44] shrink-0 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 text-center text-white/70 text-sm">
            &copy; {{ date('Y') }} ZERO SHOP. Semua hak dilindungi.
        </div>
    </footer>

    <!-- MODAL PEMBAYARAN JOKI -->
    @if ($selectedPaket)
    <div x-show="pay" x-cloak class="fixed inset-0 z-50 grid place-items-center p-4" role="dialog" aria-modal="true">
        <div class="absolute inset-0 bg-black/50" @click="pay = false"></div>

        <form method="POST" action="{{ route('beli.joki.store') }}"
              x-show="pay" x-transition.scale.origin.center.duration.200ms
              class="relative w-full max-w-2xl max-h-[calc(100vh-32px)] overflow-auto bg-[#1e2a44] text-white border border-white rounded-lg">

            @csrf
            <input type="hidden" name="paket_joki_id" :value="pilih">
            <input type="hidden" name="quantity" :value="qty || 1">

            <!-- HEADER -->
            <header class="flex items-center gap-4 px-5 sm:px-7 py-4 border-b-[3px] border-white">
                <img src="{{ asset('img/beranda/zeroshop-white-49a3bd4-1.png') }}" alt="ZeroShop" class="w-11 h-11 rounded-lg object-cover shrink-0">
                <h2 class="text-xl sm:text-2xl font-medium">ZeroShop</h2>
                <button type="button" @click="pay = false" aria-label="Tutup" class="ml-auto w-10 h-10 text-3xl leading-none rounded-md hover:bg-white/10 transition">&times;</button>
            </header>

            <!-- BODY -->
            <div class="px-5 sm:px-9 py-5 space-y-4">
                <!-- PAKET TERPILIH -->
                <div class="flex flex-col sm:flex-row items-start gap-4 sm:gap-7 border border-white rounded-xl p-4">
                    <div class="w-full sm:w-48 h-28 shrink-0 rounded bg-[#172038] overflow-hidden">
                        <img src="{{ $game['gambar_url'] }}" alt="" class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="mt-1 text-base sm:text-xl font-medium leading-snug" x-text="nama + (qty > 1 ? ' (' + qty + 'x)' : '')"></p>
                        <p class="mt-3 text-base sm:text-xl font-medium" x-text="'Rp ' + Number(harga * (qty || 1)).toLocaleString('id-ID')"></p>
                    </div>
                </div>

                <!-- CATATAN -->
                <div class="border border-white rounded-xl p-4 space-y-3">
                    <h3 class="text-lg sm:text-xl font-medium">Catatan (opsional)</h3>
                    <p class="text-white/60 text-xs leading-relaxed">Email &amp; password akun game diisi di halaman pembayaran setelah pembayaran dikonfirmasi.</p>
                    <textarea name="catatan" rows="2" placeholder="Catatan tambahan untuk pilot" class="w-full rounded-md bg-white text-gray-900 placeholder-gray-400 px-3 py-2 text-sm border-0 focus:ring-2 focus:ring-[#f5a844]"></textarea>
                </div>

                <!-- RINGKASAN -->
                <section class="border border-white rounded-xl px-5 sm:px-8 py-2">
                    <h3 class="text-lg sm:text-xl font-medium">Order Summary</h3>
                    <dl class="mt-1">
                        <div class="flex justify-between items-center py-2.5 text-base sm:text-xl">
                            <dt class="text-[#9aa1b2]" x-text="'Item price (' + (qty || 1) + 'x)'"></dt>
                            <dd class="font-medium" x-text="'Rp ' + Number(harga * (qty || 1)).toLocaleString('id-ID')"></dd>
                        </div>
                        <div class="flex justify-between items-center py-2.5 text-base sm:text-xl border-t border-white/45">
                            <dt class="text-[#9aa1b2]">Discount</dt>
                            <dd class="font-medium">Rp 0</dd>
                        </div>
                        <div class="flex justify-between items-center py-2.5 text-base sm:text-xl border-t border-white/45">
                            <dt class="text-[#9aa1b2]">Subtotal</dt>
                            <dd class="font-medium text-[#f5a742]" x-text="'Rp ' + Number(harga * (qty || 1)).toLocaleString('id-ID')"></dd>
                        </div>
                    </dl>
                </section>

                <!-- METODE BAYAR -->
                <fieldset class="pl-1">
                    <legend class="text-lg sm:text-xl font-medium">Payment Method</legend>
                    <div class="flex flex-wrap gap-3 sm:gap-6 mt-4">
                        <label class="relative flex items-center justify-center gap-5 sm:gap-8 w-full sm:w-56 h-12 border border-white rounded-md text-lg sm:text-xl font-medium cursor-pointer transition has-[:checked]:bg-white has-[:checked]:text-[#1e2a44] has-[:checked]:shadow-lg">
                            <input type="radio" name="metode" value="qris" class="absolute opacity-0 pointer-events-none" required>
                            <svg class="w-7 h-7" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                                <path d="M3 10V4h6M23 4h6v6M29 22v6h-6M9 28H3v-6"/>
                                <rect x="9" y="9" width="5" height="5"/><rect x="18" y="9" width="5" height="5"/>
                                <rect x="9" y="18" width="5" height="5"/><path d="M18 18h5v5"/>
                            </svg>
                            <span>QRIS</span>
                        </label>
                        <label class="relative flex items-center justify-center gap-5 sm:gap-8 w-full sm:w-56 h-12 border border-white rounded-md text-lg sm:text-xl font-medium cursor-pointer transition has-[:checked]:bg-white has-[:checked]:text-[#1e2a44] has-[:checked]:shadow-lg">
                            <input type="radio" name="metode" value="bank" class="absolute opacity-0 pointer-events-none" checked>
                            <svg class="w-7 h-7" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
                                <path d="M16 3 3 10v3h26v-3zM6 15h4v9H6zM14 15h4v9h-4zM22 15h4v9h-4zM3 26h26v3H3z"/>
                            </svg>
                            <span>Bank Transfer</span>
                        </label>
                    </div>
                </fieldset>

                <!-- PAY NOW -->
                <button type="submit" class="block w-full h-12 sm:h-13 mt-2 bg-white text-[#1e2a44] text-xl sm:text-2xl font-bold rounded-full hover:bg-gray-200 transition">Pay Now</button>
            </div>
        </form>
    </div>
    @endif

</body>
</html>