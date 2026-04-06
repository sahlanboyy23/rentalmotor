@extends('layouts.app')

@section('title', 'Registrasi')

@section('content')
<div class="mx-auto mt-6 w-full max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
    <div class="mb-5">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Registrasi</h1>
            <p class="text-sm text-slate-600">Buat akun sebagai Penyewa atau Pemilik.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('register.submit') }}" class="grid grid-cols-1 gap-4 md:grid-cols-2">
        @csrf

        <div>
            <label for="name" class="mb-1 block text-sm font-semibold text-slate-700">Nama</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-800 focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">
        </div>

        <div>
            <label for="email" class="mb-1 block text-sm font-semibold text-slate-700">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-800 focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">
        </div>

        <div>
            <label for="password" class="mb-1 block text-sm font-semibold text-slate-700">Password</label>
            <input id="password" type="password" name="password" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-800 focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">
        </div>

        <div>
            <label for="password_confirmation" class="mb-1 block text-sm font-semibold text-slate-700">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-800 focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">
        </div>

        <div class="md:col-span-2">
            <label for="role" class="mb-1 block text-sm font-semibold text-slate-700">Daftar Sebagai</label>
            <select id="role" name="role" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-800 focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">
                <option value="renter" {{ old('role') === 'renter' ? 'selected' : '' }}>Penyewa</option>
                <option value="owner" {{ old('role') === 'owner' ? 'selected' : '' }}>Pemilik</option>
            </select>
        </div>

        <div class="flex flex-wrap gap-2 pt-1 md:col-span-2">
            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-slate-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">Buat Akun</button>
            <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">Sudah punya akun?</a>
        </div>
    </form>
</div>
@endsection
