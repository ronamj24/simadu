@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header Admin & Navigasi Cepat -->
    <div class="flex flex-wrap justify-between items-center gap-4 bg-white p-5 rounded-xl shadow-sm border border-slate-200">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Dashboard Pengelolaan Tiket Layanan</h1>
            <p class="text-xs text-slate-500">Selamat datang, <strong>{{ Auth::user()->name }}</strong></p>
        </div>
        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
            <a href="{{ route('admin.categories.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-800 px-3.5 py-2 rounded-lg border border-slate-300 transition">
                Kelola Kategori
            </a>
            <a href="{{ route('admin.export.csv') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-3.5 py-2 rounded-lg transition">
                Export Rekap CSV
            </a>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3.5 py-2 rounded-lg transition">
                    Logout
                </button>
            </form>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-300 text-emerald-900 p-4 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- 4 Kartu Ringkasan Statistik -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <span class="text-xs text-slate-500 font-semibold">Total Tiket Masuk</span>
            <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-amber-50 p-5 rounded-xl border border-amber-200 shadow-sm">
            <span class="text-xs text-amber-800 font-semibold">Menunggu Verifikasi</span>
            <p class="text-3xl font-extrabold text-amber-700 mt-1">{{ $stats['menunggu'] }}</p>
        </div>
        <div class="bg-blue-50 p-5 rounded-xl border border-blue-200 shadow-sm">
            <span class="text-xs text-blue-800 font-semibold">Sedang Diproses</span>
            <p class="text-3xl font-extrabold text-blue-700 mt-1">{{ $stats['diproses'] }}</p>
        </div>
        <div class="bg-emerald-50 p-5 rounded-xl border border-emerald-200 shadow-sm">
            <span class="text-xs text-emerald-800 font-semibold">Selesai Ditangani</span>
            <p class="text-3xl font-extrabold text-emerald-700 mt-1">{{ $stats['selesai'] }}</p>
        </div>
    </div>

    <!-- Filter & Pencarian -->
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <form action="{{ route('admin.dashboard') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, judul, atau OPD..."
                class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
            <select name="status" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                <option value="">-- Semua Status --</option>
                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
            <select name="category_id" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                <option value="">-- Semua Kategori --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <button type="submit" class="flex-grow bg-blue-900 hover:bg-blue-800 text-white font-semibold rounded-lg px-4 py-2 text-sm">Filter</button>
                <a href="{{ route('admin.dashboard') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg px-3 py-2 text-sm flex items-center">Reset</a>
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Tiket -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-slate-100 text-slate-700 border-b border-slate-200 text-xs uppercase">
                    <th class="p-3.5">Kode Tiket</th>
                    <th class="p-3.5">Pelapor & OPD</th>
                    <th class="p-3.5">Kategori & Judul</th>
                    <th class="p-3.5">Urgensi</th>
                    <th class="p-3.5">Status</th>
                    <th class="p-3.5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($tickets as $ticket)
                    <tr class="hover:bg-slate-50">
                        <td class="p-3.5 font-bold text-blue-900 whitespace-nowrap">{{ $ticket->ticket_code }}</td>
                        <td class="p-3.5">
                            <div class="font-semibold">{{ $ticket->reporter_name }}</div>
                            <div class="text-xs text-slate-500">{{ $ticket->agency_name }}</div>
                        </td>
                        <td class="p-3.5">
                            <span class="text-xs text-blue-700 font-semibold block">{{ $ticket->category->name ?? '-' }}</span>
                            <span class="font-medium text-slate-800">{{ $ticket->title }}</span>
                        </td>
                        <td class="p-3.5 uppercase text-xs font-bold">{{ $ticket->priority }}</td>
                        <td class="p-3.5">
                            @php
                                $badge = match($ticket->status) {
                                    'menunggu' => 'bg-amber-100 text-amber-800',
                                    'diproses' => 'bg-blue-100 text-blue-800',
                                    'selesai'  => 'bg-emerald-100 text-emerald-800',
                                };
                            @endphp
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase {{ $badge }}">{{ $ticket->status }}</span>
                        </td>
                        <td class="p-3.5 text-center whitespace-nowrap space-x-1">
                            <a href="{{ route('admin.tickets.show', $ticket->id) }}" class="inline-block bg-blue-900 hover:bg-blue-800 text-white text-xs font-semibold px-3 py-1.5 rounded-lg">
                                Tindak Lanjut
                            </a>
                            <form action="{{ route('admin.tickets.destroy', $ticket->id) }}" method="POST" class="inline" onsubmit="return confirm('Arsipkan tiket ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold px-2.5 py-1.5 rounded-lg">
                                    Arsipkan
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-slate-400">Belum ada tiket yang sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection