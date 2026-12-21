<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Profil - ZERO SHOP</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="font-sans bg-gray-100 text-gray-900 antialiased min-h-full flex flex-col">

    <!-- NAVBAR HEADER (Senada dengan Beranda & Dashboard) -->
    <header class="bg-[#1e2a44] sticky top-0 z-30 shadow-sm shrink-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <a href="{{ route('beranda') }}" class="flex items-center gap-2 shrink-0">
                    <img src="{{ asset('img/beranda/zeroshop-white-49a3bd4-1.png') }}" alt="ZERO SHOP" class="h-9 w-9 rounded object-cover">
                    <span class="text-white font-bold text-lg tracking-wide">ZERO SHOP</span>
                </a>

                <div class="flex items-center gap-3 text-xs font-semibold">
                    <a href="{{ route('beranda') }}"
                       class="inline-flex items-center justify-center px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition">
                        Beranda
                    </a>
                    <a href="{{ auth()->user()->role === 'admin' ? route('dashboard') : route('customer.dashboard') }}"
                       class="inline-flex items-center justify-center px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition">
                        Dashboard
                    </a>
                    <x-user-menu icon-class="w-6 h-6" />
                </div>
            </div>
        </div>
    </header>

        <!-- KONTEN UTAMA -->
    <main class="flex-1 max-w-4xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        <!-- BANNER KARTU PROFIL (Biru Navy) -->
        <section style="display: flex; align-items: center; justify-content: space-between; gap: 1rem;"
                 class="w-full rounded-2xl bg-[#1e2a44] p-6 text-white shadow-md">
            <div style="display: flex; align-items: center; gap: 1rem;" class="min-w-0">
                <div class="w-14 h-14 rounded-full bg-[#f5a844] text-[#1e2a44] font-extrabold text-xl flex items-center justify-center shrink-0 uppercase">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="min-w-0">
                    <h1 class="text-lg font-bold truncate">{{ auth()->user()->name }}</h1>
                    <p class="text-xs text-white/70 truncate">{{ auth()->user()->email }}</p>
                    <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wider bg-white/10 text-[#f5a844]">
                        {{ auth()->user()->role === 'admin' ? 'Administrator' : 'Member' }}
                    </span>
                </div>
            </div>

            <a href="{{ auth()->user()->role === 'admin' ? route('dashboard') : route('customer.dashboard') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold transition shrink-0">
                <span>Kembali ke Dashboard</span>
            </a>
        </section>

        <!-- FORM PENGATURAN -->
        <div class="space-y-6">
            <div id="informasi-profil" class="rounded-2xl bg-white p-6 sm:p-8 shadow-sm border border-gray-200/80">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div id="ubah-password" class="rounded-2xl bg-white p-6 sm:p-8 shadow-sm border border-gray-200/80">
                @include('profile.partials.update-password-form')
            </div>

            <div id="hapus-akun" class="rounded-2xl bg-white p-6 sm:p-8 shadow-sm border border-red-200/80">
                @include('profile.partials.delete-user-form')
            </div>
        </div>

    </main>

    <!-- FOOTER -->
    <footer class="bg-[#1e2a44] shrink-0 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 text-center text-white/70 text-xs">
            &copy; {{ date('Y') }} ZERO SHOP. Semua hak dilindungi.
        </div>
    </footer>

</body>
</html>