<section>
    <header class="border-b border-gray-100 pb-3.5">
        <h2 class="text-lg font-bold text-[#1e2a44]">
            Ubah Password
        </h2>
        <p class="mt-0.5 text-xs sm:text-sm text-gray-500">
            Gunakan kombinasi password yang kuat dan unik untuk menjaga keamanan akun Anda.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-4 space-y-4">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" style="display: block; margin-bottom: 6px;" class="text-xs font-bold uppercase tracking-wide text-gray-600">Password Saat Ini</label>
            <input id="update_password_current_password" name="current_password" type="text" autocomplete="current-password"
                   class="w-full rounded-xl border border-gray-300 bg-gray-50/60 px-4 py-2.5 text-sm text-gray-900 focus:bg-white focus:border-[#1e2a44] focus:ring-2 focus:ring-[#1e2a44]/20 transition">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1.5" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="update_password_password" style="display: block; margin-bottom: 6px;" class="text-xs font-bold uppercase tracking-wide text-gray-600">Password Baru</label>
                <div x-data="{ show: false }" style="position: relative; width: 100%;">
<input id="update_password_password" name="password" :type="show ? 'text' : 'password'" autocomplete="new-password"
                       class="w-full rounded-xl border border-gray-300 bg-gray-50/60 px-4 py-2.5 text-sm text-gray-900 focus:bg-white focus:border-[#1e2a44] focus:ring-2 focus:ring-[#1e2a44]/20 transition" style="padding-right: 2.5rem;">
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
                <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1.5" />
            </div>

            <div>
                <label for="update_password_password_confirmation" style="display: block; margin-bottom: 6px;" class="text-xs font-bold uppercase tracking-wide text-gray-600">Konfirmasi Password</label>
                <div x-data="{ show: false }" style="position: relative; width: 100%;">
<input id="update_password_password_confirmation" name="password_confirmation" :type="show ? 'text' : 'password'" autocomplete="new-password"
                       class="w-full rounded-xl border border-gray-300 bg-gray-50/60 px-4 py-2.5 text-sm text-gray-900 focus:bg-white focus:border-[#1e2a44] focus:ring-2 focus:ring-[#1e2a44]/20 transition" style="padding-right: 2.5rem;">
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
                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1.5" />
            </div>
        </div>

        <div class="flex items-center gap-4 pt-1">
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-[#1e2a44] hover:bg-[#2a3a5c] text-white text-sm font-semibold shadow-sm transition">
                Update Password
            </button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }"
                   x-show="show"
                   x-transition
                   x-init="setTimeout(() => show = false, 2500)"
                   class="text-xs font-semibold text-emerald-600 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-lg">
                    Password berhasil diperbarui.
                </p>
            @endif
        </div>
    </form>
</section>