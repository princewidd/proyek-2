<section>
    <header class="border-b border-gray-100 pb-3.5">
        <h2 class="text-lg font-bold text-[#1e2a44]">
            Informasi Profil
        </h2>
        <p class="mt-0.5 text-xs sm:text-sm text-gray-500">
            Perbarui nama tampilan dan alamat email akun Anda.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-4 space-y-4">
        @csrf
        @method('patch')

        <div>
            <label for="name" style="display: block; margin-bottom: 6px;" class="text-xs font-bold uppercase tracking-wide text-gray-600">Nama Lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name"
                   class="w-full rounded-xl border border-gray-300 bg-gray-50/60 px-4 py-2.5 text-sm text-gray-900 focus:bg-white focus:border-[#1e2a44] focus:ring-2 focus:ring-[#1e2a44]/20 transition">
            <x-input-error class="mt-1.5" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" style="display: block; margin-bottom: 6px;" class="text-xs font-bold uppercase tracking-wide text-gray-600">Alamat Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username"
                   class="w-full rounded-xl border border-gray-300 bg-gray-50/60 px-4 py-2.5 text-sm text-gray-900 focus:bg-white focus:border-[#1e2a44] focus:ring-2 focus:ring-[#1e2a44]/20 transition">
            <x-input-error class="mt-1.5" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2 rounded-xl bg-amber-50 border border-amber-200 p-3">
                    <p class="text-xs text-amber-800">
                        Alamat email Anda belum diverifikasi.
                        <button form="send-verification" class="underline font-semibold hover:text-amber-950">
                            Kirim ulang email verifikasi.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-1.5 font-medium text-xs text-green-600">
                            Tautan verifikasi baru telah dikirim ke email Anda.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-1">
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-[#1e2a44] hover:bg-[#2a3a5c] text-white text-sm font-semibold shadow-sm transition">
                Simpan Perubahan
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }"
                   x-show="show"
                   x-transition
                   x-init="setTimeout(() => show = false, 2500)"
                   class="text-xs font-semibold text-emerald-600 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-lg">
                    Profil berhasil disimpan.
                </p>
            @endif
        </div>
    </form>
</section>