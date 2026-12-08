@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Kolom Kiri: Form Pengaduan -->
    <div class="lg:col-span-2 bg-white p-6 md:p-8 rounded-xl shadow-sm border border-slate-200">
        <h1 class="text-2xl font-bold text-slate-900 mb-1">Formulir Aduan & Permintaan Layanan Teknis</h1>
        <p class="text-sm text-slate-500 mb-6">Lengkapi data kendala teknis atau permohonan layanan IT untuk mendapatkan nomor tiket pelacakan.</p>

        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded text-sm">
                <p class="font-bold mb-1">Periksa kembali isian formulir:</p>
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('ticket.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold mb-1">Nama Lengkap Pelapor *</label>
                    <input type="text" name="reporter_name" value="{{ old('reporter_name') }}" required placeholder="Contoh: Budi Santoso"
                        class="w-full border border-slate-300 rounded-lg px-3.5 py-2 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Kontak (No. WA / Email) *</label>
                    <input type="text" name="reporter_contact" value="{{ old('reporter_contact') }}" required placeholder="Contoh: 081234567890"
                        class="w-full border border-slate-300 rounded-lg px-3.5 py-2 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold mb-1">Asal OPD / Instansi *</label>
                    <input type="text" name="agency_name" value="{{ old('agency_name') }}" required placeholder="Contoh: Kecamatan Purwokerto Timur"
                        class="w-full border border-slate-300 rounded-lg px-3.5 py-2 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Kategori Layanan *</label>
                    <select name="category_id" required class="w-full border border-slate-300 rounded-lg px-3.5 py-2 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold mb-1">Judul Kendala / Permohonan *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Gangguan koneksi internet ruang pelayanan"
                        class="w-full border border-slate-300 rounded-lg px-3.5 py-2 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Tingkat Urgensi *</label>
                    <select name="priority" required class="w-full border border-slate-300 rounded-lg px-3.5 py-2 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
                        <option value="rendah">Rendah</option>
                        <option value="sedang" selected>Sedang</option>
                        <option value="tinggi">Tinggi (Mendesak)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Deskripsi Detail Kendala *</label>
                <textarea name="description" rows="4" required placeholder="Jelaskan kronologi masalah, pesan error yang muncul, atau spesifikasi layanan yang diajukan..."
                    class="w-full border border-slate-300 rounded-lg px-3.5 py-2 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Lampiran Foto / Screenshot (Opsional, JPG/PNG maks 2MB)</label>
                <input type="file" name="attachment" accept="image/png, image/jpeg"
                    class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full bg-blue-900 hover:bg-blue-800 text-white font-semibold py-2.5 px-6 rounded-lg shadow transition">
                    Kirim Laporan & Dapatkan Kode Tiket
                </button>
            </div>
        </form>
    </div>

    <!-- Kolom Kanan: Kotak Lacak Tiket & Panduan -->
    <div class="space-y-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <h2 class="text-lg font-bold text-slate-900 mb-2">Sudah Punya Kode Tiket?</h2>
            <p class="text-xs text-slate-500 mb-4">Masukkan kode tiket Anda untuk memantau status penanganan secara real-time.</p>
            <form action="{{ route('ticket.track') }}" method="GET" class="space-y-3">
                <input type="text" name="code" required placeholder="Contoh: APT-20261208-001"
                    class="w-full border border-slate-300 rounded-lg px-3.5 py-2 text-sm uppercase focus:ring-2 focus:ring-blue-600 focus:outline-none">
                <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-blue-950 font-bold py-2 px-4 rounded-lg transition text-sm">
                    Lacak Progres Tiket
                </button>
            </form>
        </div>

        <div class="bg-blue-50 border border-blue-200 p-5 rounded-xl text-sm text-blue-900 space-y-2">
            <h3 class="font-bold">Alur Penanganan Layanan:</h3>
            <ol class="list-decimal list-inside space-y-1 text-xs text-blue-800">
                <li>Kirim formulir kendala/permohonan teknis.</li>
                <li>Catat atau salin <strong>Kode Tiket</strong> yang muncul.</li>
                <li>Staf teknis melakukan verifikasi dan tindak lanjut.</li>
                <li>Pantau catatan progres melalui menu <strong>Lacak Tiket</strong>.</li>
            </ol>
        </div>
    </div>
</div>
@endsection