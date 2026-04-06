@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="mx-auto mt-6 w-full max-w-xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
    <div class="mb-5">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Login</h1>
            <p class="text-sm text-slate-600">Masuk untuk mengakses dashboard sesuai role.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="mb-1 block text-sm font-semibold text-slate-700">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-800 focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">
        </div>

        <div>
            <label for="password" class="mb-1 block text-sm font-semibold text-slate-700">Password</label>
            <input id="password" type="password" name="password" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-800 focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">
        </div>

        <div class="flex items-center gap-2">
            <input id="remember" type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-slate-700 focus:ring-slate-400">
            <label for="remember" class="text-sm text-slate-700">Ingat saya</label>
        </div>

        <div class="flex flex-wrap gap-2 pt-1">
            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-slate-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">Login</button>
            <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">Daftar</a>
        </div>
    </form>

    <div class="mt-4 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-600">
        <strong>Catatan:</strong> akun admin tidak bisa daftar dari halaman ini, buat via database/seeder.
    </div>
</div>
@endsection
