@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <form action="{{ route('login.post') }}" method="POST" class="panel p-8 space-y-4">
        @csrf
        <h1 class="text-2xl font-extrabold text-[#0f2547]">Login staf</h1>
        <p class="text-slate-500 text-sm">Masuk untuk mengelola tiket layanan.</p>
        <label class="block font-semibold text-sm">Email<input type="email" name="email" value="{{ old('email') }}" class="field mt-1" required autofocus></label>
        <label class="block font-semibold text-sm">Password<input type="password" name="password" id="password" class="field mt-1" required></label>
        <label class="flex gap-2 text-sm"><input type="checkbox" onchange="document.getElementById('password').type = this.checked ? 'text' : 'password'">Tampilkan password</label>
        <button class="w-full py-3 rounded-xl bg-[#0f2547] text-white font-bold">Masuk</button>
    </form>
</div>
@endsection