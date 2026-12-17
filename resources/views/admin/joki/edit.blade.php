<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Paket Joki - ZERO SHOP</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="font-sans bg-white text-gray-900 antialiased min-h-full flex flex-col">
    <header class="bg-[#1e2a44] sticky top-0 z-30 shadow-sm">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center gap-3 h-14">
            <a href="{{ route('dashboard') }}" class="text-white/80 hover:text-white transition -ml-1">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 19l-7-7 7-7"/></svg>
            </a>
            <span class="text-white font-bold text-lg tracking-wide">Edit Paket Joki</span>
            <div class="flex-1"></div>
            <x-user-menu icon-class="w-6 h-6" />
        </div>
    </header>

    <main class="flex-1">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="rounded-2xl bg-[#1e2a44] p-6 sm:p-8 shadow-md text-white">
                <h1 class="text-xl font-bold text-[#f5a844]">Perbarui Paket Joki</h1>
                <p class="text-sm text-white/60 mt-1">Ubah detail paket joki yang tampil di halaman joki.</p>

                @if ($errors->any())
                    <div class="mt-4 rounded-lg bg-red-500/10 border border-red-400/30 text-red-200 text-sm px-4 py-3">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.joki.update', $paketJoki) }}" method="POST" class="mt-6 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-semibold text-white mb-1">Game <span class="text-[#f5a844]">*</span></label>
                        <select name="game" required
                            class="w-full rounded-xl bg-white/10 border border-white/20 px-3.5 py-2.5 text-sm text-white focus:border-[#f5a844] focus:ring-1 focus:ring-[#f5a844] focus:outline-none">
                            @foreach ($games as $game)
                                <option value="{{ $game->name }}" @selected(old('game', $paketJoki->game) === $game->name) class="text-gray-900">
                                    {{ $game->name }}
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-white/50">Pilih dari daftar game agar paket tetap muncul di halaman game yang benar.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-white mb-1">Nama Paket <span class="text-[#f5a844]">*</span></label>
                        <input type="text" name="nama_paket" value="{{ old('nama_paket', $paketJoki->nama_paket) }}" required
                            class="w-full rounded-xl bg-white/10 border border-white/20 px-3.5 py-2.5 text-sm text-white placeholder-white/40 focus:border-[#f5a844] focus:ring-1 focus:ring-[#f5a844] focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-white mb-1">Kategori</label>
                        <select name="kategori" class="w-full rounded-xl bg-white/10 border border-white/20 px-3.5 py-2.5 text-sm text-white focus:border-[#f5a844] focus:ring-1 focus:ring-[#f5a844] focus:outline-none">
                            <option value="" class="text-gray-900">Pilih kategori</option>
                            @foreach ($kategoriOptions as $value => $label)
                                <option value="{{ $value }}" @selected(old('kategori', $paketJoki->kategori) === $value) class="text-gray-900">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-white mb-1">Harga (IDR) <span class="text-[#f5a844]">*</span></label>
                        <input type="text" name="harga" value="{{ old('harga', $paketJoki->harga) }}" required
                            class="w-full rounded-xl bg-white/10 border border-white/20 px-3.5 py-2.5 text-sm text-white placeholder-white/40 focus:border-[#f5a844] focus:ring-1 focus:ring-[#f5a844] focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-white mb-1">Estimasi Waktu</label>
                        <input type="text" name="estimasi_waktu" value="{{ old('estimasi_waktu', $paketJoki->estimasi_waktu) }}" placeholder="Contoh: 1-2 hari"
                            class="w-full rounded-xl bg-white/10 border border-white/20 px-3.5 py-2.5 text-sm text-white placeholder-white/40 focus:border-[#f5a844] focus:ring-1 focus:ring-[#f5a844] focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-white mb-1">Deskripsi</label>
                        <textarea name="deskripsi" rows="4" placeholder="Detail paket joki"
                            class="w-full rounded-xl bg-white/10 border border-white/20 px-3.5 py-2.5 text-sm text-white placeholder-white/40 focus:border-[#f5a844] focus:ring-1 focus:ring-[#f5a844] focus:outline-none">{{ old('deskripsi', $paketJoki->deskripsi) }}</textarea>
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#f5a844] text-[#1e2a44] text-sm font-bold hover:bg-[#f5b867] transition">Simpan Perubahan</button>
                        <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-xl border border-white/20 text-white text-sm font-semibold hover:bg-white/10 transition">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
