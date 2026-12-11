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
            <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password"
                   class="w-full rounded-xl border border-gray-300 bg-gray-50/60 px-4 py-2.5 text-sm text-gray-900 focus:bg-white focus:border-[#1e2a44] focus:ring-2 focus:ring-[#1e2a44]/20 transition">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1.5" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="update_password_password" style="display: block; margin-bottom: 6px;" class="text-xs font-bold uppercase tracking-wide text-gray-600">Password Baru</label>
                <input id="update_password_password" name="password" type="password" autocomplete="new-password"
                       class="w-full rounded-xl border border-gray-300 bg-gray-50/60 px-4 py-2.5 text-sm text-gray-900 focus:bg-white focus:border-[#1e2a44] focus:ring-2 focus:ring-[#1e2a44]/20 transition">
                <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1.5" />
            </div>

            <div>
                <label for="update_password_password_confirmation" style="display: block; margin-bottom: 6px;" class="text-xs font-bold uppercase tracking-wide text-gray-600">Konfirmasi Password</label>
                <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                       class="w-full rounded-xl border border-gray-300 bg-gray-50/60 px-4 py-2.5 text-sm text-gray-900 focus:bg-white focus:border-[#1e2a44] focus:ring-2 focus:ring-[#1e2a44]/20 transition">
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