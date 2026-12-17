<x-guest-layout>
    <div class="flex flex-row min-h-[540px] bg-white relative text-gray-900">
        
        <!-- Tombol Close Pop-Up (Pojok Kiri Atas) -->
        <a href="/" class="absolute top-4 right-4 text-gray-400 hover:text-black transition z-20">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </a>

        <!-- KOLOM KIRI: Logo & Brand (TETAP SAMA / TIDAK DIOTAK-ATIK) -->
        <div class="w-1/2 p-8 md:p-12 flex flex-col justify-center items-center text-center border-r border-gray-200">
            <div class="max-w-xs space-y-4">
                <img src="/img/logoLR.png" alt="ZEROSHOP Logo" class="w-52 h-auto mx-auto object-contain">
                <div>
                    <h1 class="text-2xl font-extrabold text-[#111827] tracking-wider uppercase">ZEROSHOP</h1>
                    <p class="text-xs text-gray-400 font-medium mt-1">Game Boosting & Account Store</p>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: Form Register Ber-Stroke -->
        <div class="w-1/2 p-8 md:p-10 flex flex-col justify-center">
            
            <!-- Header Judul -->
            <div class="mb-4  text-center">
                <h2 class="text-2xl font-bold text-[#111827]">Daftar dengan Email</h2>
                <p class="text-xs text-gray-700 font-semibold">Daftar Sekarang</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-3">
                @csrf

                <!-- Username Input dengan Stroke -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Username</label>
                    <input id="username" type="text" name="username" :value="old('username')" required autofocus autocomplete="username"
                        placeholder="Username"
                        class="w-full px-4 py-2.5 bg-[#f3f4f6] border border-gray-300 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:border-gray-600 focus:bg-white focus:ring-1 focus:ring-gray-600 transition">
                    <x-input-error :messages="$errors->get('username')" class="mt-1" />
                </div>

                <!-- Email Input dengan Stroke -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Email</label>
                    <input id="email" type="email" name="email" :value="old('email')" required autocomplete="email"
                        placeholder="email@domain.com"
                        class="w-full px-4 py-2.5 bg-[#f3f4f6] border border-gray-300 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:border-gray-600 focus:bg-white focus:ring-1 focus:ring-gray-600 transition">
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <!-- Password Input dengan Stroke -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Password</label>
                    <div x-data="{ show: false }" style="position: relative; width: 100%;">
<input id="password" :type="show ? 'text' : 'password'" name="password" required autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
                        class="w-full px-4 py-2.5 bg-[#f3f4f6] border border-gray-300 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:border-gray-600 focus:bg-white focus:ring-1 focus:ring-gray-600 transition" style="padding-right: 2.5rem;">
<button type="button" @click="show = !show"
        style="position: absolute; top: 50%; right: 12px; transform: translateY(-50%); background: transparent; border: none; padding: 0; cursor: pointer; display: flex; align-items: center; justify-content: center;"
        class="text-gray-400 hover:text-[#1e2a44] transition"
        :title="show ? 'Sembunyikan password' : 'Lihat password'">
    <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-7.5 9.75-7.5 9.75 7.5 9.75 7.5-3.75 7.5-9.75 7.5S2.25 12 2.25 12z"/>
        <circle cx="12" cy="12" r="3"/>
    </svg>
    <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.584 10.587a2 2 0 002.828 2.828M9.363 5.365A9.466 9.466 0 0112 5.25c6 0 9.75 6.75 9.75 6.75a16.41 16.41 0 01-3.11 3.917M6.61 6.61A16.41 16.41 0 002.25 12s3.75 6.75 9.75 6.75a9.46 9.46 0 003.39-.615"/>
    </svg>
</button>
</div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <!-- Confirm Password Input dengan Stroke -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Konfirmasi Password</label>
                    <div x-data="{ show: false }" style="position: relative; width: 100%;">
<input id="password_confirmation" :type="show ? 'text' : 'password'" name="password_confirmation" required autocomplete="new-password"
                        placeholder="Konfirmasi password"
                        class="w-full px-4 py-2.5 bg-[#f3f4f6] border border-gray-300 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:border-gray-600 focus:bg-white focus:ring-1 focus:ring-gray-600 transition" style="padding-right: 2.5rem;">
<button type="button" @click="show = !show"
        style="position: absolute; top: 50%; right: 12px; transform: translateY(-50%); background: transparent; border: none; padding: 0; cursor: pointer; display: flex; align-items: center; justify-content: center;"
        class="text-gray-400 hover:text-[#1e2a44] transition"
        :title="show ? 'Sembunyikan password' : 'Lihat password'">
    <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-7.5 9.75-7.5 9.75 7.5 9.75 7.5-3.75 7.5-9.75 7.5S2.25 12 2.25 12z"/>
        <circle cx="12" cy="12" r="3"/>
    </svg>
    <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.584 10.587a2 2 0 002.828 2.828M9.363 5.365A9.466 9.466 0 0112 5.25c6 0 9.75 6.75 9.75 6.75a16.41 16.41 0 01-3.11 3.917M6.61 6.61A16.41 16.41 0 002.25 12s3.75 6.75 9.75 6.75a9.46 9.46 0 003.39-.615"/>
    </svg>
</button>
</div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                </div>

                <!-- Tombol Utama Daftar (Full Width) -->
                <div class="pt-2">
                    <button type="submit" class="w-full py-3 bg-[#1b2537] hover:bg-[#111827] text-white text-sm font-semibold rounded-xl transition flex items-center justify-center gap-2 shadow-md">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                        </svg>
                        <span>Daftar</span>
                    </button>
                </div>

                <!-- Spacer -->
                <div class="pt-1"></div>

                <!-- Tombol Akses Cepat Bawah Ber-Stroke -->
                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('login') }}" class="py-2.5 px-4 bg-gray-50 hover:bg-gray-100 border border-gray-300 rounded-xl text-xs font-semibold text-gray-700 transition flex items-center justify-center gap-1.5">
                        <svg class="w-3.5 h-3.5 transform scale-x-[-1]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                        </svg>
                        Masuk
                    </a>
                    
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="py-2.5 px-4 bg-gray-50 hover:bg-gray-100 border border-gray-300 rounded-xl text-xs font-semibold text-gray-700 transition flex items-center justify-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                            Lupa Password
                        </a>
                    @endif
                </div>

            </form>
        </div>

    </div>
</x-guest-layout>