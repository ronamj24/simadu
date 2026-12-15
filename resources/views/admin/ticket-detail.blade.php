@extends('layouts.app')

@section('content')
@php
    $tone = ['menunggu' => 'bg-amber-50 text-amber-700', 'diproses' => 'bg-blue-50 text-blue-700', 'selesai' => 'bg-sky-50 text-sky-700'];
    $macros = [
        ['label' => 'Teknisi ke Lokasi', 'status' => 'diproses', 'text' => 'Laporan telah diverifikasi. Tim teknis sedang menuju lokasi untuk melakukan pengecekan dan perbaikan.'],
        ['label' => 'Cek Konfigurasi', 'status' => 'diproses', 'text' => 'Tim teknis sedang melakukan pengecekan konfigurasi jaringan/server terkait kendala yang dilaporkan.'],
        ['label' => 'Reset Akun / Akses', 'status' => 'diproses', 'text' => 'Verifikasi identitas pemohon valid. Proses pemulihan dan pengaturan ulang kredensial akses sedang berjalan.'],
        ['label' => 'Kendala Teratasi', 'status' => 'selesai', 'text' => 'Penanganan dan pengujian layanan telah selesai dilakukan. Silakan dicoba kembali, terima kasih.'],
    ];
@endphp
<div class="max-w-6xl mx-auto">
    <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-blue-700">← Kembali ke ringkasan</a>
    <div class="relative overflow-hidden flex flex-wrap items-center justify-between gap-3 my-4 p-6 rounded-3xl text-white bg-gradient-to-r from-[#0B192C] via-[#132C4E] to-[#1E3A8A]">
        <div>
            <p class="text-sm text-sky-200">Detail laporan • Masuk {{ $ticket->created_at?->timezone('Asia/Jakarta')->diffForHumans() }}</p>
            <h1 class="text-2xl font-bold font-mono">{{ $ticket->ticket_code }}</h1>
        </div>
        <span class="px-4 py-1.5 rounded-full text-sm font-bold {{ $tone[$ticket->status] ?? '' }}">{{ ucfirst($ticket->status) }}</span>
    </div>

    <div class="grid lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-2 space-y-6">
            <article class="panel p-6" x-data="{ zoom: false }" @keydown.escape.window="zoom = false">
                <h2 class="text-xl font-bold">{{ $ticket->title }}</h2>
                <p class="mt-3 text-slate-600 leading-relaxed whitespace-pre-line">{{ $ticket->description }}</p>
                <dl class="grid sm:grid-cols-2 gap-4 mt-6 p-4 rounded-2xl bg-slate-50 text-sm">
                    @foreach (['Pelapor' => $ticket->reporter_name, 'Kontak' => $ticket->reporter_contact, 'Instansi' => $ticket->agency_name, 'Kategori' => $ticket->category->name ?? '-'] as $label => $value)
                        <div><dt class="text-slate-500">{{ $label }}</dt><dd class="font-semibold break-words">{{ $value }}</dd></div>
                    @endforeach
                </dl>
                @if ($ticket->attachment)
                    <button type="button" @click="zoom = true" class="mt-5"><img src="{{ asset('storage/' . $ticket->attachment) }}" alt="Bukti, klik untuk memperbesar" class="max-h-52 rounded-2xl"></button>
                    <div x-show="zoom" x-cloak x-transition.opacity @click="zoom = false" class="fixed inset-0 z-[60] bg-black/80 grid place-items-center p-4">
                        <img src="{{ asset('storage/' . $ticket->attachment) }}" alt="Bukti" class="max-h-[90vh] max-w-full">
                        <button type="button" class="absolute top-4 right-4 text-white font-bold">Tutup ✕</button>
                    </div>
                @endif
            </article>

            <section class="panel p-6">
                <h2 class="font-bold mb-4">Riwayat penanganan</h2>
                <ol class="border-l-2 border-blue-100 space-y-4">
                    @forelse ($ticket->logs->sortByDesc('created_at') as $log)
                        <li class="relative pl-5">
                            <span class="absolute -left-[7px] top-1.5 w-3 h-3 rounded-full bg-blue-600"></span>
                            <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $tone[$log->status] ?? '' }}">{{ ucfirst($log->status) }}</span>
                            <p class="mt-1">{{ $log->note }}</p>
                            <small class="text-slate-500">{{ \Carbon\Carbon::parse($log->created_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB • {{ $log->user->name ?? 'Sistem' }}</small>
                        </li>
                    @empty
                        <li class="pl-5">Belum ada riwayat.</li>
                    @endforelse
                </ol>
            </section>
        </div>

        <aside class="lg:sticky lg:top-6 space-y-4">
            <form action="{{ route('admin.tickets.update', $ticket->id) }}" method="POST"
                  x-data="{
                      submitting: false,
                      status: '{{ old('status', $ticket->status) }}',
                      note: @js(old('note', '')),
                      applyMacro(st, txt) {
                          this.status = st;
                          this.note = txt;
                      }
                  }"
                  @submit="submitting = true" class="panel p-5 space-y-4">
                @csrf @method('PUT')
                <h2 class="font-bold">Tindak lanjut</h2>
                <fieldset><legend class="text-sm font-semibold mb-2">Status</legend>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach (['menunggu', 'diproses', 'selesai'] as $option)
                            <label class="cursor-pointer"><input type="radio" name="status" value="{{ $option }}" x-model="status" class="peer sr-only">
                                <span class="block text-center text-xs font-bold py-2 rounded-xl border-2 border-slate-200 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-focus-visible:ring-4">{{ ucfirst($option) }}</span></label>
                        @endforeach
                    </div>
                </fieldset>
                <fieldset><legend class="text-sm font-semibold mb-2">Prioritas</legend>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach (['rendah', 'sedang', 'tinggi'] as $option)
                            <label class="cursor-pointer"><input type="radio" name="priority" value="{{ $option }}" class="peer sr-only" @checked(old('priority', $ticket->priority) === $option)>
                                <span class="block text-center text-xs font-bold py-2 rounded-xl border-2 border-slate-200 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-focus-visible:ring-4">{{ ucfirst($option) }}</span></label>
                        @endforeach
                    </div>
                </fieldset>

                <div>
                    <p class="text-xs font-semibold text-slate-500 mb-1.5">Template Balasan Cepat (1-Klik):</p>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach ($macros as $m)
                            <button type="button" @click="applyMacro('{{ $m['status'] }}', @js($m['text']))"
                                    class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-blue-50 hover:text-blue-700 text-[11px] font-semibold text-slate-700 border border-slate-200/80 transition">
                                + {{ $m['label'] }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <label class="block text-sm font-semibold">Catatan<textarea name="note" x-model="note" rows="4" class="field mt-1" required></textarea></label>
                <button :disabled="submitting" class="w-full py-3 rounded-xl bg-blue-700 hover:bg-blue-800 text-white font-bold inline-flex items-center justify-center gap-2 disabled:opacity-60"><svg x-show="submitting" x-cloak class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25"/><path fill="currentColor" class="opacity-75" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/></svg><span x-text="submitting ? 'Memproses...' : 'Simpan perubahan'">Simpan perubahan</span></button>
            </form>
            <form action="{{ route('admin.tickets.destroy', $ticket->id) }}" method="POST" x-data @submit.prevent="$dispatch('confirm-action', { form: $el, title: 'Arsipkan tiket?', message: 'Tiket akan dipindahkan ke arsip dan tidak tampil di daftar.' })">
                @csrf @method('DELETE')
                <button class="w-full py-2 rounded-xl text-rose-700 bg-rose-50 font-bold">Arsipkan tiket</button>
            </form>
        </aside>
    </div>
</div>
@endsection