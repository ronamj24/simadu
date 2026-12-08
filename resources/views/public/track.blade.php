@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-300 text-emerald-900 p-4 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Kotak Pencarian Tiket -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
        <h1 class="text-xl font-bold text-slate-900 mb-3">Pelacakan Status Tiket Layanan</h1>
        <form action="{{ route('ticket.track') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="code" value="{{ $code }}" required placeholder="Masukkan Kode Tiket (Contoh: APT-20261208-001)"
                class="flex-grow border border-slate-300 rounded-lg px-4 py-2 text-sm uppercase focus:ring-2 focus:ring-blue-600 focus:outline-none">
            <button type="submit" class="bg-blue-900 hover:bg-blue-800 text-white font-semibold px-6 py-2 rounded-lg text-sm transition">
                Cari Tiket
            </button>
        </form>
    </div>

    @if ($code !== '' && !$ticket)
        <div class="bg-red-50 border border-red-200 text-red-800 p-6 rounded-xl text-center text-sm">
            Kode tiket <strong>{{ strtoupper($code) }}</strong> tidak ditemukan. Periksa kembali penulisan kode tiket Anda.
        </div>
    @endif

    @if ($ticket)
        <!-- Detail Tiket -->
        <div class="bg-white p-6 md:p-8 rounded-xl shadow-sm border border-slate-200 space-y-6">
            <div class="flex flex-wrap justify-between items-start gap-4 border-b border-slate-200 pb-4">
                <div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Kode Tiket</span>
                    <div class="flex items-center gap-3 mt-0.5">
                        <h2 class="text-2xl font-extrabold text-blue-900" id="ticketCode">{{ $ticket->ticket_code }}</h2>
                        <button onclick="navigator.clipboard.writeText('{{ $ticket->ticket_code }}'); alert('Kode tiket berhasil disalin!');"
                            class="text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 px-2.5 py-1 rounded border border-slate-300">
                            Salin Kode
                        </button>
                    </div>
                </div>
                <div>
                    @php
                        $badge = match($ticket->status) {
                            'menunggu' => 'bg-amber-100 text-amber-800 border-amber-300',
                            'diproses' => 'bg-blue-100 text-blue-800 border-blue-300',
                            'selesai'  => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                        };
                    @endphp
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-bold uppercase border {{ $badge }}">
                        Status: {{ $ticket->status }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="text-slate-400 block text-xs">Pelapor & Instansi</span>
                    <span class="font-semibold">{{ $ticket->reporter_name }}</span> ({{ $ticket->agency_name }})
                </div>
                <div>
                    <span class="text-slate-400 block text-xs">Kategori & Urgensi</span>
                    <span class="font-semibold">{{ $ticket->category->name }}</span> — <span class="uppercase text-xs font-bold">{{ $ticket->priority }}</span>
                </div>
                <div class="sm:col-span-2">
                    <span class="text-slate-400 block text-xs">Judul Kendala</span>
                    <span class="font-bold text-base text-slate-900">{{ $ticket->title }}</span>
                    <p class="text-slate-600 mt-1 whitespace-pre-line">{{ $ticket->description }}</p>
                </div>
                @if ($ticket->attachment)
                    <div class="sm:col-span-2">
                        <span class="text-slate-400 block text-xs mb-1">Lampiran Bukti</span>
                        <a href="{{ asset('storage/' . $ticket->attachment) }}" target="_blank" class="inline-block">
                            <img src="{{ asset('storage/' . $ticket->attachment) }}" alt="Bukti Lampiran" class="max-h-48 rounded-lg border border-slate-200">
                        </a>
                    </div>
                @endif
            </div>

            <!-- Timeline Riwayat Penanganan (ticket_logs) -->
            <div class="border-t border-slate-200 pt-5">
                <h3 class="font-bold text-slate-900 mb-4">Riwayat Tindak Lanjut (Timeline)</h3>
                <div class="space-y-4 border-l-2 border-blue-200 ml-2 pl-5">
                    @foreach ($ticket->logs as $log)
                        <div class="relative">
                            <div class="w-3 h-3 bg-blue-600 rounded-full absolute -left-[27px] top-1.5 ring-4 ring-white"></div>
                            <div class="text-xs text-slate-400">
                                {{ $log->created_at->format('d M Y, H:i') }} WIB • Oleh: <strong class="text-slate-600">{{ $log->user ? $log->user->name : 'Sistem' }}</strong>
                            </div>
                            <div class="text-xs font-bold uppercase text-blue-800 mt-0.5">Status: {{ $log->status }}</div>
                            <p class="text-sm text-slate-700 mt-1 bg-slate-50 p-3 rounded-lg border border-slate-100">{{ $log->note }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
@endsection