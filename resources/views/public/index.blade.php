@extends('layouts.app')

@section('content')
@php
    $icon = function ($name) {
        $n = strtolower($name);
        return match (true) {
            str_contains($n, 'mail') || str_contains($n, 'tte') => 'mail-check',
            str_contains($n, 'hosting') || str_contains($n, 'domain') || str_contains($n, 'server') => 'server',
            str_contains($n, 'jaringan') || str_contains($n, 'internet') => 'wifi',
            str_contains($n, 'aplikasi') || str_contains($n, 'web') => 'app-window',
            default => 'headphones',
        };
    };
@endphp

<section class="relative bg-[#0B192C] text-white overflow-hidden">
    <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1400&q=80" alt="" onerror="this.remove()" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-gradient-to-br from-[#0B192C]/90 to-[#0B192C]/80"></div>
    <div class="relative max-w-6xl mx-auto px-4 pt-36 pb-40 grid lg:grid-cols-2 gap-12 items-center">
        <div>
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-xs font-bold tracking-wider"><span class="relative flex h-2 w-2"><span class="absolute inline-flex h-full w-full rounded-full bg-sky-400 opacity-75 animate-ping"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-sky-400"></span></span>LAYANAN AKTIF</span>
            <h1 class="mt-5 text-4xl md:text-6xl font-extrabold leading-tight">Satu pintu untuk setiap <span class="text-sky-300">kendala teknis</span> Anda</h1>
            <p class="mt-5 max-w-lg text-slate-200 leading-relaxed">Ajukan bantuan jaringan, aplikasi, hosting, atau email dinas. Setiap laporan mendapat kode tiket dan catatan penanganan yang bisa dipantau.</p>
            <div class="mt-7 flex flex-wrap gap-3 font-bold"><a href="#lapor" class="px-7 py-3 rounded-xl bg-gradient-to-r from-blue-700 to-blue-600 shadow-xl shadow-blue-900/40 transition hover:-translate-y-0.5">Buat Tiket Sekarang</a><a href="{{ route('ticket.track') }}" class="px-7 py-3 rounded-xl border border-white/40 transition hover:bg-white/10">Lacak Status Tiket</a></div>
            <ul class="mt-8 flex flex-wrap gap-x-6 gap-y-2 text-sm text-slate-200">
                @foreach (['ticket' => 'Kode tiket otomatis', 'history' => 'Riwayat transparan', 'paperclip' => 'Lampiran foto bukti'] as $i => $t)<li class="flex gap-2 items-center"><i data-lucide="{{ $i }}" class="w-4 h-4 text-amber-400"></i>{{ $t }}</li>@endforeach
            </ul>
        </div>
        <div class="relative" x-data="{ tab: 0 }">
            <div class="bg-gradient-to-br from-white/[0.14] to-white/[0.05] backdrop-blur-xl border border-white/20 rounded-3xl p-6 sm:p-7 shadow-[0_25px_60px_-15px_rgba(0,0,0,0.5)]">
                <div class="relative grid grid-cols-3 bg-white/10 backdrop-blur-md p-1.5 rounded-2xl border border-white/15" role="tablist">
                    <span class="absolute top-1.5 bottom-1.5 left-1.5 w-[calc((100%-0.75rem)/3)] rounded-xl bg-white shadow-lg transition-all duration-300 ease-out" :style="`transform: translateX(${tab * 100}%)`"></span>
                    @foreach (['Layanan', 'Alur Tiket', 'Transparansi'] as $i => $label)
                        <button type="button" role="tab" :aria-selected="tab === {{ $i }}" @click="tab = {{ $i }}" :class="tab === {{ $i }} ? 'text-[#0B192C]' : 'text-slate-200 hover:text-white'" class="relative z-10 py-2.5 whitespace-nowrap text-xs sm:text-sm font-semibold transition-colors duration-300">{{ $label }}</button>
                    @endforeach
                </div>

                <div class="mt-5 min-h-[230px] space-y-2.5">
                    <div x-show="tab === 0" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-2.5">
                        <p class="text-sm font-bold">{{ count($categories) }} jenis layanan siap membantu</p>
                        @foreach ($categories->take(4) as $c)
                            <div class="flex items-center gap-3 bg-white/[0.06] hover:bg-white/[0.12] border border-white/10 rounded-xl px-4 py-2.5 transition-all duration-200">
                                <span class="w-8 h-8 shrink-0 grid place-items-center rounded-full {{ $loop->odd ? 'bg-blue-500/30 text-sky-300' : 'bg-amber-500/25 text-amber-300' }}"><i data-lucide="{{ $icon($c->name) }}" class="w-4 h-4"></i></span>
                                <span class="text-sm font-semibold truncate">{{ $c->name }}</span>
                            </div>
                        @endforeach
                        @if ($categories->count() > 4)<p class="text-xs text-slate-300">dan {{ $categories->count() - 4 }} layanan lainnya</p>@endif
                    </div>

                    <div x-show="tab === 1" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-2.5">
                        @foreach ([['ticket', 'blue', 'Kode tiket otomatis', 'APT-YYYYMMDD-XXX'], ['calendar-days', 'amber', 'Tanggal dan nomor urut', 'Dibuat saat laporan terkirim'], ['bookmark', 'blue', 'Simpan kode tiket', 'Dipakai untuk melacak laporan']] as [$i, $tone, $title, $text])
                            <div class="flex items-center gap-3 bg-white/[0.06] hover:bg-white/[0.12] border border-white/10 rounded-xl px-4 py-3 transition-all duration-200">
                                <span class="w-9 h-9 shrink-0 grid place-items-center rounded-full {{ $tone === 'blue' ? 'bg-blue-500/30 text-sky-300' : 'bg-amber-500/25 text-amber-300' }}"><i data-lucide="{{ $i }}" class="w-4 h-4"></i></span>
                                <span class="min-w-0"><b class="block text-sm">{{ $title }}</b><span class="block text-xs text-slate-300 {{ $loop->first ? 'font-mono text-sky-300' : '' }}">{{ $text }}</span></span>
                            </div>
                        @endforeach
                    </div>

                    <div x-show="tab === 2" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-2.5">
                        @foreach ([['user-x', 'blue', 'Pantau tanpa akun', 'Cukup masukkan kode tiket'], ['paperclip', 'amber', 'Lampiran bukti', 'Foto kendala tersimpan pada tiket'], ['history', 'blue', 'Log riwayat penanganan', 'Setiap tindak lanjut tercatat']] as [$i, $tone, $title, $text])
                            <div class="flex items-center gap-3 bg-white/[0.06] hover:bg-white/[0.12] border border-white/10 rounded-xl px-4 py-3 transition-all duration-200">
                                <span class="w-9 h-9 shrink-0 grid place-items-center rounded-full {{ $tone === 'blue' ? 'bg-blue-500/30 text-sky-300' : 'bg-amber-500/25 text-amber-300' }}"><i data-lucide="{{ $i }}" class="w-4 h-4"></i></span>
                                <span class="min-w-0"><b class="block text-sm">{{ $title }}</b><span class="block text-xs text-slate-300">{{ $text }}</span></span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-white/10 flex items-center gap-2 text-xs text-slate-200">
                    <span class="relative flex h-2.5 w-2.5"><span class="absolute inline-flex h-full w-full rounded-full bg-sky-400 opacity-75 animate-ping"></span><span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-sky-400"></span></span>
                    Sistem Siap Menerima Laporan • Kode Otomatis Aktif
                </div>
            </div>
        </div>
    </div>
    <svg class="absolute bottom-0 inset-x-0 w-full h-16 fill-slate-50" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true"><path d="M0 80V40C240 0 480 70 720 40s480-45 720-5v45z"/></svg>
