@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10 space-y-6">
    <h1 class="text-3xl font-extrabold text-[#0B192C]">Lacak tiket</h1>
    <form action="{{ route('ticket.track') }}" method="GET" class="flex gap-2">
        <input name="code" value="{{ $code ?? '' }}" placeholder="APT-YYYYMMDD-001" class="field" aria-label="Kode tiket" required>
        <button class="px-5 rounded-xl bg-[#0B192C] text-white font-bold">Lacak</button>
    </form>

    @if ($ticket)
        @php
            $steps = ['menunggu' => 'Tiket Diterima', 'diproses' => 'Sedang Ditangani', 'selesai' => 'Selesai'];
            $current = array_search($ticket->status, array_keys($steps));
            $urgency = ['rendah' => 'bg-blue-700', 'sedang' => 'bg-amber-700', 'tinggi' => 'bg-rose-700'];
        @endphp
        <article class="panel p-6 space-y-5">
            <div class="flex flex-wrap justify-between gap-3">
                <button type="button" id="copyBtn" data-code="{{ $ticket->ticket_code }}" class="flex gap-2 font-extrabold text-cyan-800">{{ $ticket->ticket_code }} <i data-lucide="copy"></i></button>
                <span class="px-3 py-1 rounded-full text-white text-sm font-bold {{ $urgency[$ticket->priority] ?? 'bg-slate-600' }}">Prioritas {{ $ticket->priority }}</span>
            </div>
            <ol class="grid grid-cols-3 gap-2 text-center text-sm font-bold">
                @foreach ($steps as $label)
                    <li class="border-t-8 rounded pt-2 {{ $loop->index <= $current ? 'border-blue-500 text-blue-700' : 'border-slate-200 text-slate-400' }}">{{ $label }}</li>
                @endforeach
            </ol>
            <div>
                <h2 class="text-xl font-bold">{{ $ticket->title }}</h2>
                <p class="text-sm text-slate-500">{{ $ticket->category->name ?? '-' }} | {{ $ticket->agency_name }} | {{ $ticket->reporter_name }}</p>
                <p class="mt-3 whitespace-pre-line">{{ $ticket->description }}</p>
            </div>
            @if ($ticket->attachment)
                <button type="button" onclick="document.getElementById('lightbox').showModal()">
                    <img src="{{ asset('storage/' . $ticket->attachment) }}" alt="Lampiran, klik untuk memperbesar" class="max-h-48 rounded-xl">
                </button>
                <dialog id="lightbox" class="rounded-xl p-3 backdrop:bg-black/70">
                    <form method="dialog" class="text-right"><button class="font-bold">Tutup</button></form>
                    <img src="{{ asset('storage/' . $ticket->attachment) }}" alt="Lampiran" class="max-h-[80vh] max-w-full">
                </dialog>
            @endif
        </article>

        <section class="panel p-6">
            <h2 class="font-bold text-lg mb-4">Riwayat penanganan</h2>
            <ol class="border-l-2 border-cyan-200 ml-2 space-y-5">
                @forelse ($ticket->logs->sortByDesc('created_at') as $log)
                    <li class="relative pl-6">
                        <span class="absolute -left-[7px] top-1.5 w-3 h-3 rounded-full bg-cyan-600"></span>
                        <strong>{{ ucfirst($log->status) }}</strong>
                        <p>{{ $log->note }}</p>
                        <small class="text-slate-500">{{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i') }} oleh {{ $log->user->name ?? 'Sistem' }}</small>
                    </li>
                @empty
                    <li class="pl-6">Belum ada riwayat.</li>
                @endforelse
            </ol>
        </section>
        <div id="toast" role="status" class="hidden fixed bottom-5 right-5 bg-slate-900 text-white px-4 py-3 rounded-xl"></div>
        <script>
            document.getElementById('copyBtn').addEventListener('click', async function () {
                const toast = document.getElementById('toast');
                try { await navigator.clipboard.writeText(this.dataset.code); toast.textContent = 'Kode tiket disalin'; }
                catch (e) { toast.textContent = 'Gagal menyalin, salin kode secara manual'; }
                toast.classList.remove('hidden');
                setTimeout(() => toast.classList.add('hidden'), 2500);
            });
        </script>
    @elseif (!empty($code))
        <p class="panel p-6">Tiket <strong>{{ $code }}</strong> tidak ditemukan. Periksa kembali kodenya.</p>
    @endif
</div>
@endsection