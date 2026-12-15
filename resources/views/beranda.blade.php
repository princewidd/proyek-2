<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ZERO SHOP</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-gray-100 text-gray-900 antialiased h-full flex flex-col">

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
                        <input type="text" name="search" value="{{ $search }}" placeholder="Cari game..." class="w-full rounded-full bg-white/10 text-white placeholder-white/60 pl-10 pr-4 py-2 text-sm border-0 focus:ring-2 focus:ring-white/40">
                    </div>
                </form>

                <div class="flex items-center gap-3">
                    @guest
                        <a href="{{ route('login') }}" class="hidden sm:inline-block text-sm text-white/90 hover:text-white">Masuk</a>
                        <a href="{{ route('register') }}" class="hidden sm:inline-block text-sm bg-white text-[#1e2a44] font-medium px-4 py-1.5 rounded-full hover:bg-white/90">Daftar</a>
                    @endguest
                    @if (auth()->check() && auth()->user()->role !== 'admin')
                        <a href="{{ route('chat') }}"
                           x-data="{
                               unread: 0,
                               init() {
                                   this.check();
                                   setInterval(() => this.check(), 3000);
                               },
                               async check() {
                                   try {
                                       const res = await fetch('{{ route('chat.unread') }}', { headers: { 'Accept': 'application/json' } });
                                       if (res.ok) {
                                           const data = await res.json();
                                           this.unread = data.unread;
                                       }
                                   } catch (e) {}
                               }
                           }"
                           class="relative text-white/90 hover:text-white transition p-1"
                           title="Chat CS">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M8 12h8M8 9h8m-9.5 11L4 21V5a2 2 0 012-2h12a2 2 0 012 2v12a2 2 0 01-2 2H6.5z"/>
                            </svg>
                            <span x-show="unread > 0"
                                  x-cloak
                                  style="position: absolute; top: -3px; right: -5px; min-width: 17px; height: 17px; border-radius: 9999px; background-color: #ef4444; color: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.4);">
                                <span x-text="unread > 99 ? '99+' : unread"
                                      style="display: flex; align-items: center; justify-content: center; width: 100%; height: 17px; padding: 0 4px; font-size: 10px; font-weight: 700; line-height: 1;">
                                </span>
                            </span>
                        </a>
                    @endif

                    @if (auth()->check() && auth()->user()->role === 'admin')
                        <a href="{{ route('admin.chat') }}" title="Inbox Chat"
                           x-data="{
                               unread: 0,
                               init() {
                                   this.check();
                                   setInterval(() => this.check(), 3000);
                               },
                               async check() {
                                   try {
                                       const res = await fetch('{{ route('admin.chat.unread') }}', { headers: { 'Accept': 'application/json' } });
                                       if (res.ok) {
                                           const data = await res.json();
                                           this.unread = data.unread;
                                       }
                                   } catch (e) {}
                               }
                           }"
                           class="relative text-white/90 hover:text-white transition p-1">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M8 12h8M8 9h8m-9.5 11L4 21V5a2 2 0 012-2h12a2 2 0 012 2v12a2 2 0 01-2 2H6.5z"/>
                            </svg>
                            <span x-show="unread > 0"
                                  x-cloak
                                  style="position: absolute; top: -3px; right: -5px; min-width: 17px; height: 17px; border-radius: 9999px; background-color: #ef4444; color: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.4);">
                                <span x-text="unread > 99 ? '99+' : unread"
                                      style="display: flex; align-items: center; justify-content: center; width: 100%; height: 17px; padding: 0 4px; font-size: 10px; font-weight: 700; line-height: 1;">
                                </span>
                            </span>
                        </a>

                        <a href="{{ route('admin.akun.create') }}" class="hidden sm:inline-flex items-center justify-center gap-1 px-3 py-1.5 rounded-full bg-[#f5a844] text-[#1e2a44] text-sm font-bold hover:bg-[#f5b867] transition" title="Tambah Listing">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                            <span>Add</span>
                        </a>
                        <a href="{{ route('admin.akun.create') }}" class="sm:hidden inline-flex items-center justify-center gap-1 px-3 py-1.5 rounded-full bg-[#f5a844] text-[#1e2a44] font-bold hover:bg-[#f5b867] transition" title="Tambah Listing">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                        </a>
                    @endif

                    @auth
                        <div class="relative" x-data="{ openProfile: false }" @click.outside="openProfile = false">
                            <button type="button" @click="openProfile = !openProfile" class="flex items-center text-white/90 hover:text-white focus:outline-none p-1" title="Menu Akun">
                                <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/><circle cx="12" cy="9" r="3.2"/><path d="M5.5 19.5c1.2-3 3.6-4.5 6.5-4.5s5.3 1.5 6.5 4.5"/>
                                </svg>
                            </button>

                            <div x-show="openProfile"
                                 x-transition
                                 x-cloak
                                 class="absolute right-0 mt-2 w-48 rounded-xl bg-[#1e2a44] shadow-xl border border-white/15 py-1.5 z-50">
                                <div class="px-4 py-2 border-b border-white/10">
                                    <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-[11px] text-white/60 truncate">{{ auth()->user()->email }}</p>
                                </div>

                                <a href="{{ auth()->user()->role === 'admin' ? route('dashboard') : route('customer.dashboard') }}"
                                   class="flex items-center gap-2.5 px-4 py-2.5 text-sm font-medium text-white hover:bg-white/10 transition">
                                    <svg class="w-4 h-4 text-white/80" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>
                                    </svg>
                                    <span>Dashboard</span>
                                </a>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                            style="color: #f87171;"
                                            class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm font-semibold hover:bg-red-500/15 transition text-left">
                                        <svg style="color: #f87171;" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1"/>
                                        </svg>
                                        <span style="color: #f87171;">Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-white/90 hover:text-white p-1" title="Masuk">
                            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/><circle cx="12" cy="9" r="3.2"/><path d="M5.5 19.5c1.2-3 3.6-4.5 6.5-4.5s5.3 1.5 6.5 4.5"/>
                            </svg>
                        </a>
                    @endauth
                </div>
            </div>

            <form action="{{ route('beranda') }}" method="GET" class="sm:hidden pb-3">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-white/60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari game..." class="w-full rounded-full bg-white/10 text-white placeholder-white/60 pl-10 pr-4 py-2 text-sm border-0 focus:ring-2 focus:ring-white/40">
                </div>
            </form>
        </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="flex-1 bg-gray-100">
        
        <!-- CAROUSEL BANNER PROMO -->
        <!-- CAROUSEL BANNER PROMO (Slide Geser ke Kiri) -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
            <div x-data="{ 
                    activeSlide: 0, 
                    totalSlides: 3,
                    timer: null,
                    init() {
                        this.timer = setInterval(() => {
                            this.next();
                        }, 4000); // Berganti tiap 4 detik
                    },
                    next() {
                        this.activeSlide = (this.activeSlide + 1) % this.totalSlides;
                    },
                    prev() {
                        this.activeSlide = (this.activeSlide - 1 + this.totalSlides) % this.totalSlides;
                    }
                }" 
                class="relative rounded-2xl overflow-hidden bg-[#1e2a44] shadow-md group">
                
                <!-- Track Pembungkus Gambar (Menggeser ke Kiri) -->
                <div class="flex transition-transform duration-700 ease-in-out"
                    :style="'transform: translateX(-' + (activeSlide * 100) + '%);'">
                    
                    <!-- Foto 1 -->
                    <div class="w-full shrink-0">
                        <img src="{{ asset('img/beranda/banner1.png') }}" alt="Promo 1" class="w-full h-auto block object-cover">
                    </div>

                    <!-- Foto 2 (Sesuaikan nama file gambar ke-2 kamu) -->
                    <div class="w-full shrink-0">
                        <img src="{{ asset('img/beranda/banner2.png') }}" alt="Promo 2" class="w-full h-auto block object-cover">
                    </div>

                    <!-- Foto 3 (Sesuaikan nama file gambar ke-3 kamu) -->
                    <div class="w-full shrink-0">
                        <img src="{{ asset('img/beranda/banner3.png') }}" alt="Promo 3" class="w-full h-auto block object-cover">
                    </div>

                </div>

                <!-- Tombol Navigasi Kiri & Kanan -->
                <button @click="prev()" 
                        class="absolute left-3 top-1/2 -translate-y-1/2 p-2 bg-black/40 hover:bg-black/70 text-white rounded-full transition opacity-0 group-hover:opacity-100 z-10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <button @click="next()" 
                        class="absolute right-3 top-1/2 -translate-y-1/2 p-2 bg-black/40 hover:bg-black/70 text-white rounded-full transition opacity-0 group-hover:opacity-100 z-10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>

                <!-- Indicator Dots Bawah -->
                <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex gap-2 z-10">
                    <button @click="activeSlide = 0" :class="activeSlide === 0 ? 'bg-white w-6' : 'bg-white/50 w-2'" class="h-2 rounded-full transition-all duration-300"></button>
                    <button @click="activeSlide = 1" :class="activeSlide === 1 ? 'bg-white w-6' : 'bg-white/50 w-2'" class="h-2 rounded-full transition-all duration-300"></button>
                    <button @click="activeSlide = 2" :class="activeSlide === 2 ? 'bg-white w-6' : 'bg-white/50 w-2'" class="h-2 rounded-full transition-all duration-300"></button>
                </div>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <h2 class="text-lg sm:text-xl font-semibold mb-4 text-gray-900">
                @if($search !== '') Hasil pencarian: "{{ $search }}" @else Pilih Game @endif
            </h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                @foreach ($games as $game)
                    <a href="{{ route('game.show', \Illuminate\Support\Str::slug($game['name'])) }}" class="group rounded-xl overflow-hidden bg-[#1e2a44] shadow hover:shadow-lg transition duration-200">
                        <div class="aspect-video overflow-hidden">
                            <img src="{{ $game['gambar_url'] }}" alt="{{ $game['name'] }}" loading="lazy" decoding="async"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </div>
                        <div class="px-2 py-2">
                            <span class="block text-center text-white text-xs sm:text-sm font-medium truncate">{{ $game['name'] }}</span>
                        </div>
                    </a>
                @endforeach
                @if (count($games) === 0)
                    <div class="col-span-full text-center py-12 text-gray-500">
                        <p class="text-base font-medium">Game tidak ditemukan</p>
                        <a href="{{ route('beranda') }}" class="mt-2 inline-block text-sm text-[#1e2a44] underline">Reset pencarian</a>
                    </div>
                @endif
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="bg-[#1e2a44] shrink-0 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 text-center text-white/70 text-sm">
            &copy; {{ date('Y') }} ZERO SHOP. Semua hak dilindungi.
        </div>
    </footer>

</body>
</html>
