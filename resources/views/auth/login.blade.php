@extends('layouts.app')

@section('content')
<div class="min-h-screen grid lg:grid-cols-2">
    <div class="relative hidden lg:flex flex-col justify-between p-12 text-white overflow-hidden bg-gradient-to-br from-[#0B192C] to-[#13294B]">
        <div class="grid-bg absolute inset-0"></div>
        <div class="relative">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm text-slate-300 hover:text-white">← Halaman Utama Layanan</a>
            <div class="flex items-center gap-3 mt-10"><span class="p-3 rounded-2xl bg-blue-600"><i data-lucide="life-buoy"></i></span><b class="text-xl">SIMADU</b></div>
            <span class="inline-block mt-4 px-3 py-1 rounded-full border border-amber-500/60 text-amber-400 text-xs font-bold">SISTEM MANAJEMEN ADUAN &amp; LAYANAN DIGITAL</span>
            <h2 class="mt-5 text-4xl font-extrabold leading-tight">Pusat Kendali Penanganan Layanan Teknis</h2>
        </div>
        <div class="relative space-y-3">
            @foreach (['activity' => ['Monitoring Tiket', 'Pantau status seluruh aduan dari satu dashboard.'], 'history' => ['Riwayat Tindak Lanjut Teraudit', 'Setiap perubahan status tercatat bersama pencatatnya.'], 'file-spreadsheet' => ['Rekapitulasi Laporan Terpadu', 'Unduh rekap tiket dalam format CSV untuk Excel.']] as $i => [$t, $d])
                <div class="flex gap-4 p-4 rounded-2xl bg-white/5 border border-white/10"><i data-lucide="{{ $i }}" class="text-sky-400 shrink-0"></i><p><b class="block">{{ $t }}</b><span class="text-sm text-slate-300">{{ $d }}</span></p></div>
            @endforeach
        </div>
    </div>
    <div class="grid place-items-center bg-[#F8FAFC] p-5">
        <form action="{{ route('login.post') }}" method="POST" x-data="{ show: false, loading: false }" @submit="loading = true" class="max-w-md w-full bg-white rounded-3xl p-8 sm:p-10 shadow-[0_24px_60px_-15px_rgba(11,25,44,0.12)] border border-slate-100 space-y-5">
            @csrf
            <a href="{{ route('home') }}" class="lg:hidden text-sm text-blue-700">← Halaman Utama</a>
            <h1 class="text-3xl font-extrabold text-[#0B192C]">Masuk Pengelola</h1>
            @if ($errors->any())<p class="p-3 rounded-xl bg-rose-50 text-rose-700 text-sm" role="alert">{{ $errors->first() }}</p>@endif
            <label class="block text-sm font-semibold">Email
                <span class="relative block mt-1"><i data-lucide="mail" class="absolute left-3 top-3.5 w-4 h-4 text-slate-400"></i><input type="email" name="email" value="{{ old('email') }}" class="field !pl-10" required autofocus></span></label>
            <label class="block text-sm font-semibold">Password
                <span class="relative block mt-1"><i data-lucide="lock" class="absolute left-3 top-3.5 w-4 h-4 text-slate-400"></i>
                    <input :type="show ? 'text' : 'password'" type="password" name="password" class="field !pl-10 !pr-12" required>
                    <button type="button" @click="show = !show" class="absolute right-3 top-3 text-slate-500" :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'"><i data-lucide="eye" x-show="!show"></i><i data-lucide="eye-off" x-show="show" x-cloak></i></button></span></label>
            <p class="flex gap-2 text-xs text-slate-500"><i data-lucide="shield-check" class="w-4 h-4 text-sky-600"></i>Sesi login dilindungi. Keluar setelah selesai bekerja.</p>
            <button :disabled="loading" class="inline-flex items-center justify-center gap-2 w-full py-3 rounded-xl font-bold text-white bg-gradient-to-r from-blue-700 to-blue-600 shadow-lg shadow-blue-600/25 hover:-translate-y-0.5 transition disabled:opacity-60"><svg x-show="loading" x-cloak class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25"/><path fill="currentColor" class="opacity-75" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/></svg><span x-text="loading ? 'Memproses...' : 'Masuk ke Ruang Pengelola'">Masuk ke Ruang Pengelola</span></button>
        </form>
    </div>
</div>
@endsection