</section>

<div class="relative z-10 -mt-14 max-w-3xl mx-auto px-4">
    <form action="{{ route('ticket.track') }}" method="GET" class="bg-white rounded-2xl shadow-2xl shadow-slate-900/20 p-5">
        <label for="code" class="font-bold text-[#0B192C]">Lacak status tiket</label>
        <div class="flex gap-2 mt-2"><input id="code" name="code" required placeholder="APT-YYYYMMDD-001" class="field font-mono min-w-0"><button class="px-6 rounded-xl bg-[#0B192C] text-white font-bold">Lacak</button></div>
    </form>
</div>

<section id="layanan" class="reveal-up max-w-6xl mx-auto px-4 py-20 scroll-mt-24" x-data="{ q: '' }">
    <div class="flex flex-wrap justify-between items-end gap-4 mb-8">
        <div><p class="text-xs font-bold tracking-widest text-amber-600">KATALOG LAYANAN</p><h2 class="text-3xl font-extrabold text-[#0B192C]">Apa yang bisa kami bantu?</h2></div>
        <input x-model="q" type="search" placeholder="Cari layanan" aria-label="Cari layanan" class="field !w-64">
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @forelse ($categories as $category)
            @php $accent = ['from-blue-700 to-blue-500', 'from-blue-800 to-sky-500', 'from-blue-700 to-sky-500', 'from-[#13294B] to-blue-600'][$loop->index % 4]; @endphp
            <article data-search="{{ mb_strtolower($category->name . ' ' . $category->description) }}" x-show="$el.dataset.search.includes(q.toLowerCase())" class="group flex flex-col overflow-hidden rounded-2xl bg-white border border-slate-200 shadow-xl shadow-slate-900/10 transition hover:-translate-y-1.5 hover:border-blue-500 hover:shadow-blue-900/20">
                <div class="h-2 bg-gradient-to-r {{ $accent }}"></div>
                <div class="flex flex-col flex-1 p-5">
                    <div class="flex justify-between items-start"><span class="p-3 rounded-xl text-white bg-gradient-to-br {{ $accent }}"><i data-lucide="{{ $icon($category->name) }}"></i></span><span class="text-xs font-bold px-2 py-1 rounded-full bg-[#EFF6FF] text-blue-700">Layanan {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span></div>
                    <h3 class="mt-4 font-bold">{{ $category->name }}</h3>
                    <p class="flex-1 mt-2 text-sm text-slate-600">{{ $category->description }}</p>
                    <button type="button" data-category="{{ $category->id }}" data-name="{{ $category->name }}" class="mt-4 text-left text-sm font-bold text-blue-600 group-hover:text-blue-700">Pilih &amp; Ajukan Layanan →</button>
                </div>
            </article>
        @empty
            <p>Belum ada layanan tersedia.</p>
        @endforelse
    </div>
</section>

<section id="alur" class="bg-gradient-to-b from-slate-50 to-white py-20 scroll-mt-24" x-data="{ step: 0, steps: [['Pengisian Laporan', 'file-pen-line', 'Belum ada tiket', 'Pelapor mengisi identitas, jenis layanan, urgensi, dan uraian kendala, lalu melampirkan foto bila ada.'], ['Penerbitan Kode Tiket', 'ticket', 'Menunggu', 'Sistem menerbitkan kode tiket otomatis. Laporan masuk antrean dan menunggu diverifikasi.'], ['Verifikasi & Penanganan', 'wrench', 'Diproses', 'Pengelola memeriksa laporan, menindaklanjuti, dan menambahkan catatan ke riwayat. Lama penanganan mengikuti jenis kendala.'], ['Penyelesaian & Arsip', 'archive', 'Selesai', 'Status menjadi selesai. Seluruh riwayat tetap terdokumentasi dan bisa dilihat lewat kode tiket.']] }">
    <div class="max-w-6xl mx-auto px-4">
        <p class="text-xs font-bold tracking-widest text-amber-600">ALUR PENANGANAN</p>
        <h2 class="text-3xl font-extrabold text-[#0B192C]">Bagaimana laporan Anda ditangani</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-8">
            <template x-for="(s, i) in steps" :key="i">
                <button type="button" @click="step = i" :class="step === i ? 'bg-[#0B192C] text-white border-[#0B192C] shadow-xl' : 'bg-white border-slate-200/80 hover:border-blue-500'" class="text-left rounded-2xl border p-5 transition shadow-[0_12px_36px_-10px_rgba(11,25,44,0.08)]">
                    <span class="font-mono text-3xl font-bold" :class="step === i ? 'text-amber-400' : 'text-blue-600'" x-text="'0' + (i + 1)"></span>
                    <i :data-lucide="s[1]" class="block my-3"></i><b x-text="s[0]"></b>
                </button>
            </template>
        </div>
        <div class="mt-6 grid md:grid-cols-2 gap-6 items-center rounded-3xl bg-white border border-slate-200/80 p-6 shadow-[0_12px_36px_-10px_rgba(11,25,44,0.08)]">
            <div x-transition :key="step"><b class="text-lg" x-text="steps[step][0]"></b><p class="mt-2 text-slate-600" x-text="steps[step][3]"></p></div>
            <div class="rounded-2xl bg-slate-50 p-4">
                <p class="text-xs font-bold text-slate-500 mb-2">TAMPILAN STATUS PADA TAHAP INI</p>
                <ol class="grid grid-cols-3 gap-2 text-center text-xs font-bold">
                    @foreach (['Menunggu', 'Diproses', 'Selesai'] as $k => $label)
                        <li :class="step >= {{ $k + 1 }} ? 'border-blue-600 text-blue-700' : 'border-slate-200 text-slate-400'" class="border-t-4 pt-2 transition">{{ $label }}</li>
                    @endforeach
                </ol>
                <p class="mt-3 text-sm">Status: <b x-text="steps[step][2]"></b></p>
            </div>
        </div>
    </div>
</section>

<section id="lapor" class="reveal-up max-w-6xl mx-auto px-4 py-16 grid lg:grid-cols-5 gap-10 items-start scroll-mt-32">
    <div class="lg:col-span-2">
        <h2 class="text-2xl font-extrabold text-[#0B192C]">Pusat Pelaporan</h2>
        <p class="mt-3 text-slate-600">Siapkan hal berikut:</p>
        <ul class="mt-3 space-y-2 list-disc pl-5"><li>Nama instansi atau unit</li><li>Kontak yang bisa dihubungi</li><li>Kronologi singkat dan lokasi kendala</li><li>Tangkapan layar atau foto kendala</li></ul>
        <p class="mt-6 p-4 rounded-xl bg-amber-50 border border-amber-200 text-sm">Jangan cantumkan kata sandi atau data pribadi yang tidak diperlukan.</p>
    </div>
    <form id="reportForm" action="{{ route('ticket.store') }}" method="POST" enctype="multipart/form-data" x-data="{ submitting: false }" @submit="submitting = true" @pageshow.window="submitting = false" class="lg:col-span-3 bg-white border border-slate-200 shadow-lg rounded-2xl p-6 space-y-4">
        @csrf
        @foreach (['reporter_name' => 'Nama pelapor', 'reporter_contact' => 'Kontak (WhatsApp/email)', 'agency_name' => 'Instansi / unit', 'title' => 'Judul kendala'] as $name => $label)
            <label class="block text-sm font-semibold">{{ $label }}<input name="{{ $name }}" value="{{ old($name) }}" class="field mt-1" required>@error($name)<span class="text-rose-700">{{ $message }}</span>@enderror</label>
        @endforeach
        <label class="block text-sm font-semibold">Jenis layanan
            <select name="category_id" id="category_id" class="field mt-1" required><option value="">Pilih layanan</option>
                @foreach ($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>@endforeach
            </select></label>
        <fieldset><legend class="text-sm font-semibold mb-1">Tingkat urgensi</legend>
            <div class="grid grid-cols-3 gap-2">
                @foreach (['rendah' => 'peer-checked:border-sky-600 peer-checked:bg-sky-50', 'sedang' => 'peer-checked:border-amber-500 peer-checked:bg-amber-50', 'tinggi' => 'peer-checked:border-rose-600 peer-checked:bg-rose-50'] as $value => $tone)
                    <label class="cursor-pointer"><input type="radio" name="priority" value="{{ $value }}" class="peer sr-only" required @checked(old('priority', 'sedang') === $value)><span class="block text-center py-3 rounded-xl border-2 border-slate-200 text-sm font-bold peer-checked:shadow-lg peer-focus-visible:ring-4 {{ $tone }}">{{ ucfirst($value) }}</span></label>
                @endforeach
            </div></fieldset>
        <label class="block text-sm font-semibold">Deskripsi<textarea name="description" rows="4" class="field mt-1" required>{{ old('description') }}</textarea></label>
        <div class="relative rounded-2xl border-2 border-dashed border-blue-400 bg-[#EFF6FF] p-6 text-center text-sm focus-within:ring-4">
            <i data-lucide="upload-cloud" class="mx-auto text-blue-700"></i><b>Klik atau seret foto bukti ke sini</b><p class="text-slate-500">Opsional, maksimal 2 MB</p>
            <input type="file" name="attachment" id="attachment" accept="image/*" aria-label="Lampiran gambar" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
        </div>
        <div id="previewBox" class="hidden"><img id="preview" alt="Pratinjau" class="max-h-48 rounded-lg"><button type="button" id="removeFile" class="text-sm font-bold text-rose-700">Hapus foto</button></div>
        <button :disabled="submitting" class="w-full py-3 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold inline-flex items-center justify-center gap-2 disabled:opacity-60"><svg x-show="submitting" x-cloak class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25"/><path fill="currentColor" class="opacity-75" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/></svg><span x-text="submitting ? 'Memproses...' : 'Kirim Laporan'">Kirim Laporan</span></button>
    </form>
</section>

<section id="faq" class="reveal-up max-w-3xl mx-auto px-4 scroll-mt-32" x-data="{ active: null }">
    <h2 class="text-2xl font-extrabold text-[#0B192C] mb-6 text-center">Pertanyaan Umum</h2>
    @foreach (['Bagaimana cara melapor?' => 'Isi formulir di Pusat Pelaporan, lalu kirim.', 'Bagaimana cara melacak tiket?' => 'Masukkan kode tiket pada kotak Lacak.', 'Bagaimana jika lupa kode tiket?' => 'Hubungi pengelola layanan pada jam operasional dengan menyebut nama pelapor, instansi, dan judul laporan.', 'Berapa lama penanganannya?' => 'Bergantung pada jenis dan tingkat kendala. Perkembangannya bisa dilihat pada tiket.'] as $q => $a)
        <div class="panel mb-3">
            <button type="button" class="w-full p-4 flex justify-between text-left font-semibold" @click="active = active === {{ $loop->index }} ? null : {{ $loop->index }}" :aria-expanded="active === {{ $loop->index }}">{{ $q }}<span x-text="active === {{ $loop->index }} ? '−' : '+'">+</span></button>
            <p x-show="active === {{ $loop->index }}" x-transition style="display:none" class="px-4 pb-4 text-slate-600">{{ $a }}</p>
        </div>
    @endforeach
</section>
@if (session('ticket_code'))
<div x-data="{ show: true, copied: false }" x-show="show" x-transition.opacity class="fixed inset-0 z-[80] grid place-items-center bg-black/60 p-4">
    <div class="w-full max-w-md rounded-3xl bg-white p-8 text-center shadow-2xl">
        <i data-lucide="circle-check" class="mx-auto w-12 h-12 text-blue-600"></i>
        <h2 class="mt-3 text-xl font-bold">Laporan berhasil dikirim</h2>
        <p class="text-sm text-slate-500">Simpan kode tiket ini untuk melacak laporan.</p>
        <p class="my-4 rounded-xl bg-slate-100 py-3 font-mono text-xl font-bold tracking-tight" id="newCode">{{ session('ticket_code') }}</p>
        <div class="flex gap-2 text-sm font-bold">
            <button type="button" class="flex-1 py-3 rounded-xl border border-slate-200" @click="navigator.clipboard.writeText(document.getElementById('newCode').textContent).then(() => copied = true)" x-text="copied ? 'Tersalin' : 'Salin kode'">Salin kode</button>
            <a href="{{ route('ticket.track', ['code' => session('ticket_code')]) }}" class="flex-1 py-3 rounded-xl bg-blue-700 text-white">Lacak tiket</a>
        </div>
        <button type="button" class="mt-4 text-sm text-slate-500" @click="show = false">Tutup</button>
    </div>
</div>
@endif
<div id="pickToast" role="status" class="hidden fixed bottom-5 right-5 z-[70] max-w-xs p-4 rounded-xl bg-white border border-slate-200 border-l-4 border-l-blue-600 shadow-md"></div>

<script>
    const $id = id => document.getElementById(id);
    document.querySelectorAll('[data-category]').forEach(button => button.addEventListener('click', () => {
        $id('category_id').value = button.dataset.category;
        $id('lapor').scrollIntoView({ behavior: 'smooth' });
        $id('pickToast').textContent = `Kategori ${button.dataset.name} dipilih, silakan lengkapi laporan.`;
        $id('pickToast').classList.remove('hidden');
        clearTimeout(window.pickTimer);
        window.pickTimer = setTimeout(() => $id('pickToast').classList.add('hidden'), 3500);
    }));
    function showPreview() {
        const file = $id('attachment').files[0];
        $id('previewBox').classList.toggle('hidden', !file);
        if (file) $id('preview').src = URL.createObjectURL(file);
    }
    $id('attachment').addEventListener('change', showPreview);
    $id('removeFile').addEventListener('click', () => { $id('attachment').value = ''; showPreview(); });
</script>
@endsection