@extends('layouts.app')

@section('content')
<section class="bg-gradient-to-br from-[#0f2547] to-[#164e75] text-white">
    <div class="max-w-6xl mx-auto px-4 py-16 md:py-24 grid md:grid-cols-5 gap-10 items-center">
        <div class="md:col-span-3">
            <h1 class="text-4xl md:text-5xl font-extrabold leading-tight">Kendala teknis? Laporkan, lalu pantau sampai selesai.</h1>
            <p class="mt-4 text-slate-200 max-w-xl">Purwarupa sistem layanan untuk aduan dan permintaan bantuan teknis dari OPD maupun masyarakat.</p>
            <div class="mt-8 flex flex-wrap gap-3 font-bold">
                <a href="#lapor" class="px-5 py-3 rounded-xl bg-cyan-300 text-[#0f2547]">Buat Laporan</a>
                <a href="{{ route('ticket.track') }}" class="px-5 py-3 rounded-xl border border-white/40">Lacak Tiket</a>
            </div>
        </div>
        <ul class="md:col-span-2 rounded-2xl bg-white/10 backdrop-blur border border-white/20 p-6 space-y-4">
            <li class="flex gap-3"><i data-lucide="layers" class="text-cyan-300"></i>{{ count($categories) }} jenis layanan tersedia</li>
            <li class="flex gap-3"><i data-lucide="ticket" class="text-emerald-300"></i>Kode tiket unik otomatis</li>
            <li class="flex gap-3"><i data-lucide="history" class="text-amber-300"></i>Riwayat penanganan bisa dilacak</li>
        </ul>
    </div>
</section>

<div class="max-w-6xl mx-auto px-4 space-y-16 mt-14">
    <section id="layanan" class="scroll-mt-24">
        <h2 class="text-2xl font-extrabold">Jenis layanan</h2>
        <p class="text-slate-500 mb-6">Klik salah satu untuk langsung memilihnya di formulir.</p>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse ($categories as $category)
                <button type="button" data-category="{{ $category->id }}" class="panel p-5 text-left hover:border-cyan-500">
                    <i data-lucide="wrench" class="text-cyan-700 mb-3"></i>
                    <strong class="block">{{ $category->name }}</strong>
                    <span class="text-sm text-slate-500">{{ $category->description }}</span>
                </button>
            @empty
                <p>Belum ada kategori layanan.</p>
            @endforelse
        </div>
    </section>

    <section>
        <h2 class="text-2xl font-extrabold mb-6">Alur layanan</h2>
        <ol class="grid md:grid-cols-4 gap-4">
            @foreach (['Isi formulir' => 'Jelaskan kendala dan lampirkan foto.', 'Simpan kode' => 'Catat kode tiket yang muncul.', 'Diproses' => 'Staf teknis menangani laporan.', 'Selesai' => 'Cek hasilnya di halaman lacak.'] as $step => $text)
                <li class="border-t-4 border-cyan-600 pt-3"><strong>{{ $loop->iteration }}. {{ $step }}</strong><p class="text-sm text-slate-500">{{ $text }}</p></li>
            @endforeach
        </ol>
    </section>

    <section>
        <h2 class="text-2xl font-extrabold mb-4">Pertanyaan umum</h2>
        @foreach (['Bagaimana cara melacak laporan?' => 'Masukkan kode tiket di halaman Lacak Tiket.', 'Apa yang perlu ditulis?' => 'Lokasi, waktu kejadian, gejala, dan pesan error jika ada.', 'Bagaimana memilih prioritas?' => 'Tinggi jika layanan berhenti, sedang jika terganggu, rendah untuk permintaan biasa.'] as $question => $answer)
            <details class="panel p-4 mb-3"><summary class="font-semibold cursor-pointer">{{ $question }}</summary><p class="mt-2 text-slate-600">{{ $answer }}</p></details>
        @endforeach
    </section>

    <section id="lapor" class="panel p-5 md:p-8 scroll-mt-24">
        <h2 class="text-2xl font-extrabold mb-6">Buat laporan</h2>
        <form id="reportForm" action="{{ route('ticket.store') }}" method="POST" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-5">
            @csrf
            <h3 class="md:col-span-2 font-bold text-cyan-800">Tahap 1: Data pelapor</h3>
            @foreach (['reporter_name' => ['Nama pelapor', 'user'], 'reporter_contact' => ['Kontak (WhatsApp/email)', 'phone'], 'agency_name' => ['Instansi / asal', 'building-2']] as $name => [$label, $icon])
                <label class="block font-semibold text-sm"><span class="flex gap-2 mb-1"><i data-lucide="{{ $icon }}" class="w-4 h-4"></i>{{ $label }}</span>
                    <input name="{{ $name }}" value="{{ old($name) }}" class="field" required></label>
            @endforeach
            <h3 class="md:col-span-2 font-bold text-cyan-800">Tahap 2: Detail kendala</h3>
            <label class="font-semibold text-sm">Kategori
                <select name="category_id" id="category_id" class="field mt-1" required>
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select></label>
            <label class="font-semibold text-sm">Prioritas
                <select name="priority" class="field mt-1" required>
                    @foreach (['rendah', 'sedang', 'tinggi'] as $priority)
                        <option value="{{ $priority }}" @selected(old('priority', 'sedang') === $priority)>{{ ucfirst($priority) }}</option>
                    @endforeach
                </select></label>
            <label class="md:col-span-2 font-semibold text-sm">Judul laporan<input name="title" value="{{ old('title') }}" class="field mt-1" required></label>
            <label class="md:col-span-2 font-semibold text-sm">Deskripsi<textarea name="description" rows="5" class="field mt-1" required>{{ old('description') }}</textarea></label>
            <h3 class="md:col-span-2 font-bold text-cyan-800">Tahap 3: Foto bukti</h3>
            <div class="md:col-span-2">
                <input type="file" name="attachment" id="attachment" accept="image/*" class="field" aria-label="Lampiran gambar">
                <img id="preview" alt="Pratinjau lampiran" class="hidden mt-3 max-h-56 rounded-xl">
            </div>
            <button id="submitBtn" class="md:col-span-2 py-3 rounded-xl bg-[#0f2547] text-white font-bold disabled:opacity-60">Kirim Laporan</button>
        </form>
    </section>
</div>

<script>
    document.querySelectorAll('[data-category]').forEach(card => card.addEventListener('click', () => {
        document.getElementById('category_id').value = card.dataset.category;
        document.getElementById('lapor').scrollIntoView();
    }));
    document.getElementById('attachment').addEventListener('change', event => {
        const file = event.target.files[0], img = document.getElementById('preview');
        img.classList.toggle('hidden', !file);
        if (file) img.src = URL.createObjectURL(file);
    });
    const button = document.getElementById('submitBtn');
    document.getElementById('reportForm').addEventListener('submit', () => {
        button.disabled = true;
        button.textContent = 'Mengirim laporan…';
    });
    window.addEventListener('pageshow', () => { button.disabled = false; button.textContent = 'Kirim Laporan'; });
</script>
@endsection