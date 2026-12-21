@props(['action', 'active' => false, 'variant' => 'overlay'])

<form method="POST" action="{{ $action }}" {{ $attributes }}>
    @csrf
    <button type="submit"
            aria-label="{{ $active ? 'Hapus dari favorit' : 'Tambah ke favorit' }}"
            title="{{ $active ? 'Hapus dari favorit' : 'Tambah ke favorit' }}"
            @class([
                'w-full h-full grid place-items-center transition',
                'rounded-md bg-white text-[#1e2a44] hover:bg-gray-200' => $variant === 'action',
                'rounded-full bg-[#1e2a44]/85 shadow-md hover:bg-[#1e2a44]' => $variant !== 'action',
                'text-rose-500' => $active && $variant === 'action',
                'text-rose-400' => $active && $variant !== 'action',
                'text-white hover:text-rose-300' => ! $active && $variant !== 'action',
            ])>
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="{{ $active ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
        </svg>
    </button>
</form>
