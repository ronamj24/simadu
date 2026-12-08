@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-xl font-bold text-slate-900">Kelola Master Kategori Layanan</h1>
        <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-blue-800 hover:underline">&larr; Kembali ke Dashboard</a>
    </div>

    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-300 text-emerald-900 p-4 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Form Tambah Kategori Baru -->
    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
        <h2 class="font-bold text-sm text-slate-800 mb-3">Tambah Kategori Layanan Baru</h2>
        <form action="{{ route('admin.categories.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-3">
            @csrf
            <input type="text" name="name" required placeholder="Nama Kategori (Contoh: Keamanan Informasi)"
                class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
            <input type="text" name="description" placeholder="Deskripsi singkat kategori..."
                class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
            <button type="submit" class="bg-blue-900 hover:bg-blue-800 text-white font-semibold rounded-lg px-4 py-2 text-sm">
                + Tambah Kategori
            </button>
        </form>
    </div>

    <!-- Daftar Kategori -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-slate-100 text-slate-700 border-b border-slate-200 text-xs uppercase">
                    <th class="p-3.5">Nama Kategori</th>
                    <th class="p-3.5">Deskripsi</th>
                    <th class="p-3.5 text-center">Jumlah Tiket</th>
                    <th class="p-3.5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach ($categories as $category)
                    <tr>
                        <td class="p-3.5 font-semibold">{{ $category->name }}</td>
                        <td class="p-3.5 text-slate-500 text-xs">{{ $category->description ?? '-' }}</td>
                        <td class="p-3.5 text-center font-bold">{{ $category->tickets_count }}</td>
                        <td class="p-3.5 text-center">
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold px-3 py-1 rounded-lg">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection