<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIMADU-APTIKA | Layanan &amp; Helpdesk Teknis</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .field { width:100%; border:1px solid #cbd5e1; border-radius:.75rem; padding:.7rem .9rem; background:#fff; }
        .field:focus { outline:3px solid #67e8f9; border-color:#0891b2; }
        .panel { background:#fff; border:1px solid #e2e8f0; border-radius:1.25rem; box-shadow:0 12px 32px -20px #0f2547; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
<header class="sticky top-0 z-40 bg-white/80 backdrop-blur border-b border-slate-200">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <span class="p-2 rounded-xl bg-[#0f2547] text-cyan-300"><i data-lucide="life-buoy"></i></span>
            <span class="font-extrabold text-[#0f2547]">SIMADU-APTIKA<small class="block font-medium text-slate-500">Helpdesk Teknis</small></span>
        </a>
        <button type="button" id="menuBtn" class="md:hidden p-2" aria-label="Buka menu" aria-expanded="false"><i data-lucide="menu"></i></button>
        <nav id="menu" class="hidden md:flex absolute md:static top-full inset-x-0 bg-white md:bg-transparent border-b md:border-0 p-4 md:p-0 flex-col md:flex-row md:items-center gap-4 font-semibold text-sm">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('home') }}#lapor">Buat Laporan</a>
            <a href="{{ route('ticket.track') }}">Lacak Tiket</a>
            @auth
                <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-lg bg-[#0f2547] text-white">Dashboard Admin</a>
                <form action="{{ route('logout') }}" method="POST">@csrf<button class="text-rose-600">Keluar</button></form>
            @else
                <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg bg-[#0f2547] text-white">Login Staf</a>
            @endauth
        </nav>
    </div>
</header>

<main class="flex-1">
    @foreach (['success' => 'bg-emerald-100 text-emerald-900', 'error' => 'bg-rose-100 text-rose-900'] as $key => $style)
        @if (session($key))
            <div class="max-w-6xl mx-auto mt-4 px-4"><div class="p-4 rounded-xl font-semibold {{ $style }}">{{ session($key) }}</div></div>
        @endif
    @endforeach
    @if ($errors->any())
        <div class="max-w-6xl mx-auto mt-4 px-4"><ul class="p-4 rounded-xl bg-rose-100 text-rose-900">
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul></div>
    @endif
    @yield('content')
</main>

<footer class="bg-[#0f2547] text-slate-300 mt-16">
    <div class="max-w-6xl mx-auto px-4 py-10 grid gap-8 md:grid-cols-3 text-sm">
        <div><h3 class="text-white font-bold mb-2">SIMADU-APTIKA</h3><p>Purwarupa studi kasus PKL di Bidang Aplikasi Informatika, Dinkominfo Banyumas.</p></div>
        <div class="flex flex-col gap-2"><h3 class="text-white font-bold">Tautan cepat</h3>
            <a href="{{ route('home') }}#layanan">Jenis layanan</a><a href="{{ route('ticket.track') }}">Lacak tiket</a><a href="{{ route('login') }}">Login staf</a></div>
        <div><h3 class="text-white font-bold mb-2">Informasi sistem</h3><p>Laravel dan PostgreSQL. Digunakan untuk pembelajaran, bukan kanal pengaduan resmi.</p></div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/lucide@0.468.0/dist/umd/lucide.min.js"></script>
<script>
    window.lucide && lucide.createIcons();
    document.getElementById('menuBtn').addEventListener('click', function () {
        const hidden = document.getElementById('menu').classList.toggle('hidden');
        this.setAttribute('aria-expanded', !hidden);
    });
</script>
</body>
</html>