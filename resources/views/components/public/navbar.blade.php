@php
    $navigation = [
        ['label' => 'Beranda', 'route' => 'public.home', 'active' => request()->routeIs('public.home')],
        ['label' => 'Profil & Struktur', 'route' => 'public.struktur', 'active' => request()->routeIs('public.struktur')],
        ['label' => 'Proker & Berita', 'route' => 'public.proker.index', 'active' => request()->routeIs('public.proker.*')],
        ['label' => 'Pendaftaran', 'route' => 'public.registration.create', 'active' => request()->routeIs('public.registration.*')],
    ];

    $role = auth()->user()?->getAttribute('role');
    $dashboardRoute = match ($role) {
        'admin' => 'admin.dashboard',
        'applicant', 'member' => 'applicant.dashboard',
        default => null,
    };
    $dashboardUrl = $dashboardRoute !== null && \Illuminate\Support\Facades\Route::has($dashboardRoute)
        ? route($dashboardRoute)
        : route('public.home');
@endphp

<header
    x-data="{ open: false, scrolled: window.scrollY > 24 }"
    x-on:scroll.window="scrolled = window.scrollY > 24"
    class="fixed inset-x-0 top-0 z-50 border-b border-white/10 transition-colors duration-300"
    :class="scrolled || open ? 'bg-slate-950' : 'bg-slate-950/85'"
>
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8" aria-label="Navigasi utama">
        <a href="{{ route('public.home') }}" class="group inline-flex items-center gap-3 text-white" aria-label="SPD, beranda">
            <img src="{{ asset('storage/images/logo_spd.webp') }}" alt="" class="size-11 shrink-0 bg-white object-contain">
            <span>
                <span class="block text-lg font-extrabold leading-tight tracking-wide">SPD</span>
                <span class="meta-label hidden text-[10px] font-medium text-slate-300 sm:block">Satya Dharma Siswa</span>
            </span>
        </a>

        <div class="hidden items-center gap-8 lg:flex">
            @foreach ($navigation as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @class([
                        'meta-label text-[11px] font-semibold transition hover:text-amber-200',
                        'text-amber-300' => $item['active'],
                        'text-white/90' => ! $item['active'],
                    ])
                >{{ $item['label'] }}</a>
            @endforeach
            @auth
                <a href="{{ $dashboardUrl }}" class="meta-label rounded-sm border border-white/30 px-5 py-2.5 text-[11px] font-semibold text-white transition hover:border-amber-300 hover:text-amber-200">Dashboard</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="meta-label rounded-sm border border-white/30 px-5 py-2.5 text-[11px] font-semibold text-white transition hover:border-amber-300 hover:text-amber-200">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="meta-label rounded-sm border border-white/30 px-5 py-2.5 text-[11px] font-semibold text-white transition hover:border-amber-300 hover:text-amber-200">Login</a>
            @endauth
        </div>

        <button
            type="button"
            class="grid size-11 place-items-center rounded-sm border border-white/25 text-white lg:hidden"
            x-on:click="open = !open"
            x-bind:aria-expanded="open.toString()"
            aria-controls="mobile-navigation"
            aria-label="Buka menu navigasi"
        >
            <svg x-show="!open" aria-hidden="true" class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16" />
            </svg>
            <svg x-show="open" x-cloak aria-hidden="true" class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-width="1.8" d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </nav>

    <div id="mobile-navigation" x-show="open" x-cloak x-transition class="border-t border-white/10 bg-slate-950 px-5 pb-6 pt-3 lg:hidden">
        <div class="mx-auto flex max-w-7xl flex-col">
            @foreach ($navigation as $item)
                <a href="{{ route($item['route']) }}" x-on:click="open = false" class="meta-label border-b border-white/10 py-4 text-xs font-semibold {{ $item['active'] ? 'text-amber-200' : 'text-white' }}">{{ $item['label'] }}</a>
            @endforeach
            @auth
                <a href="{{ $dashboardUrl }}" class="meta-label mt-5 rounded-sm bg-amber-300 px-5 py-3 text-center text-xs font-semibold text-slate-950">Dashboard</a>
                <form action="{{ route('logout') }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="meta-label w-full rounded-sm border border-white/30 px-5 py-3 text-center text-xs font-semibold text-white">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="meta-label mt-5 rounded-sm bg-amber-300 px-5 py-3 text-center text-xs font-semibold text-slate-950">Login</a>
            @endauth
        </div>
    </div>
</header>
