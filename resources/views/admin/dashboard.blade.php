@extends('layouts.app')

@section('content')
@php
    $rawName = auth()->user()->name ?? 'Administrator';
    $displayName = (stripos($rawName, 'aptika') !== false || stripos($rawName, 'staf') !== false) ? 'Administrator' : $rawName;
    $pct = fn ($n) => $stats['total'] ? round($n / $stats['total'] * 100) : 0;
    $counts = $categories->map(fn ($c) => $c->tickets_count ?? \App\Models\Ticket::where('category_id', $c->id)->count())->values();
    $chartPayload = [
        'labels' => $categories->pluck('name')->values(),
        'counts' => $counts,
        'status' => [$stats['menunggu'], $stats['diproses'], $stats['selesai']],
        'total' => $stats['total'],
    ];
    $card = 'bg-white border border-slate-200/80 rounded-xl shadow-[0_2px_8px_-2px_rgba(15,23,42,0.05),0_1px_3px_rgba(15,23,42,0.03)]';
@endphp
<div class="max-w-6xl mx-auto">
    <header class="flex flex-wrap items-end justify-between gap-2 mb-2.5">
        <div>
            <h1 class="text-lg font-extrabold tracking-tight text-slate-900">Ringkasan Layanan &amp; Tiket</h1>
            <p class="text-xs text-slate-500">Halo, {{ $displayName }}. Kondisi layanan saat ini.</p>
        </div>
        <div class="flex gap-2 text-xs font-semibold">
            <a href="{{ route('admin.export.csv') }}" class="py-1.5 px-3 rounded-lg bg-white border border-slate-200 transition-all duration-200 hover:-translate-y-0.5">Export CSV</a>
            <a href="{{ route('admin.categories.index') }}" class="py-1.5 px-3 rounded-lg text-white bg-blue-600 transition-all duration-200 hover:-translate-y-0.5 hover:bg-blue-700">+ Kategori</a>
        </div>
    </header>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-2.5">
        @foreach ([['total', 'Total Tiket Masuk', 'inbox', 'bg-[#0B192C] text-white', 'Semua tiket tercatat', 'from-[#0B192C] to-[#13294B]'], ['menunggu', 'Menunggu', 'clock', 'bg-amber-50 text-amber-600', 'Perlu respons', 'from-amber-500 to-amber-300'], ['diproses', 'Diproses', 'loader', 'bg-blue-50 text-blue-600', 'Sedang ditangani', 'from-blue-700 to-blue-500'], ['selesai', 'Selesai', 'circle-check', 'bg-sky-50 text-sky-600', $pct($stats['selesai']) . '% selesai', 'from-sky-500 to-sky-300']] as [$key, $label, $icon, $tone, $note, $bar])
            <div class="{{ $card }} relative overflow-hidden p-3 flex items-center justify-between gap-2 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-blue-200">
                <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r {{ $bar }}"></span>
                <div class="min-w-0">
                    <p class="text-xs text-slate-500 truncate">{{ $label }}</p>
                    <p class="text-2xl font-extrabold font-mono tabular-nums text-slate-900 leading-tight">{{ $stats[$key] }}</p>
                    <p class="text-[11px] text-slate-400 truncate">{{ $note }}</p>
                </div>
                <span class="w-9 h-9 shrink-0 grid place-items-center rounded-xl {{ $tone }}"><i data-lucide="{{ $icon }}" class="w-4 h-4"></i></span>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 mb-2.5">
        <section class="{{ $card }} lg:col-span-7 px-4 pt-2.5 pb-1">
            <h2 class="text-sm font-bold">Sebaran Aduan per Layanan</h2>
            <div id="catChart"></div>
        </section>
        <section class="{{ $card }} lg:col-span-5 px-4 pt-2.5 pb-2">
            <h2 class="text-sm font-bold mb-1">Proporsi Status Tiket</h2>
            <div class="flex items-center gap-4">
                <div id="statusChart" class="w-[125px] h-[125px] shrink-0"></div>
                <ul class="flex-1 space-y-1.5 text-xs">
                    @foreach ([['Menunggu', 'menunggu', 'bg-amber-500'], ['Diproses', 'diproses', 'bg-blue-600'], ['Selesai', 'selesai', 'bg-sky-500']] as [$label, $key, $dot])
                        <li x-data="{ pct: {{ $pct($stats[$key]) }} }" class="rounded-lg bg-slate-50 px-3 pt-1.5 pb-1.5">
                            <span class="flex items-center justify-between"><span class="flex items-center gap-2"><i class="w-2 h-2 rounded-full {{ $dot }}"></i>{{ $label }}</span><span class="font-mono tabular-nums"><b>{{ $stats[$key] }}</b> tiket • {{ $pct($stats[$key]) }}%</span></span>
                            <span class="block h-[3px] mt-1 rounded-full bg-slate-200 overflow-hidden"><span class="block h-full rounded-full {{ $dot }} transition-all duration-700" :style="`width: ${pct}%`"></span></span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    </div>

    <section class="{{ $card }} overflow-hidden mb-6">
        <div class="py-2.5 px-4 flex flex-wrap items-center justify-between gap-2 border-b border-slate-100">
            <div class="flex items-center gap-2">
                <h2 class="text-sm font-bold">Daftar Tiket Masuk</h2>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600 font-mono tabular-nums">
                    {{ $tickets->count() }} dari {{ $stats['total'] }} tiket
                </span>
            </div>
            <form action="{{ route('admin.dashboard') }}" method="GET" class="flex flex-wrap items-center gap-1.5 text-xs">
                <input name="search" value="{{ request('search') }}" placeholder="Cari kode / instansi..." aria-label="Cari" class="field !py-1.5 !px-2.5 !w-44 !rounded-lg">
                <select name="priority" onchange="this.form.submit()" class="field !py-1.5 !px-2 !w-36 !rounded-lg cursor-pointer" aria-label="Urgensi">
                    <option value="">Semua urgensi</option>
                    @foreach (['tinggi', 'sedang', 'rendah'] as $p)
                        <option value="{{ $p }}" @selected(request('priority') === $p)>Urgensi: {{ ucfirst($p) }}</option>
                    @endforeach
                </select>
                <select name="status" onchange="this.form.submit()" class="field !py-1.5 !px-2 !w-36 !rounded-lg cursor-pointer" aria-label="Status">
                    <option value="">Semua status</option>
                    @foreach (['menunggu', 'diproses', 'selesai'] as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>Status: {{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <select name="category_id" onchange="this.form.submit()" class="field !py-1.5 !px-2 !w-40 !rounded-lg cursor-pointer" aria-label="Kategori">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="py-1.5 px-3 rounded-lg bg-[#0B192C] text-white font-semibold hover:bg-slate-800 transition">Cari</button>
                @if (request()->hasAny(['search', 'priority', 'status', 'category_id']))
                    <a href="{{ route('admin.dashboard') }}" class="py-1.5 px-2.5 rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold transition">Reset</a>
                @endif
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] text-xs sm:text-sm text-left">
                <thead class="bg-slate-50 text-slate-500 text-xs border-b border-slate-100"><tr>@foreach (['Kode', 'Pelapor', 'Kendala', 'Urgensi', 'Status', 'Aksi'] as $head)<th class="py-2.5 px-4 font-semibold">{{ $head }}</th>@endforeach</tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($tickets as $ticket)
                        <tr class="transition-colors duration-200 hover:bg-slate-50/80 {{ $ticket->status === 'selesai' ? 'opacity-70 bg-slate-50/30' : '' }}">
                            <td class="py-2.5 px-4"><button type="button" data-code="{{ $ticket->ticket_code }}" onclick="copyCode(this)" class="font-mono text-xs bg-slate-100 hover:bg-blue-100 px-2 py-1 rounded-md whitespace-nowrap transition" title="Salin kode">{{ $ticket->ticket_code }}</button></td>
                            <td class="py-2.5 px-4"><div class="flex items-center gap-2.5">
                                <span class="w-7 h-7 shrink-0 grid place-items-center rounded-full text-xs font-bold {{ ['bg-blue-100 text-blue-700', 'bg-sky-100 text-sky-700', 'bg-amber-100 text-amber-700'][$ticket->id % 3] }}">{{ mb_strtoupper(mb_substr($ticket->reporter_name, 0, 1)) }}</span>
                                <span><b class="block leading-tight">{{ $ticket->reporter_name }}</b><small class="text-slate-500">{{ $ticket->agency_name }}</small></span></div></td>
                            <td class="py-2.5 px-4">
    {{ $ticket->title }}
    <small class="flex flex-wrap items-center gap-1.5 text-slate-500 mt-0.5">
        <span>{{ $ticket->category->name ?? '-' }}</span>
        <span>•</span>
        <span class="font-mono text-[11px] {{ $ticket->status !== 'selesai' && $ticket->created_at?->diffInHours(now()) >= 2 ? 'text-amber-600 font-semibold' : 'text-slate-400' }}">
            {{ $ticket->created_at?->timezone('Asia/Jakarta')->diffForHumans() }}
        </span>
    </small>
</td>
                            <td class="py-2.5 px-4"><span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-xs font-semibold {{ ['rendah' => 'bg-sky-50 text-sky-700', 'sedang' => 'bg-amber-50 text-amber-700', 'tinggi' => 'bg-rose-50 text-rose-700'][$ticket->priority] ?? '' }}"><i class="w-1.5 h-1.5 rounded-full bg-current"></i>{{ ucfirst($ticket->priority) }}</span></td>
                            <td class="py-2.5 px-4"><span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-xs font-semibold {{ ['menunggu' => 'bg-amber-50 text-amber-700', 'diproses' => 'bg-blue-50 text-blue-700', 'selesai' => 'bg-sky-50 text-sky-700'][$ticket->status] ?? 'bg-slate-100' }}"><i class="w-1.5 h-1.5 rounded-full bg-current"></i>{{ ucfirst($ticket->status) }}</span></td>
                            <td class="py-2.5 px-4"><div class="flex items-center gap-1.5">
                                <a href="{{ route('admin.tickets.show', $ticket->id) }}" class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 font-semibold whitespace-nowrap transition hover:bg-blue-100">Kelola →</a>
                                <form action="{{ route('admin.tickets.destroy', $ticket->id) }}" method="POST" x-data @submit.prevent="$dispatch('confirm-action', { form: $el, title: 'Arsipkan tiket?', message: 'Tiket akan dipindahkan ke arsip dan tidak tampil di daftar.' })">
                                    @csrf
                                    @method('DELETE')
                                    <button class="p-1.5 rounded-full text-rose-600 hover:bg-rose-50" aria-label="Arsipkan tiket" title="Arsipkan"><i data-lucide="archive" class="w-4 h-4"></i></button>
                                </form></div></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 px-4"><div class="flex flex-col items-center gap-2 text-center">
                            <span class="w-12 h-12 grid place-items-center rounded-2xl bg-slate-100 text-slate-400"><i data-lucide="search-x" class="w-6 h-6"></i></span>
                            @if (request()->hasAny(['search', 'priority', 'status', 'category_id']))
                                <b>Tidak ada tiket yang sesuai kriteria</b><p class="text-xs text-slate-500">Ubah kata kunci atau filter yang dipakai.</p>
                                <a href="{{ route('admin.dashboard') }}" class="mt-1 px-4 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-semibold transition hover:bg-blue-700">Reset Filter</a>
                            @else
                                <b>Belum ada tiket masuk</b><p class="text-xs text-slate-500">Tiket baru dari halaman publik akan muncul di sini.</p>
                            @endif
                        </div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    @if (method_exists($tickets, 'links'))<div class="mt-3">{{ $tickets->withQueryString()->links() }}</div>@endif
</div>

<div id="copyToast" role="status" class="hidden fixed bottom-5 right-5 z-[70] px-4 py-3 rounded-xl bg-[#0B192C] text-white shadow-xl"></div>
<script type="application/json" id="dashboardChartData">@json($chartPayload)</script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.54.1/dist/apexcharts.min.js"></script>
<script>
    function copyCode(button) {
        const toast = document.getElementById('copyToast');
        const done = ok => { toast.textContent = ok ? 'Kode tiket disalin' : 'Gagal menyalin kode'; toast.classList.remove('hidden'); setTimeout(() => toast.classList.add('hidden'), 2000); };
        navigator.clipboard ? navigator.clipboard.writeText(button.dataset.code).then(() => done(true), () => done(false)) : done(false);
    }
    const data = JSON.parse(document.getElementById('dashboardChartData').textContent);
    if (window.ApexCharts) {
        new ApexCharts(document.getElementById('catChart'), {
            chart: { type: 'bar', height: 135, toolbar: { show: false }, fontFamily: 'Plus Jakarta Sans, sans-serif', parentHeightOffset: 0 },
            series: [{ name: 'Tiket', data: data.counts }],
            plotOptions: { bar: { horizontal: true, borderRadius: 6, barHeight: '52%', colors: { backgroundBarColors: ['#F1F5F9'], backgroundBarRadius: 6 } } },
            xaxis: { categories: data.labels, labels: { show: false }, axisBorder: { show: false }, axisTicks: { show: false } },
            yaxis: { labels: { maxWidth: 220, style: { fontSize: '11px' } } },
            fill: { type: 'gradient', gradient: { type: 'horizontal', shade: 'light', gradientToColors: ['#38BDF8'], opacityFrom: 1, opacityTo: 1, stops: [0, 100] } },
            colors: ['#1E40AF'],
            grid: { show: false, padding: { top: -10, bottom: -10 } },
            dataLabels: { enabled: true, textAnchor: 'start', offsetX: 6, style: { colors: ['#0B192C'], fontSize: '11px' } },
            tooltip: { y: { formatter: v => v + ' tiket' } }
        }).render();
        new ApexCharts(document.getElementById('statusChart'), {
            chart: { type: 'radialBar', width: 125, height: 125, fontFamily: 'Plus Jakarta Sans, sans-serif', parentHeightOffset: 0, sparkline: { enabled: true } },
            series: [data.status[2], data.status[1], data.status[0]].map(v => data.total ? Math.round(v / data.total * 100) : 0),
            labels: ['Selesai', 'Diproses', 'Menunggu'],
            colors: ['#0EA5E9', '#2563EB', '#F59E0B'],
            stroke: { lineCap: 'round' },
            plotOptions: { radialBar: { hollow: { size: '36%' }, track: { background: '#F1F5F9', strokeWidth: '92%', margin: 3 },
                dataLabels: { name: { fontSize: '10px', color: '#64748B', offsetY: 16 }, value: { fontSize: '21px', fontWeight: 800, color: '#0B192C', offsetY: -14, formatter: v => v + '%' },
                    total: { show: true, label: 'Total Tiket', fontSize: '10px', color: '#64748B', formatter: () => data.total } } } }
        }).render();
    }
</script>
@endsection