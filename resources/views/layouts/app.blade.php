<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ request()->is('admin*') ? 'SIMADU | Helpdesk Portal' : 'SIMADU | Pusat Layanan & Helpdesk Digital' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <style>
        body { font-family:'Plus Jakarta Sans',sans-serif; }
        body .font-mono { font-family:'JetBrains Mono',monospace; }
        .grid-bg { background-image:linear-gradient(rgb(255 255 255 / .05) 1px,transparent 1px),linear-gradient(90deg,rgb(255 255 255 / .05) 1px,transparent 1px); background-size:44px 44px; }
        @keyframes float { 50% { transform:translateY(-10px); } }
        .float { animation:float 6s ease-in-out infinite; }
        @media (prefers-reduced-motion:reduce) { .float { animation:none; } }
        [x-cloak] { display:none !important; }
        .field { width:100%; border:1px solid #e2e8f0; border-radius:1rem; padding:.7rem .9rem; background:#f8fafc; }
        .field:focus { outline:3px solid #7dd3fc; background:#fff; }
        .panel { background:#fff; border:1px solid #e2e8f0; border-radius:1rem; box-shadow:0 20px 25px -5px rgb(15 23 42 / .08); }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">
@php $rawName = auth()->user()->name ?? 'Administrator'; $displayName = (stripos($rawName, 'aptika') !== false || stripos($rawName, 'staf') !== false) ? 'Administrator' : $rawName; $isAdmin = request()->is('admin*'); $isLogin = request()->routeIs('login'); @endphp

@if ($isAdmin)
@php
    $crumb = match (true) { request()->routeIs('admin.categories.*') => 'Kategori', request()->routeIs('admin.tickets.*') => 'Tiket', default => 'Ringkasan' };
@endphp
<div x-data="{ open: false }" @keydown.escape.window="open = false" class="min-h-screen lg:pl-60 bg-[#F4F6FA]">
    <div x-show="open" x-cloak x-transition.opacity @click="open = false" class="fixed inset-0 z-40 bg-black/40 lg:hidden"></div>
    <aside :class="open ? 'translate-x-0' : '-translate-x-full'" class="-translate-x-full lg:!translate-x-0 fixed inset-y-0 left-0 z-50 w-60 bg-gradient-to-b from-[#0B192C] via-[#0F223D] to-[#091526] text-white border-r border-slate-800/80 flex flex-col p-4 transition-transform duration-200 ease-out">
        <div class="flex items-center gap-2.5 px-2 pb-4">
            <span class="w-9 h-9 grid place-items-center rounded-xl bg-blue-600/20 border border-blue-400/30 text-sky-400 shadow-[0_0_18px_rgba(37,99,235,0.35)]"><i data-lucide="life-buoy" class="w-5 h-5"></i></span>
            <span class="leading-tight"><b class="flex items-center gap-1.5 text-white">SIMADU <small class="px-1.5 py-0.5 rounded bg-blue-500/20 text-sky-300 text-[10px] font-bold">HELPDESK</small></b><small class="text-slate-400 text-xs">Portal Layanan Teknis</small></span>
        </div>
        <nav class="flex-1 text-sm overflow-y-auto">
            @foreach ([['UTAMA', [['admin.dashboard', 'Ringkasan Tiket', 'layout-dashboard', ['admin.dashboard', 'admin.tickets.*']], ['admin.categories.index', 'Master Kategori', 'folder', ['admin.categories.*']]]], ['LAPORAN & PORTAL', [['admin.export.csv', 'Export Laporan CSV', 'download', []], ['home', 'Lihat Halaman Publik', 'globe', []]]]] as [$group, $items])
                <p class="px-3 mt-4 mb-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-500">{{ $group }}</p>
                @foreach ($items as [$r, $label, $icon, $active])
                    <a href="{{ route($r) }}" class="flex gap-2.5 items-center px-3 py-2 mb-0.5 rounded-lg border transition-all duration-200 ease-out {{ $active && request()->routeIs(...$active) ? 'bg-gradient-to-r from-blue-600 to-sky-500 text-white font-semibold shadow-md shadow-blue-600/25 border-transparent' : 'border-transparent text-slate-300 hover:bg-white/10 hover:text-white' }}"><i data-lucide="{{ $icon }}" class="w-4 h-4"></i>{{ $label }}</a>
                @endforeach
            @endforeach
        </nav>
        <form action="{{ route('logout') }}" method="POST" class="pt-3 border-t border-white/10">
            @csrf
            <button class="w-full flex gap-2.5 items-center px-3 py-2 rounded-lg text-sm text-rose-300 hover:bg-rose-500/15 hover:text-rose-200 transition"><i data-lucide="log-out" class="w-4 h-4"></i>Keluar</button>
        </form>
    </aside>
    <header class="sticky top-0 z-30 h-14 px-4 lg:px-6 flex items-center justify-between bg-white border-b border-slate-200/80">
        <div class="flex items-center gap-3">
            <button type="button" @click="open = true" class="lg:hidden p-1.5" aria-label="Buka menu"><i data-lucide="menu"></i></button>
            <p class="text-sm text-slate-500">{{ $crumb }} <span class="mx-1">/</span> <b class="text-[#0B192C]">Overview</b></p>
        </div>
        <div class="flex items-center gap-3">
            <span class="hidden sm:inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-50 text-sky-700 text-xs font-semibold"><i class="w-2 h-2 rounded-full bg-sky-500"></i>Sistem Aktif • {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}</span>
            <span class="flex items-center gap-2">
                <span class="w-8 h-8 grid place-items-center rounded-full bg-[#0B192C] text-white text-sm font-bold">{{ mb_strtoupper(mb_substr($displayName, 0, 1)) }}</span>
                <span class="hidden md:block leading-tight"><b class="block text-sm">{{ $displayName }}</b><small class="text-xs text-slate-500">Pengelola Aktif</small></span>
            </span>
        </div>
    </header>
@else
@unless ($isLogin)
@php $overHero = !$isAdmin && request()->routeIs('home'); @endphp
<header x-data="{ scrolled: false, menu: false, over: {{ $overHero ? 'true' : 'false' }} }" x-init="scrolled = window.scrollY > 10" @scroll.window="scrolled = window.scrollY > 10" @keydown.escape.window="menu = false"
        :class="(scrolled || !over) ? 'bg-white/95 backdrop-blur-md shadow-md text-slate-800' : 'text-white'"
        class="{{ $overHero ? 'fixed inset-x-0' : 'sticky' }} top-0 z-40 transition-all duration-200 ease-out">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between gap-3">
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <span class="p-2 rounded-xl text-white bg-gradient-to-br from-blue-700 to-blue-600"><i data-lucide="life-buoy"></i></span>
            <span class="font-extrabold tracking-tight">SIMADU<small class="hidden sm:block font-medium opacity-70">Layanan &amp; Helpdesk Teknis</small></span>
        </a>
        <div x-show="menu" x-cloak x-transition.opacity @click="menu = false" class="fixed inset-0 z-40 bg-black/50 lg:hidden"></div>
        <nav @click="if ($event.target.closest('a')) menu = false"
             :class="[menu ? 'translate-x-0' : 'translate-x-full', (scrolled || !over) ? 'lg:bg-slate-100' : 'lg:bg-white/10']"
             class="fixed inset-y-0 right-0 z-50 w-72 flex flex-col gap-1 p-6 bg-white text-slate-800 shadow-2xl transition-transform duration-300 ease-out text-sm font-semibold lg:static lg:z-auto lg:w-auto lg:flex-row lg:p-1 lg:translate-x-0 lg:shadow-none lg:rounded-full lg:bg-transparent lg:text-inherit">
            @foreach ([['Beranda', route('home'), request()->routeIs('home')], ['Buat Laporan', route('home').'#lapor', false], ['Lacak Tiket', route('ticket.track'), request()->routeIs('ticket.track')]] as [$label, $url, $on])
                <a href="{{ $url }}" class="px-4 py-2.5 rounded-full transition-all duration-200 {{ $on ? 'bg-slate-100 lg:bg-white lg:shadow text-blue-700' : 'hover:bg-slate-100 lg:hover:bg-white/20' }}">{{ $label }}</a>
            @endforeach
            <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" class="lg:hidden px-4 py-2.5 rounded-full text-blue-700">{{ auth()->check() ? 'Dashboard' : 'Masuk Pengelola' }}</a>
        </nav>
        <div class="flex items-center gap-3 text-sm font-semibold">
            <a href="{{ route('home') }}#lapor" class="hidden sm:inline-block px-5 py-2 rounded-full text-white bg-gradient-to-r from-blue-700 to-blue-600 shadow-lg shadow-blue-600/25 transition hover:-translate-y-0.5">Buat Aduan</a>
            <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" class="hidden lg:inline opacity-80 hover:opacity-100">{{ auth()->check() ? 'Dashboard' : 'Masuk Pengelola' }}</a>
            <button type="button" @click="menu = true" class="lg:hidden p-2" aria-label="Buka menu"><i data-lucide="menu"></i></button>
        </div>
    </div>
</header>
@endunless
@endif

<main class="{{ $isAdmin ? 'p-3 md:px-6 md:py-4' : ($isLogin ? '' : 'min-h-[60vh]') }}">
    @php
        $toasts = collect();
        if (session('success')) $toasts->push(['text' => session('success'), 'bar' => 'bg-sky-500']);
        if (session('error')) $toasts->push(['text' => session('error'), 'bar' => 'bg-rose-500']);
        if ($errors->any() && !$isLogin) $toasts->push(['text' => $errors->first() . ($errors->count() > 1 ? ' (+' . ($errors->count() - 1) . ' kesalahan lain)' : ''), 'bar' => 'bg-rose-500']);
    @endphp
    @if ($toasts->isNotEmpty())
        <div class="fixed bottom-5 right-5 z-[90] flex flex-col gap-2 w-80 max-w-[90vw]" aria-live="polite">
            @foreach ($toasts as $toast)
                <div x-data="{ show: true, w: 100 }" x-init="$nextTick(() => w = 0); setTimeout(() => show = false, 4000)" x-show="show"
                     x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition duration-200" x-transition:leave-end="opacity-0 translate-x-4"
                     role="status" class="rounded-xl bg-white border border-slate-200/80 shadow-lg overflow-hidden">
                    <div class="flex items-start gap-3 p-3.5">
                        <i class="mt-1.5 w-2 h-2 shrink-0 rounded-full {{ $toast['bar'] }}"></i>
                        <p class="flex-1 text-sm font-semibold text-slate-800">{{ $toast['text'] }}</p>
                        <button type="button" @click="show = false" class="text-lg leading-none text-slate-400 hover:text-slate-700" aria-label="Tutup">&times;</button>
                    </div>
                    <div class="h-1 {{ $toast['bar'] }}" style="transition: width 4s linear" :style="`width: ${w}%`"></div>
                </div>
            @endforeach
        </div>
    @endif
    @yield('content')
</main>

@if ($isAdmin)
</div>
@else
@unless ($isLogin)
<footer class="bg-[#0B192C] text-slate-300 mt-16">
    <div class="max-w-6xl mx-auto px-4 py-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-4 text-sm">
        <div><h3 class="text-white font-extrabold mb-2">SIMADU</h3><p>Pusat Layanan &amp; Helpdesk Digital untuk menyampaikan dan memantau kendala teknis.</p></div>
        <div class="flex flex-col gap-2"><h3 class="text-white font-bold">Daftar Layanan</h3>
            @isset($categories) @foreach ($categories as $c)<a href="{{ route('home') }}#layanan">{{ $c->name }}</a>@endforeach
            @else <a href="{{ route('home') }}#layanan">Lihat semua layanan</a> @endisset</div>
        <div class="flex flex-col gap-2"><h3 class="text-white font-bold">Navigasi Cepat</h3><a href="{{ route('home') }}#lapor">Buat Aduan</a><a href="{{ route('ticket.track') }}">Lacak Tiket</a><a href="{{ route('home') }}#alur">Alur Kerja</a><a href="{{ route('login') }}">Akses Pengelola</a></div>
        <div><h3 class="text-white font-bold mb-2">Jam Layanan &amp; Bantuan</h3><p>Senin–Jumat, 08.00–16.00 WIB</p><p class="mt-2">Siapkan kode tiket saat menanyakan perkembangan.</p></div>
    </div>
    <p class="border-t border-white/10 py-4 text-center text-xs">© {{ date('Y') }} SIMADU</p>
</footer>
@endunless
@endif
<div x-data="{ open: false, title: '', message: '', form: null }" x-show="open" x-cloak x-transition.opacity
     @confirm-action.window="title = $event.detail.title; message = $event.detail.message; form = $event.detail.form; open = true" @keydown.escape.window="open = false"
     class="fixed inset-0 z-[100] grid place-items-center bg-[#0B192C]/60 p-4" role="dialog" aria-modal="true">
    <div x-show="open" @click.outside="open = false" x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="w-full max-w-sm rounded-2xl bg-white p-6 text-center shadow-2xl">
        <span class="mx-auto w-12 h-12 grid place-items-center rounded-full bg-rose-50 text-rose-600"><i data-lucide="triangle-alert" class="w-6 h-6"></i></span>
        <h2 class="mt-4 text-lg font-bold text-[#0B192C]" x-text="title"></h2>
        <p class="mt-1 text-sm text-slate-500" x-text="message"></p>
        <div class="mt-6 grid grid-cols-2 gap-3 text-sm font-semibold">
            <button type="button" @click="open = false" class="py-2.5 rounded-xl border border-slate-200 transition hover:bg-slate-50">Batal</button>
            <button type="button" @click="open = false; form.submit()" class="py-2.5 rounded-xl bg-rose-600 text-white transition hover:bg-rose-700">Ya, lanjutkan</button>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/lucide@0.468.0/dist/umd/lucide.min.js"></script>
<script>window.lucide && lucide.createIcons();</script>
<script>
    if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
        const io = new IntersectionObserver(entries => entries.filter(e => e.isIntersecting).forEach((e, i) => {
            setTimeout(() => e.target.classList.remove('opacity-0', 'translate-y-6'), i * 100);
            io.unobserve(e.target);
        }), { threshold: 0.05 });
        document.querySelectorAll('.reveal-up').forEach(el => {
            el.classList.add('opacity-0', 'translate-y-6', 'transition', 'duration-700', 'ease-out');
            io.observe(el);
        });
    }
</script>
</body>
</html>