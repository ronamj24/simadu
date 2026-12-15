@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10 space-y-6">
    <h1 class="text-3xl font-extrabold text-[#0B192C]">Lacak tiket</h1>
    <form action="{{ route('ticket.track') }}" method="GET" class="flex gap-2">
        <input name="code" value="{{ $code ?? '' }}" placeholder="Masukkan kode tiket..." class="field font-mono" aria-label="Kode tiket" required>
        <button class="px-5 rounded-xl bg-[#0B192C] text-white font-bold hover:bg-slate-800 transition">Lacak</button>
    </form>

    @if ($ticket)
        @php
            $steps = ['menunggu' => 'Tiket Diterima', 'diproses' => 'Sedang Ditangani', 'selesai' => 'Selesai'];
            $current = array_search($ticket->status, array_keys($steps));
            $urgency = ['rendah' => 'bg-sky-700', 'sedang' => 'bg-amber-600', 'tinggi' => 'bg-rose-700'];
            $trackUrl = route('ticket.track', ['code' => $ticket->ticket_code]);
            $waText = urlencode("Halo, ini bukti tiket pengaduan SIMADU saya:\n\nKode Tiket: *" . $ticket->ticket_code . "*\nJudul: " . $ticket->title . "\nLacak progres laporan di:\n" . $trackUrl);
        @endphp

        <style>
            @media print {
                body * { visibility: hidden !important; }
                #digitalReceipt, #digitalReceipt * { visibility: visible !important; }
                #digitalReceipt { position: fixed !important; inset: 0 !important; margin: auto !important; box-shadow: none !important; border: 1px solid #cbd5e1 !important; }
                .no-print { display: none !important; }
            }
        </style>

        <div x-data="{ showReceipt: {{ session('success') ? 'true' : 'false' }}, copied: false }">
            <article class="panel p-6 space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" id="copyBtn" data-code="{{ $ticket->ticket_code }}" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-blue-50 font-mono font-extrabold text-[#0B192C] transition" title="Salin kode tiket">
                            {{ $ticket->ticket_code }} <i data-lucide="copy" class="w-4 h-4 text-blue-600"></i>
                        </button>
                        <button type="button" @click="showReceipt = true" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#0B192C] hover:bg-slate-800 text-white text-xs font-bold transition">
                            <i data-lucide="qr-code" class="w-3.5 h-3.5 text-sky-300"></i> Kartu Bukti &amp; QR
                        </button>
                        <button type="button" id="copyLinkBtn" data-url="{{ $trackUrl }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-600 transition">
                            <i data-lucide="link" class="w-3.5 h-3.5"></i> Salin Link
                        </button>
                    </div>
                    <span class="px-3 py-1 rounded-full text-white text-xs font-bold {{ $urgency[$ticket->priority] ?? 'bg-slate-600' }}">Urgensi {{ ucfirst($ticket->priority) }}</span>
                </div>
                <ol class="grid grid-cols-3 gap-2 text-center text-sm font-bold">
                    @foreach ($steps as $label)
                        <li class="border-t-8 rounded pt-2 {{ $loop->index <= $current ? 'border-blue-600 text-blue-700' : 'border-slate-200 text-slate-400' }}">{{ $label }}</li>
                    @endforeach
                </ol>
                <div>
                    <h2 class="text-xl font-bold">{{ $ticket->title }}</h2>
                    <p class="text-sm text-slate-500">{{ $ticket->category->name ?? '-' }} • {{ $ticket->agency_name }} • {{ $ticket->reporter_name }}</p>
                    <p class="mt-3 whitespace-pre-line text-slate-700">{{ $ticket->description }}</p>
                </div>
                @if ($ticket->attachment)
                    <button type="button" onclick="document.getElementById('lightbox').showModal()">
                        <img src="{{ asset('storage/' . $ticket->attachment) }}" alt="Lampiran, klik untuk memperbesar" class="max-h-48 rounded-xl border border-slate-200">
                    </button>
                    <dialog id="lightbox" class="rounded-xl p-3 backdrop:bg-black/70">
                        <form method="dialog" class="text-right"><button class="font-bold">Tutup</button></form>
                        <img src="{{ asset('storage/' . $ticket->attachment) }}" alt="Lampiran" class="max-h-[80vh] max-w-full">
                    </dialog>
                @endif
            </article>

            <!-- Modal Kartu Bukti Digital + QR Code -->
            <div x-show="showReceipt" x-cloak x-transition.opacity @keydown.escape.window="showReceipt = false" class="fixed inset-0 z-[80] grid place-items-center bg-black/65 backdrop-blur-sm p-4">
                <div id="digitalReceipt" class="w-full max-w-md rounded-3xl bg-white overflow-hidden shadow-2xl border border-slate-200">
                    <div class="bg-[#0B192C] text-white px-6 py-4 flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-blue-600 grid place-items-center font-extrabold text-sm">S</span>
                            <div class="text-left">
                                <p class="text-xs font-bold tracking-wider text-sky-300">KARTU BUKTI PENGADUAN</p>
                                <p class="text-[11px] text-slate-300">SIMADU • Layanan Aduan Terpadu</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-amber-500/20 text-amber-300 text-[11px] font-bold">TERCATAT</span>
                    </div>

                    <div class="p-6 text-center">
                        <p class="text-xs text-slate-500">Simpan kode, kirim ke WhatsApp, atau pindai QR Code berikut untuk memantau status tiket:</p>
                        <div class="my-4 p-4 rounded-2xl bg-slate-50 border border-dashed border-slate-300 flex flex-col items-center gap-2.5">
                            <p class="font-mono text-xl font-extrabold tracking-tight text-[#0B192C]" id="receiptCode">{{ $ticket->ticket_code }}</p>
                            <div class="p-2 bg-white rounded-xl border border-slate-200 shadow-sm">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=130x130&data={{ urlencode($trackUrl) }}" alt="QR Code Lacak Tiket" class="w-28 h-28">
                            </div>
                            <p class="text-xs font-semibold text-slate-700 line-clamp-1">{{ $ticket->title }}</p>
                            <span class="text-[11px] text-slate-400">Terbit: {{ $ticket->created_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</span>
                        </div>

                        <div class="no-print space-y-2 text-xs font-bold">
                            <div class="grid grid-cols-2 gap-2">
                                <button type="button" class="py-2.5 px-3 rounded-xl border border-slate-200 hover:bg-slate-50 transition" @click="navigator.clipboard.writeText(document.getElementById('receiptCode').textContent).then(() => copied = true)" x-text="copied ? '✓ Kode Tersalin' : 'Salin Kode'">Salin Kode</button>
                                <button type="button" onclick="window.print()" class="py-2.5 px-3 rounded-xl border border-slate-200 hover:bg-slate-50 transition">Cetak Struk / PDF</button>
                            </div>
                            <a href="https://wa.me/?text={{ $waText }}" target="_blank" rel="noopener" class="flex items-center justify-center gap-2 w-full py-2.5 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white transition">
                                <i data-lucide="share-2" class="w-3.5 h-3.5"></i> Simpan Kode ke WhatsApp
                            </a>
                            <button type="button" @click="showReceipt = false" class="w-full py-2.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-sm transition">Lihat Progres Tiket</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section class="panel p-6">
            <h2 class="font-bold text-lg mb-4">Riwayat penanganan</h2>
            <ol class="border-l-2 border-blue-200 ml-2 space-y-5">
                @forelse ($ticket->logs->sortByDesc('created_at') as $log)
                    <li class="relative pl-6">
                        <span class="absolute -left-[7px] top-1.5 w-3 h-3 rounded-full bg-blue-600"></span>
                        <strong>{{ ucfirst($log->status) }}</strong>
                        <p class="text-slate-700">{{ $log->note }}</p>
                        <small class="text-slate-500">{{ \Carbon\Carbon::parse($log->created_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB • {{ $log->user->name ?? 'Sistem' }}</small>
                    </li>
                @empty
                    <li class="pl-6">Belum ada riwayat.</li>
                @endforelse
            </ol>
        </section>
        <div id="toast" role="status" class="hidden fixed bottom-5 right-5 bg-[#0B192C] text-white text-sm font-semibold px-4 py-3 rounded-xl shadow-xl"></div>
        <script>
            const showToast = msg => {
                const toast = document.getElementById('toast');
                toast.textContent = msg;
                toast.classList.remove('hidden');
                setTimeout(() => toast.classList.add('hidden'), 2500);
            };
            document.getElementById('copyBtn').addEventListener('click', async function () {
                try { await navigator.clipboard.writeText(this.dataset.code); showToast('Kode tiket disalin'); }
                catch (e) { showToast('Gagal menyalin kode'); }
            });
            document.getElementById('copyLinkBtn').addEventListener('click', async function () {
                try { await navigator.clipboard.writeText(this.dataset.url); showToast('Tautan pelacakan disalin'); }
                catch (e) { showToast('Gagal menyalin tautan'); }
            });
        </script>
    @elseif (!empty($code))
        <p class="panel p-6">Tiket <strong>{{ $code }}</strong> tidak ditemukan. Periksa kembali kodenya.</p>
    @endif
</div>
@endsection