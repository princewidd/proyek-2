<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create New Listing - ZERO SHOP</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
        @media (min-width: 768px) {
            .step-row {
                display: grid;
                grid-template-columns: 280px 1fr;
                gap: 28px;
                align-items: start;
            }
            .category-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 16px;
            }
        }
        @media (max-width: 767px) {
            .step-row,
            .category-grid {
                display: flex;
                flex-direction: column;
                gap: 14px;
            }
        }
        .clean-input {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            outline: none !important;
        }
        .field-label {
            display: block;
            margin-bottom: 8px;
        }
        .upload-slot {
            width: 100%;
            height: 110px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }
    </style>
<style>.upload-slot{position:relative}.upload-slot .btn-hapus-foto{opacity:0;transition:opacity .15s ease}.upload-slot:hover .btn-hapus-foto{opacity:1}</style>
</head>

<body
    class="font-sans bg-gray-100 text-gray-900 antialiased min-h-full flex flex-col"
    x-data="listingForm()"
>

    <!-- NAVBAR -->
    <header class="bg-[#1e2a44] sticky top-0 z-30 shadow-md shrink-0">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-14">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#f5a844] hover:text-white transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                Cancel
            </a>

            <h1 class="text-white font-bold text-base sm:text-lg tracking-wide">Create New Listing</h1>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('beranda') }}" class="flex items-center shrink-0">
                    <img src="{{ asset('img/logoLR.png') }}" alt="Logo" class="h-8 w-8 rounded-full object-cover ring-1 ring-[#f5a844]/60">
                </a>
                <x-user-menu icon-class="w-6 h-6" />
            </div>
        </div>
    </header>

    <main class="flex-1 py-8 sm:py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- ERROR VALIDASI -->
            @if ($errors->any())
                <div class="mb-6 rounded-xl bg-red-50 border border-red-300 text-red-800 px-4 py-3 text-sm shadow-sm">
                    <p class="font-bold mb-1">Periksa kembali input listing lu:</p>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                :action="category === 'joki' ? '{{ route('admin.joki.store') }}' : '{{ route('admin.akun.store') }}'"
                method="POST"
                enctype="multipart/form-data"
                style="display: flex; flex-direction: column; gap: 36px;"
            >
                @csrf
                <input type="hidden" name="status" value="tersedia">
                <input type="hidden" name="game" :value="selectedGame" required>
                <input type="hidden" name="kategori" :value="selectedJokiCategory" :required="category === 'joki'">

                <!-- ================= STEP 1: SELECT CATEGORY ================= -->
                <div class="step-row pb-8 border-b border-gray-200">
                    <div style="display: flex; align-items: flex-start; gap: 14px;">
                        <span class="w-7 h-7 rounded-full bg-[#1e2a44] text-[#f5a844] border-2 border-[#f5a844] flex items-center justify-center text-xs font-bold shrink-0 mt-0.5 shadow-sm">
                            1
                        </span>
                        <div>
                            <h2 class="text-sm font-bold text-[#1e2a44]">Select Category</h2>
                            <p class="text-xs text-gray-500 mt-1 leading-relaxed">Pilih kategori produk yang ingin kamu jual.</p>
                        </div>
                    </div>

                    <div class="category-grid">
                        <button
                            type="button"
                            @click="category = 'accounts'"
                            style="display: flex; align-items: flex-start; gap: 14px; padding: 16px;"
                            class="w-full text-left rounded-2xl border-2 transition shadow-sm"
                            :class="category === 'accounts'
                                ? 'bg-[#1e2a44] border-[#f5a844] text-white'
                                : 'bg-white border-gray-200 text-gray-700 hover:border-[#1e2a44]/40'"
                        >
                            <div style="padding: 10px;" class="rounded-xl shrink-0" :class="category === 'accounts' ? 'bg-[#f5a844]/20 text-[#f5a844]' : 'bg-gray-100 text-gray-600'">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold" :class="category === 'accounts' ? 'text-[#f5a844]' : 'text-[#1e2a44]'">Accounts</p>
                                <p class="text-xs mt-1 leading-relaxed" :class="category === 'accounts' ? 'text-white/75' : 'text-gray-500'">
                                    Akun game yang diserahkan penuh kepada pembeli beserta akses login.
                                </p>
                            </div>
                        </button>

                        <button
                            type="button"
                            @click="category = 'joki'"
                            style="display: flex; align-items: flex-start; gap: 14px; padding: 16px;"
                            class="w-full text-left rounded-2xl border-2 transition shadow-sm"
                            :class="category === 'joki'
                                ? 'bg-[#1e2a44] border-[#f5a844] text-white'
                                : 'bg-white border-gray-200 text-gray-700 hover:border-[#1e2a44]/40'"
                        >
                            <div style="padding: 10px;" class="rounded-xl shrink-0" :class="category === 'joki' ? 'bg-[#f5a844]/20 text-[#f5a844]' : 'bg-gray-100 text-gray-600'">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold" :class="category === 'joki' ? 'text-[#f5a844]' : 'text-[#1e2a44]'">Gaming Services (Joki)</p>
                                <p class="text-xs mt-1 leading-relaxed" :class="category === 'joki' ? 'text-white/75' : 'text-gray-500'">
                                    Layanan joki rank, quest, atau farming untuk akun pelanggan.
                                </p>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- ================= STEP 1B: SELECT JOKI SERVICE ================= -->
                <div x-show="category === 'joki'" x-cloak class="step-row pb-8 border-b border-gray-200">
                    <div style="display: flex; align-items: flex-start; gap: 14px;">
                        <span
                            class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold shrink-0 mt-0.5 shadow-sm transition"
                            :class="selectedJokiCategory ? 'bg-[#1e2a44] text-[#f5a844] border-2 border-[#f5a844]' : 'bg-white border-2 border-gray-300 text-gray-600'"
                        >
                            +
                        </span>
                        <div>
                            <h2 class="text-sm font-bold text-[#1e2a44]">Select Joki Service</h2>
                            <p class="text-xs text-gray-500 mt-1 leading-relaxed">Pilih kategori layanan joki agar paket masuk ke fitur yang sesuai.</p>
                            <div x-show="selectedJokiCategory" class="mt-2.5 inline-flex items-center text-xs font-bold text-[#1e2a44] bg-[#f5a844] px-3 py-1 rounded-full shadow-sm">
                                <span x-text="jokiCategories[selectedJokiCategory] || ''"></span>
                            </div>
                        </div>
                    </div>

                    <div>
                        @php
                            $jokiDescs = [
                                'leveling-account' => 'Boost account level & AR',
                                'leveling-character' => 'Upgrade & ascend characters',
                                'maintenance-account' => 'Daily quests, stamina & events',
                                'explorasi' => 'Unlock maps, chests & waypoints',
                                'quest' => 'Main story & world quests',
                            ];
                        @endphp
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(195px, 1fr)); gap: 12px;">
                            @foreach (\App\Models\PaketJoki::KATEGORI as $key => $label)
                                <button
                                    type="button"
                                    @click="selectedJokiCategory = @js($key)"
                                    style="padding: 14px 16px;"
                                    class="w-full text-left rounded-2xl border-2 transition shadow-sm"
                                    :class="selectedJokiCategory === @js($key)
                                        ? 'bg-[#1e2a44] border-[#f5a844] text-white'
                                        : 'bg-white border-gray-200 text-gray-700 hover:border-[#1e2a44]/40'"
                                >
                                    <p class="text-xs font-bold" :class="selectedJokiCategory === @js($key) ? 'text-[#f5a844]' : 'text-[#1e2a44]'">
                                        {{ $label }}
                                    </p>
                                    <p class="text-[11px] mt-1 leading-snug" :class="selectedJokiCategory === @js($key) ? 'text-white/75' : 'text-gray-500'">
                                        {{ $jokiDescs[$key] ?? 'Custom joki service' }}
                                    </p>
                                </button>
                            @endforeach
                        </div>
                        @error('kategori')
                            <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- ================= STEP 2: SELECT GAMES ================= -->
                <div class="step-row pb-8 border-b border-gray-200">
                    <div style="display: flex; align-items: flex-start; gap: 14px;">
                        <span
                            class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold shrink-0 mt-0.5 shadow-sm transition"
                            :class="selectedGame ? 'bg-[#1e2a44] text-[#f5a844] border-2 border-[#f5a844]' : 'bg-white border-2 border-gray-300 text-gray-600'"
                        >
                            2
                        </span>
                        <div>
                            <h2 class="text-sm font-bold text-[#1e2a44]">Select Games</h2>
                            <p class="text-xs text-gray-500 mt-1 leading-relaxed">Pilih game dari akun yang akan dijual.</p>
                            <div x-show="selectedGame" class="mt-2.5 inline-flex items-center text-xs font-bold text-[#1e2a44] bg-[#f5a844] px-3 py-1 rounded-full shadow-sm">
                                <span x-text="selectedGame"></span>
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 16px;" class="bg-[#1e2a44] rounded-2xl p-5 shadow-md">
                        <!-- Search Game -->
                        <div style="display: flex; align-items: center; gap: 10px; padding: 0 14px;" class="rounded-xl bg-white/10 border border-white/15 focus-within:border-[#f5a844] focus-within:ring-1 focus-within:ring-[#f5a844]">
                            <svg class="w-4 h-4 text-white/50 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                            </svg>
                            <input
                                type="text"
                                x-model="gameSearch"
                                placeholder="Search by game name..."
                                class="clean-input w-full py-2.5 px-0 text-sm text-white placeholder-white/50"
                            >
                        </div>

                        <!-- Grid Kartu Game -->
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(115px, 1fr)); gap: 12px;" class="max-h-72 overflow-y-auto pr-1">
                            @foreach ($games as $g)
                                <button
                                    type="button"
                                    x-show="!gameSearch || @js(strtolower($g['name'])).includes(gameSearch.toLowerCase())"
                                    @click="selectGame(@js($g['name']))"
                                    class="group relative rounded-xl overflow-hidden border-2 text-left transition focus:outline-none bg-[#162035]"
                                    :class="selectedGame === @js($g['name'])
                                        ? 'border-[#f5a844] ring-2 ring-[#f5a844]/40'
                                        : 'border-white/10 hover:border-white/40'"
                                >
                                    <div style="height: 88px;" class="w-full bg-[#2a3a5c] overflow-hidden">
                                        <img
                                            src="{{ $g['gambar_url'] }}"
                                            alt="{{ $g['name'] }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition duration-200"
                                        >
                                    </div>
                                    <div class="px-2 py-2 bg-[#162035]">
                                        <p class="text-xs font-semibold text-white truncate">{{ $g['name'] }}</p>
                                    </div>
                                    <div
                                        x-show="selectedGame === @js($g['name'])"
                                        class="absolute top-1.5 right-1.5 w-5 h-5 rounded-full bg-[#f5a844] text-[#1e2a44] flex items-center justify-center text-xs font-bold shadow"
                                    >
                                        ✓
                                    </div>
                                </button>
                            @endforeach
                        </div>

                        <!-- Tambah game baru -->
                        <div class="border-t border-white/10 pt-4">
                            <button
                                type="button"
                                @click="toggleNewGame()"
                                class="inline-flex items-center gap-2 text-xs font-bold text-[#f5a844] hover:text-[#f5b867] transition"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                </svg>
                                <span x-text="showNewGame ? 'Batal tambah game baru' : 'Game tidak ada di daftar? Tambah game baru'"></span>
                            </button>

                            <div x-show="showNewGame" x-cloak class="mt-3" style="display: flex; flex-direction: column; gap: 12px;">
                                <div>
                                    <label class="field-label text-xs font-semibold text-white">Nama Game Baru</label>
                                    <input
                                        type="text"
                                        name="new_game_name"
                                        x-model="newGameName"
                                        @input="onNewGameNameInput()"
                                        :disabled="!showNewGame"
                                        placeholder="Contoh: Apex Legends"
                                        class="w-full rounded-xl bg-white/10 border border-white/20 px-3.5 py-2.5 text-sm text-white placeholder-white/40 focus:border-[#f5a844] focus:ring-1 focus:ring-[#f5a844] focus:outline-none"
                                    >
                                    @error('new_game_name')
                                        <p class="text-xs text-red-300 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="field-label text-xs font-semibold text-white">Gambar Game</label>
                                    <input
                                        type="file"
                                        name="new_game_img"
                                        accept="image/*"
                                        :disabled="!showNewGame"
                                        class="w-full text-xs text-white/80 file:mr-3 file:rounded-lg file:border-0 file:bg-[#f5a844] file:px-3 file:py-2 file:text-[#1e2a44] file:text-xs file:font-bold"
                                    >
                                    <p class="text-[11px] text-white/50 mt-1">Wajib kalau menambah game baru. JPG/PNG/WEBP maks 2MB.</p>
                                    @error('new_game_img')
                                        <p class="text-xs text-red-300 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        @error('game')
                            <p class="text-xs text-red-300">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- ================= STEP 3: PRODUCT DETAILS ================= -->
                <div class="step-row pb-8 border-b border-gray-200">
                    <div style="display: flex; align-items: flex-start; gap: 14px;">
                        <span class="w-7 h-7 rounded-full bg-[#1e2a44] text-[#f5a844] border-2 border-[#f5a844] flex items-center justify-center text-xs font-bold shrink-0 mt-0.5 shadow-sm">
                            3
                        </span>
                        <div>
                            <h2 class="text-sm font-bold text-[#1e2a44]">Product Details</h2>
                            <p class="text-xs text-gray-500 mt-1 leading-relaxed">Jelaskan detail spesifikasi, harga, server, serta metode pengiriman akun.</p>
                        </div>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 18px;">
                        <!-- Card 1: Judul, Harga, Multiple Quantity -->
                        <div style="display: flex; flex-direction: column; gap: 18px;" class="bg-[#1e2a44] rounded-2xl p-5 shadow-md text-white">
                            <div>
                                <label class="field-label text-xs font-semibold text-white"><span x-text="category === 'joki' ? 'Nama Paket' : 'Listing Title'"></span> <span class="text-[#f5a844]">*</span></label>
                                <input
                                    type="text"
                                    x-model="judul"
                                    :name="category === 'joki' ? '' : 'judul'"
                                    value="{{ old('judul') }}"
                                    required
                                    x-show="category === 'accounts'"
                                    placeholder="Contoh: AR 60 Asia | 15x B5 Archon Lengkap + Sign"
                                    class="w-full rounded-xl bg-white/10 border border-white/20 px-3.5 py-2.5 text-sm text-white placeholder-white/40 focus:border-[#f5a844] focus:ring-1 focus:ring-[#f5a844] focus:outline-none"
                                >
                                <input
                                    type="text"
                                    x-model="judul"
                                    x-show="category === 'joki'"
                                    x-cloak
                                    required
                                    placeholder="Contoh: Joki Push Mythic 1 Hari"
                                    class="w-full rounded-xl bg-white/10 border border-white/20 px-3.5 py-2.5 text-sm text-white placeholder-white/40 focus:border-[#f5a844] focus:ring-1 focus:ring-[#f5a844] focus:outline-none"
                                >
                                <input type="hidden" name="nama_paket" :value="judul" x-show="category === 'joki'">
                            </div>

                            <div>
                                <label class="field-label text-xs font-semibold text-white">Price (IDR) <span class="text-[#f5a844]">*</span></label>
                                <div style="display: flex; align-items: center; gap: 10px; padding: 0 14px;" class="rounded-xl bg-white/10 border border-white/20 focus-within:border-[#f5a844] focus-within:ring-1 focus-within:ring-[#f5a844]">
                                    <span class="text-xs font-bold text-[#f5a844] shrink-0">Rp</span>
                                    <input
                                        type="text"
                                        inputmode="numeric"
                                        name="harga"
                                        value="{{ old('harga') ? number_format((int) preg_replace('/\D/', '', old('harga')), 0, ',', '.') : '' }}"
                                        required
                                        placeholder="500.000"
                                        x-on:input="$el.value = $el.value.replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.')"
                                        class="clean-input w-full py-2.5 px-0 text-sm text-white placeholder-white/40"
                                    >
                                </div>
                            </div>

                            <div x-show="category === 'accounts'">
                                <label style="display: inline-flex; align-items: center; gap: 10px;" class="cursor-pointer select-none">
                                    <input
                                        type="checkbox"
                                        name="multiple_quantity"
                                        value="1"
                                        x-model="multipleQuantity"
                                        class="rounded border-white/30 bg-white/10 text-[#f5a844] focus:ring-[#f5a844]"
                                    >
                                    <span class="text-xs font-semibold text-white">Multiple quantity?</span>
                                </label>

                                <div x-show="multipleQuantity" x-cloak class="mt-3">
                                    <label class="field-label text-xs text-white/70">Jumlah Stok Tersedia</label>
                                    <input
                                        type="number"
                                        name="quantity"
                                        value="{{ old('quantity', 1) }}"
                                        min="1"
                                        class="w-40 rounded-xl bg-white/10 border border-white/20 px-3.5 py-2 text-sm text-white focus:border-[#f5a844] focus:outline-none"
                                    >
                                </div>
                            </div>
                        </div>

                        <!-- Card 2: Server, Linked, Description, Tags -->
                        <div style="display: flex; flex-direction: column; gap: 20px;" class="bg-[#1e2a44] rounded-2xl p-5 shadow-md text-white">
                            <!-- Server -->
                            <div x-show="category === 'accounts'">
                                <label class="field-label text-xs font-semibold text-white">Server</label>
                                <select
                                    name="server"
                                    class="w-full rounded-xl bg-[#2a3a5c] border border-white/20 px-3.5 py-2.5 text-sm text-white focus:border-[#f5a844] focus:ring-1 focus:ring-[#f5a844] focus:outline-none"
                                >
                                    <option value="">Please select one option</option>
                                    <option value="Asia" @selected(old('server') === 'Asia')>Asia</option>
                                    <option value="SEA" @selected(old('server') === 'SEA')>SEA (Southeast Asia)</option>
                                    <option value="America" @selected(old('server') === 'America')>America</option>
                                    <option value="Europe" @selected(old('server') === 'Europe')>Europe</option>
                                    <option value="TW/HK/MO" @selected(old('server') === 'TW/HK/MO')>TW / HK / MO</option>
                                    <option value="Global" @selected(old('server') === 'Global')>Global</option>
                                </select>
                            </div>

                            <!-- Account Linked Checkbox -->
                            <div x-show="category === 'accounts'">
                                
                            </div>

                            <!-- Joki: Kategori & Estimasi -->
                            <div x-show="category === 'joki'" x-cloak style="display: flex; flex-direction: column; gap: 18px;">

                                <div>
                                    <label class="field-label text-xs font-semibold text-white">Estimasi Waktu</label>
                                    <input
                                        type="text"
                                        name="estimasi_waktu"
                                        value="{{ old('estimasi_waktu') }}"
                                        placeholder="Contoh: 1-3 hari"
                                        class="w-full rounded-xl bg-white/10 border border-white/20 px-3.5 py-2.5 text-sm text-white placeholder-white/40 focus:border-[#f5a844] focus:ring-1 focus:ring-[#f5a844] focus:outline-none"
                                    >
                                </div>
                            </div>

                            <!-- Descriptions -->
                            <div>
                                <label class="field-label text-xs font-semibold text-white">Descriptions</label>
                                <div class="rounded-xl border border-white/20 overflow-hidden bg-white/5">
                                    <div style="display: flex; align-items: center; gap: 6px;" class="px-3 py-1.5 border-b border-white/15 bg-white/5 text-xs text-white/80">
                                        <button type="button" @click="insertFormat('**', '**')" class="px-2.5 py-1 rounded hover:bg-white/10 font-bold" title="Bold">B</button>
                                        <button type="button" @click="insertFormat('_', '_')" class="px-2.5 py-1 rounded hover:bg-white/10 italic" title="Italic">I</button>
                                        <button type="button" @click="insertFormat('\n- ', '')" class="px-2.5 py-1 rounded hover:bg-white/10" title="Bullet List">• List</button>
                                    </div>
                                    <textarea
                                        x-ref="descInput"
                                        name="deskripsi"
                                        rows="4"
                                        placeholder="Tulis detail akun (Rank, Karakter/Skin, Senjata, Login via apa, dll)..."
                                        class="clean-input w-full px-3.5 py-2.5 text-sm text-white placeholder-white/40"
                                    >{{ old('deskripsi') }}</textarea>
                                </div>
                            </div>

                            <!-- Tags -->
                            <div x-show="category === 'accounts'">
                                <label class="field-label text-xs font-semibold text-white">Tags</label>
                                <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px;" class="rounded-xl bg-white/10 border border-white/20 px-3 py-2 focus-within:border-[#f5a844]">
                                    <template x-for="(tag, index) in tags" :key="index">
                                        <span style="display: inline-flex; align-items: center; gap: 6px;" class="px-2.5 py-1 rounded-lg bg-[#f5a844] text-[#1e2a44] text-xs font-bold">
                                            <span x-text="tag"></span>
                                            <button type="button" @click="removeTag(index)" class="hover:text-red-700">×</button>
                                            <input type="hidden" name="tags[]" :value="tag">
                                        </span>
                                    </template>

                                    <input
                                        type="text"
                                        x-model="tagInput"
                                        @keydown.enter.prevent="addTag()"
                                        @keydown.comma.prevent="addTag()"
                                        placeholder="Ketik tag lalu tekan Enter (misal: Sultan, Full Akses)..."
                                        class="clean-input flex-1 min-w-[180px] p-1 text-sm text-white placeholder-white/40"
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ================= STEP 4: UPLOAD IMAGES ================= -->
                <div class="step-row pb-6" x-show="category === 'accounts'">
                    <div style="display: flex; align-items: flex-start; gap: 14px;">
                        <span class="w-7 h-7 rounded-full bg-[#1e2a44] text-[#f5a844] border-2 border-[#f5a844] flex items-center justify-center text-xs font-bold shrink-0 mt-0.5 shadow-sm">
                            4
                        </span>
                        <div>
                            <h2 class="text-sm font-bold text-[#1e2a44]">Upload Images</h2>
                            <p class="text-xs text-gray-500 mt-1 leading-relaxed">Upload foto cover utama (kotak pertama) dan maksimal 7 screenshot tambahan.</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
                        <div style="display: grid; grid-template-columns: repeat(4, 110px); gap: 12px;">
                            <!-- Slot 1: Gambar Utama -->
                            <label class="upload-slot rounded-xl bg-[#1e2a44] border-2 border-dashed border-[#f5a844] hover:bg-[#263556] transition">
                                <template x-if="mainPreview">
                                    <img :src="mainPreview" style="width: 100%; height: 100%; object-fit: cover;">
                                </template>
                                <template x-if="!mainPreview">
                                    <div class="text-center p-1.5">
                                        <svg class="w-5 h-5 text-[#f5a844] mx-auto" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/>
                                        </svg>
                                        <span class="block text-[10px] font-bold text-[#f5a844] mt-1">Cover</span>
                                    </div>
                                </template>
                                <input
                                    type="file"
                                    name="gambar"
                                    accept="image/jpeg,image/png,image/webp"
                                    @change="previewMain($event)"
                                    class="hidden"
                                >
                            </label>

                            <!-- Slot 2 - 8: Gambar Tambahan (7 slot = pas 2 baris x 4 kolom) -->
                            <template x-for="slot in 7" :key="slot">
                                <label x-data="{ hover: false }" @mouseenter="hover = true" @mouseleave="hover = false" class="upload-slot rounded-xl bg-[#1e2a44] border border-white/15 hover:border-[#f5a844] transition" style="position: relative;">
                                    <template x-if="extraPreviews[slot - 1]">
                                        <div style="width: 100%; height: 100%; position: relative;"><img :src="extraPreviews[slot - 1]" style="width: 100%; height: 100%; object-fit: cover;"><button type="button" x-show="hover" @click.prevent.stop="extraPreviews[slot - 1] = null; $event.target.closest('label').querySelector('input').value = ''" style="position: absolute; top: 5px; right: 5px; width: 22px; height: 22px; border-radius: 9999px; background: rgba(239,68,68,0.95); color: #fff; font-size: 12px; font-weight: bold; display: flex; align-items: center; justify-content: center; z-index: 10;" title="Hapus foto ini">✕</button></div>
                                    </template>
                                    <template x-if="!extraPreviews[slot - 1]">
                                        <div class="text-center">
                                            <svg class="w-5 h-5 text-white/40 mx-auto" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/>
                                            </svg>
                                            <span class="block text-[10px] text-white/40 mt-0.5" x-text="'Foto ' + (slot + 1)"></span>
                                        </div>
                                    </template>
                                    <input
                                        type="file"
                                        name="gambar_tambahan[]"
                                        accept="image/jpeg,image/png,image/webp"
                                        @change="previewExtra($event, slot - 1)"
                                        class="hidden"
                                    >
                                </label>
                            </template>
                        </div>
                        <p class="text-[11px] text-gray-500 mt-3">Format JPG, PNG, atau WEBP. Maksimal 2MB per foto.</p>
                    </div>
                </div>

                <!-- TOMBOL SUBMIT -->
                <div style="display: flex; align-items: center; justify-content: flex-end; gap: 12px;" class="pt-6 border-t border-gray-200">
                    <a
                        href="{{ route('dashboard') }}"
                        class="px-5 py-2.5 rounded-xl bg-white border border-gray-300 text-gray-700 text-sm font-semibold hover:bg-gray-100 transition"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="px-6 py-2.5 rounded-xl bg-[#f5a844] text-[#1e2a44] text-sm font-bold hover:bg-[#f5b867] shadow-md transition"
                    >
                        Publish Listing
                    </button>
                </div>

            </form>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-[#1e2a44] shrink-0 mt-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-4 text-center text-white/70 text-xs">
            &copy; {{ date('Y') }} ZERO SHOP Admin. Semua hak dilindungi.
        </div>
    </footer>

    <script>
        function listingForm() {
            return {
                category: @js(old('kategori') ? 'joki' : 'accounts'),
                selectedJokiCategory: @js(old('kategori', 'leveling-account')),
                jokiCategories: @js(\App\Models\PaketJoki::KATEGORI),
                judul: @js(old('judul')),
                gameSearch: '',
                selectedGame: @js(old('game', $games->first()?->name ?? '')),
                showNewGame: @js((bool) old('new_game_name')),
                newGameName: @js(old('new_game_name', '')),
                multipleQuantity: @js((bool) old('multiple_quantity', false)),
                tags: @js(old('tags', [])),
                tagInput: '',
                mainPreview: null,
                extraPreviews: Array(7).fill(null),

                selectGame(name) {
                    this.selectedGame = name;
                    this.showNewGame = false;
                    this.newGameName = '';
                },

                toggleNewGame() {
                    this.showNewGame = !this.showNewGame;

                    if (this.showNewGame) {
                        this.selectedGame = this.newGameName;
                    } else {
                        this.newGameName = '';
                        this.selectedGame = @js($games->first()?->name ?? '');
                    }
                },

                onNewGameNameInput() {
                    if (this.showNewGame) {
                        this.selectedGame = this.newGameName;
                    }
                },

                addTag() {
                    const val = this.tagInput.trim().replace(/,$/, '');
                    if (val && !this.tags.includes(val) && this.tags.length < 10) {
                        this.tags.push(val);
                    }
                    this.tagInput = '';
                },

                removeTag(index) {
                    this.tags.splice(index, 1);
                },

                insertFormat(prefix, suffix) {
                    const el = this.$refs.descInput;
                    const start = el.selectionStart;
                    const end = el.selectionEnd;
                    const text = el.value;
                    const selected = text.substring(start, end);
                    el.value = text.substring(0, start) + prefix + selected + suffix + text.substring(end);
                    el.focus();
                },

                previewMain(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.mainPreview = URL.createObjectURL(file);
                    }
                },

                previewExtra(event, index) {
                    const file = event.target.files[0];
                    if (file) {
                        this.extraPreviews[index] = URL.createObjectURL(file);
                    }
                }
            }
        }
    </script>
</body>
</html>

