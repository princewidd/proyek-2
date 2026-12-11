<section class="space-y-5">
    <header class="border-b border-red-100 pb-4">
        <h2 class="text-lg font-bold text-red-600">
            Hapus Akun
        </h2>
        <p class="mt-1 text-xs sm:text-sm text-gray-500">
            Setelah akun dihapus, seluruh data dan riwayat transaksi Anda akan dihapus secara permanen.
        </p>
    </header>

    <div>
        <button type="button"
                x-data=""
                x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
                class="px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-semibold shadow-sm transition">
            Hapus Akun Permanen
        </button>
    </div>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-bold text-[#1e2a44]">
                Yakin ingin menghapus akun Anda?
            </h2>

            <p class="mt-1.5 text-sm text-gray-600">
                Tindakan ini tidak dapat dibatalkan. Masukkan password Anda untuk mengonfirmasi penghapusan akun secara permanen.
            </p>

            <div class="mt-5">
                <label for="password" class="sr-only">Password</label>
                <input id="password"
                       name="password"
                       type="password"
                       placeholder="Masukkan password Anda..."
                       class="w-full rounded-xl border border-gray-300 bg-gray-50/60 px-4 py-2.5 text-sm text-gray-900 focus:bg-white focus:border-red-500 focus:ring-2 focus:ring-red-500/20 transition">
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1.5" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button"
                        x-on:click="$dispatch('close')"
                        class="px-4 py-2 rounded-xl border border-gray-300 text-gray-700 text-sm font-semibold hover:bg-gray-50 transition">
                    Batal
                </button>

                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-semibold transition">
                    Ya, Hapus Akun
                </button>
            </div>
        </form>
    </x-modal>
</section>