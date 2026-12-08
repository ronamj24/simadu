@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-blue-800 hover:underline">&larr; Kembali ke Dashboard</a>
    </div>

    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-300 text-emerald-900 p-4 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Informasi Tiket & Timeline -->
        <div class="lg:col-span-2 bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-5">
            <div class="border-b border-slate-200 pb-4 flex justify-between items-center">
                <div>
                    <span class="text-xs text-slate-400">Kode Tiket</span>
                    <h1 class="text-2xl font-extrabold text-blue-900">{{ $ticket->ticket_code }}</h1>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase bg-blue-100 text-blue-800">
                    {{ $ticket->status }}
                </span>
            </div>

            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="text-xs text-slate-400 block">Nama Pelapor</span>
                    <strong>{{ $ticket->reporter_name }}</strong>
                </div>
                <div>
                    <span class="text-xs text-slate-400 block">Kontak Pelapor</span>
                    <strong>{{ $ticket->reporter_contact }}</strong>
                </div>
                <div>
                    <span class="text-xs text-slate-400 block">Asal OPD / Instansi</span>
                    <strong>{{ $ticket->agency_name }}</strong>
                </div>
                <div>
                    <span class="text-xs text-slate-400 block">Kategori Layanan</span>
                    <strong>{{ $ticket->category->name ?? '-' }}</strong>
                </div>
            </div>

            <div>
                <span class="text-xs text-slate-400 block">Judul & Deskripsi Kendala</span>
                <h2 class="font-bold text-slate-900 mt-0.5">{{ $ticket->title }}</h2>
                <p class="text-sm text-slate-600 mt-1 whitespace-pre-line">{{ $ticket->description }}</p>
            </div>

            @if ($ticket->attachment)
                <div>
                    <span class="text-xs text-slate-400 block mb-1">Lampiran Bukti</span>
                    <a href="{{ asset('storage/' . $ticket->attachment) }}" target="_blank">
                        <img src="{{ asset('storage/' . $ticket->attachment) }}" class="max-h-56 rounded-lg border border-slate-200">
                    </a>
                </div>
            @endif

            <!-- Riwayat Timeline -->
            <div class="border-t border-slate-200 pt-4">
                <h3 class="font-bold text-slate-900 mb-3 text-sm">Riwayat Tindak Lanjut</h3>
                <div class="space-y-3 border-l-2 border-blue-200 ml-2 pl-4">
                    @foreach ($ticket->logs as $log)
                        <div class="relative">
                            <div class="w-2.5 h-2.5 bg-blue-600 rounded-full absolute -left-[21px] top-1.5"></div>
                            <div class="text-xs text-slate-400">
                                {{ $log->created_at->format('d M Y, H:i') }} • <strong>{{ $log->user ? $log->user->name : 'Sistem' }}</strong> ({{ strtoupper($log->status) }})
                            </div>
                            <p class="text-xs text-slate-700 bg-slate-50 p-2.5 rounded border border-slate-100 mt-1">{{ $log->note }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Form Update Status Staf Teknis -->
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm h-fit">
            <h2 class="font-bold text-slate-900 mb-4">Form Tindak Lanjut Staf</h2>
            <form action="{{ route('admin.tickets.update', $ticket->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold mb-1">Ubah Status Tiket</label>
                    <select name="status" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                        <option value="menunggu" {{ $ticket->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="diproses" {{ $ticket->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="selesai" {{ $ticket->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Tingkat Urgensi</label>
                    <select name="priority" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                        <option value="rendah" {{ $ticket->priority == 'rendah' ? 'selected' : '' }}>Rendah</option>
                        <option value="sedang" {{ $ticket->priority == 'sedang' ? 'selected' : '' }}>Sedang</option>
                        <option value="tinggi" {{ $ticket->priority == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Catatan Progres / Solusi *</label>
                    <textarea name="note" rows="4" required placeholder="Contoh: Tim jaringan sudah melakukan pengecekan router di lokasi dan koneksi kembali normal."
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"></textarea>
                </div>
                <button type="submit" class="w-full bg-blue-900 hover:bg-blue-800 text-white font-semibold py-2.5 rounded-lg text-sm transition">
                    Simpan Pembaruan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection