<div class="space-y-4" x-data="{ reviewTarget: null, rating: 5 }">
    @forelse ($purchases as $item)
        @php
            $order = $item->order();
            $review = $order?->review;
            $bolehReview = $item->bolehDireviewOleh(auth()->user());
        @endphp
        <div class="bg-[#1e2a44] text-white rounded-xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow">
            <div class="space-y-1 min-w-0 flex-1">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-mono text-slate-400">{{ $item->kode_pembayaran ?? 'INV-' . $item->id }}</span>
                    <span class="text-xs text-slate-500">&bull;</span>
                    <span class="text-xs text-slate-400">{{ $item->created_at ? $item->created_at->format('d M Y, H:i') : '-' }}</span>
                </div>
                <h4 class=" text-lg break-words max-w-lg">
                    {{ $item->nama_item ?? $item->item ?? 'Pesanan Game' }}
                    @if ($item->quantity_joki > 1)
                        <span class="text-yellow-400 text-sm font-semibold ml-1">({{ $item->quantity_joki }}x)</span>
                    @endif
                </h4>
                <p class="text-sm text-yellow-400 font-semibold">
                    Rp {{ number_format($item->jumlah ?? $item->total ?? 0, 0, ',', '.') }}
                    @if ($item->quantity_joki > 1)
                        <span class="text-xs text-slate-400 font-normal ml-1">
                            ({{ $item->quantity_joki }} paket &times; Rp {{ number_format(($item->jumlah ?? 0) / $item->quantity_joki, 0, ',', '.') }})
                        </span>
                    @endif
                </p>
                @if ($review)
                    <p class="text-xs text-emerald-300 font-medium pt-1">
                        Ulasan kamu: <span class="text-yellow-400">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                        @if ($review->komentar)
                            <span class="text-slate-300">&mdash; "{{ \Illuminate\Support\Str::limit($review->komentar, 60) }}"</span>
                        @endif
                    </p>
                @endif
            </div>

            <div class="flex items-center gap-3 self-end sm:self-center flex-wrap sm:flex-nowrap sm:shrink-0">
                <span class="px-3 py-1 rounded-full text-xs font-semibold border border-yellow-400/40 bg-yellow-400/10 text-yellow-400 whitespace-nowrap">
                    {{ $item->status_label ?? ucfirst($item->status ?? 'Pending') }}
                </span>

                @if ($bolehReview)
                    <button type="button"
                        data-review-url="{{ route('pembayaran.review.store', $item->id) }}"
                        data-review-title="{{ $item->nama_item }}"
                        @click="rating = 5; reviewTarget = { url: $el.dataset.reviewUrl, title: $el.dataset.reviewTitle }"
                        class="px-4 py-2 rounded-lg bg-yellow-400 text-[#1e2a44] text-xs font-bold hover:bg-yellow-300 transition whitespace-nowrap">
                        Beri Ulasan
                    </button>
                @endif

                @if(isset($item->id))
                    <a href="{{ route('pembayaran.show', $item->id) }}"
                       class="px-4 py-2 rounded-lg bg-white text-[#1e2a44] text-xs font-bold hover:bg-yellow-400 transition whitespace-nowrap">
                        Detail
                    </a>
                @endif
            </div>
        </div>
    @empty
        <div class="bg-white border border-slate-200 rounded-xl p-10 text-center shadow-sm">
            <p class="text-slate-500 font-medium mb-3">Kamu belum memiliki riwayat pembelian.</p>
            <a href="{{ route('beranda') }}" class="inline-block px-5 py-2.5 rounded-lg bg-[#1e2a44] text-white text-sm font-bold hover:bg-slate-800 transition">
                Mulai Belanja
            </a>
        </div>
    @endforelse

    <!-- Modal Beri Ulasan -->
    <div x-show="reviewTarget" x-cloak @keydown.escape.window="reviewTarget = null"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4"
        @click.self="reviewTarget = null">
        <div class="bg-[#1e2a44] text-white rounded-2xl shadow-xl w-full max-w-md p-6 border border-white/15">
            <div class="flex items-center justify-between pb-3 border-b border-white/15">
                <div>
                    <h3 class="text-base font-bold text-yellow-400">Beri Ulasan</h3>
                    <p class="text-xs text-slate-300 truncate mt-0.5" x-text="reviewTarget?.title"></p>
                </div>
                <button type="button" @click="reviewTarget = null" class="text-slate-400 hover:text-white text-lg">✕</button>
            </div>

            <form method="POST" :action="reviewTarget?.url" class="mt-4 space-y-4">
                @csrf
                <div>
                    <span class="block text-xs font-semibold text-slate-300 mb-2">Rating</span>
                    <div class="flex items-center gap-1.5">
                        @for ($i = 1; $i <= 5; $i++)
                            <label class="cursor-pointer">
                                <input type="radio" name="rating" value="{{ $i }}" x-model.number="rating" class="sr-only">
                                <span class="text-2xl transition select-none"
                                      :class="rating >= {{ $i }} ? 'text-yellow-400' : 'text-slate-600'">★</span>
                            </label>
                        @endfor
                        <span class="ml-2 text-xs font-semibold text-slate-300" x-text="rating + ' / 5'"></span>
                    </div>
                </div>

                <div>
                    <label for="modal-komentar" class="block text-xs font-semibold text-slate-300 mb-1">Komentar (opsional)</label>
                    <textarea id="modal-komentar" name="komentar" rows="3" maxlength="1000"
                        placeholder="Ceritakan pengalaman transaksimu..."
                        class="w-full rounded-lg bg-white text-gray-900 placeholder-gray-400 text-sm px-3 py-2 border-0 focus:ring-2 focus:ring-yellow-400"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="reviewTarget = null"
                        class="px-4 py-2 rounded-lg bg-white/10 hover:bg-white/20 text-white text-xs font-semibold transition">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-yellow-400 hover:bg-yellow-300 text-[#1e2a44] text-xs font-bold transition">
                        Kirim Ulasan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>