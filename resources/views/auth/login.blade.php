@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-sm border border-slate-200 mt-6">
    <div class="text-center mb-6">
        <span class="bg-blue-100 text-blue-900 text-xs font-bold px-3 py-1 rounded-full uppercase">Area Staf Teknis</span>
        <h1 class="text-2xl font-bold text-slate-900 mt-2">Login Dashboard Admin</h1>
        <p class="text-xs text-slate-500 mt-1">Masuk untuk mengelola tiket pengaduan dan layanan teknis</p>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 p-3 rounded-lg text-xs mb-4">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-semibold mb-1">Email Staf</label>
            <input type="email" name="email" value="{{ old('email', 'admin@aptika.banyumas.go.id') }}" required
                class="w-full border border-slate-300 rounded-lg px-3.5 py-2 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">Password</label>
            <input type="password" name="password" value="password123" required
                class="w-full border border-slate-300 rounded-lg px-3.5 py-2 text-sm focus:ring-2 focus:ring-blue-600 focus:outline-none">
        </div>
        <button type="submit" class="w-full bg-blue-900 hover:bg-blue-800 text-white font-semibold py-2.5 rounded-lg transition">
            Masuk ke Dashboard
        </button>
    </form>
</div>
@endsection