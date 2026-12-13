@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto"
     x-data="{ submitting: false, show: false, edit: false, url: '', name: '', description: '' }"
     @keydown.escape.window="show = false">
    <div class="flex flex-wrap justify-between gap-3 mb-6">
        <h1 class="text-2xl font-extrabold">Master Kategori</h1>
        <button type="button" class="px-4 py-2 rounded-xl bg-blue-700 text-white font-bold"
                @click="show = true; edit = false; url = $el.dataset.url; name = ''; description = ''"
                data-url="{{ route('admin.categories.store') }}">+ Tambah kategori</button>
    </div>

    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-4">
        @forelse ($categories as $category)
            <article class="panel overflow-hidden flex flex-col transition hover:-translate-y-1"><div class="h-1.5 bg-gradient-to-r {{ ['from-blue-700 to-blue-500', 'from-sky-600 to-sky-400', 'from-amber-500 to-amber-300'][$loop->index % 3] }}"></div><div class="p-5 flex flex-col flex-1">
                <h2 class="font-bold flex items-center gap-3"><span class="p-2.5 rounded-xl text-white shadow-lg bg-gradient-to-br {{ ['from-blue-700 to-blue-500 shadow-blue-600/30', 'from-sky-600 to-sky-400 shadow-sky-500/30', 'from-amber-500 to-amber-400 shadow-amber-500/30'][$loop->index % 3] }}"><i data-lucide="{{ ['wifi', 'globe', 'server', 'mail', 'shield-check', 'cpu'][$loop->index % 6] }}"></i></span>{{ $category->name }}</h2>
                <p class="flex-1 text-sm text-slate-600 mt-1">{{ $category->description }}</p>
                <p class="my-3"><span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700">{{ $category->tickets_count }} tiket terhubung</span></p>
                <div class="flex gap-4 text-sm font-bold">
                    <button type="button" class="px-3 py-1.5 rounded-full bg-blue-50 text-blue-700 hover:bg-blue-100"
                            data-url="{{ route('admin.categories.update', $category->id) }}"
                            data-name="{{ $category->name }}" data-description="{{ $category->description }}"
                            @click="show = true; edit = true; url = $el.dataset.url; name = $el.dataset.name; description = $el.dataset.description">Edit</button>
                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" x-data @submit.prevent="$dispatch('confirm-action', { form: $el, title: 'Hapus kategori?', message: 'Kategori akan dihapus. Periksa dulu apakah masih ada tiket yang memakainya.' })">
                        @csrf @method('DELETE')
                        <button class="px-3 py-1.5 rounded-full bg-rose-50 text-rose-700 hover:bg-rose-100">Hapus</button>
                    </form>
                </div>
            </div></article>
        @empty
            <p>Belum ada kategori.</p>
        @endforelse
    </div>

    <div x-show="show" x-cloak x-transition.opacity class="fixed inset-0 z-[60] bg-black/50 grid place-items-center p-4">
        <form :action="url" method="POST" @submit="submitting = true" @click.outside="show = false" x-show="show" x-transition:enter="transition duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="panel w-full max-w-md p-6 space-y-4">
            @csrf
            <template x-if="edit"><input type="hidden" name="_method" value="PUT"></template>
            <h2 class="text-lg font-bold" x-text="edit ? 'Edit kategori' : 'Kategori baru'"></h2>
            <label class="block text-sm font-semibold">Nama<input name="name" x-model="name" class="field mt-1" required></label>
            <label class="block text-sm font-semibold">Deskripsi<textarea name="description" x-model="description" rows="3" class="field mt-1"></textarea></label>
            <div class="flex justify-end gap-3">
                <button type="button" @click="show = false">Batal</button>
                <button :disabled="submitting" class="px-4 py-2 rounded-xl bg-blue-700 text-white font-bold inline-flex items-center justify-center gap-2 disabled:opacity-60"><svg x-show="submitting" x-cloak class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25"/><path fill="currentColor" class="opacity-75" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/></svg><span x-text="submitting ? 'Memproses...' : 'Simpan'">Simpan</span></button>
            </div>
        </form>
    </div>
</div>
@endsection