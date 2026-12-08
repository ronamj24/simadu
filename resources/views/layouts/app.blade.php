<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMADU-APTIKA | Layanan Helpdesk & Aduan Teknis</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
    <!-- Navbar -->
    <nav class="bg-blue-900 text-white shadow-md">
        <div class="max-w-6xl mx-auto px-4 py-4 flex flex-wrap justify-between items-center gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="bg-amber-400 text-blue-950 font-extrabold px-2.5 py-1 rounded text-sm">APTIKA</div>
                <div>
                    <span class="font-bold text-lg tracking-wide block leading-none">SIMADU-APTIKA</span>
                    <span class="text-xs text-blue-200">Purwarupa Sistem Layanan & Helpdesk Teknis</span>
                </div>
            </a>
            <div class="flex items-center gap-4 text-sm font-medium">
                <a href="{{ route('home') }}" class="hover:text-amber-300 transition">Buat Laporan</a>
                <a href="{{ route('ticket.track') }}" class="hover:text-amber-300 transition">Lacak Tiket</a>
                <a href="/login" class="bg-blue-800 hover:bg-blue-700 border border-blue-600 px-3.5 py-1.5 rounded-lg transition">Login Staf</a>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="flex-grow max-w-6xl w-full mx-auto px-4 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 text-xs py-4 text-center">
        Purwarupa Studi Kasus PKL — Bidang Aplikasi Informatika (Aptika) | Dibangun dengan Laravel, PostgreSQL & Tailwind CSS
    </footer>
</body>
</html>