@props(['iconClass' => 'w-7 h-7', 'showProfile' => false])

@auth
    @php
        $user = auth()->user();
        $dashboardRouteName = $user->role === 'admin' ? 'dashboard' : 'customer.dashboard';
        $onDashboard = request()->routeIs($dashboardRouteName);
    @endphp

    <div class="relative shrink-0" x-data="{ openUserMenu: false }" @click.outside="openUserMenu = false">
        <button type="button"
                @click="openUserMenu = !openUserMenu"
                class="flex items-center text-white/90 hover:text-white focus:outline-none p-1"
                title="Menu Akun"
                aria-label="Menu Akun">
            <svg class="{{ $iconClass }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><circle cx="12" cy="9" r="3.2"/><path d="M5.5 19.5c1.2-3 3.6-4.5 6.5-4.5s5.3 1.5 6.5 4.5"/>
            </svg>
        </button>

        <div x-show="openUserMenu"
             x-transition
             x-cloak
             class="absolute right-0 mt-2 w-48 rounded-xl bg-[#1e2a44] shadow-xl border border-white/15 py-1.5 z-50 text-left">
            <div class="px-4 py-2 border-b border-white/10">
                <p class="text-xs font-bold text-white truncate">{{ $user->name }}</p>
                <p class="text-[11px] text-white/60 truncate">{{ $user->email }}</p>
            </div>

            @if ($onDashboard)
                <a href="{{ route('beranda') }}"
                   class="flex items-center gap-2.5 px-4 py-2.5 text-sm font-medium text-white hover:bg-white/10 transition">
                    <svg class="w-4 h-4 text-white/80" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5M5.25 9.75V21h13.5V9.75"/>
                    </svg>
                    <span>Beranda</span>
                </a>
            @else
                <a href="{{ $user->role === 'admin' ? route('dashboard') : route('customer.dashboard') }}"
                   class="flex items-center gap-2.5 px-4 py-2.5 text-sm font-medium text-white hover:bg-white/10 transition">
                    <svg class="w-4 h-4 text-white/80" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>
                    </svg>
                    <span>Dashboard</span>
                </a>
            @endif

            @if ($showProfile)
                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-2.5 px-4 py-2.5 text-sm font-medium text-white hover:bg-white/10 transition">
                    <svg class="w-4 h-4 text-white/80" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span>Edit Profil</span>
                </a>
            @endif

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm font-semibold text-[#f87171] hover:bg-red-500/15 transition text-left">
                    <svg class="w-4 h-4 shrink-0 text-[#f87171]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1"/>
                    </svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>
@else
    <a href="{{ route('login') }}" class="text-white/90 hover:text-white p-1 shrink-0" title="Masuk" aria-label="Masuk">
        <svg class="{{ $iconClass }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"/><circle cx="12" cy="9" r="3.2"/><path d="M5.5 19.5c1.2-3 3.6-4.5 6.5-4.5s5.3 1.5 6.5 4.5"/>
        </svg>
    </a>
@endauth
