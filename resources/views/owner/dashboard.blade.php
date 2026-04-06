@extends('layouts.app')

@section('title', 'Dashboard Pemilik')

@section('content')
@php
    $activeMotors = $motors->filter(fn($motor) => $motor->bookings->count() > 0);
@endphp

<div class="mx-auto w-full max-w-[1320px] space-y-6">
            <section class="relative overflow-hidden rounded-3xl border border-slate-200 bg-gradient-to-r from-white via-sky-50 to-indigo-50 p-6 shadow-sm lg:p-8">
                <div class="pointer-events-none absolute -right-12 -top-12 h-40 w-40 rounded-full bg-blue-200/30"></div>
                <div class="pointer-events-none absolute -left-10 -bottom-12 h-36 w-36 rounded-full bg-indigo-200/20"></div>

                <div class="relative flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">{{ now()->format('l, d F Y') }}</p>
                        <h1 class="mt-1 text-3xl font-black text-slate-900 lg:text-4xl">Dashboard Pemilik Motor</h1>
                        <p class="mt-2 max-w-2xl text-sm text-slate-600 lg:text-base">Pantau performa motor, status sewa aktif, dan ringkasan pendapatan dalam satu tampilan yang ringkas.</p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 rounded-2xl border border-slate-200 bg-white/90 p-4 backdrop-blur sm:w-fit">
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-500">Motor Tersedia</p>
                            <p class="text-2xl font-extrabold text-emerald-700">{{ $stats['motors_available'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-500">Sedang Disewa</p>
                            <p class="text-2xl font-extrabold text-blue-700">{{ $stats['motors_rented'] }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Motor</p>
                    <p class="mt-2 text-4xl font-black text-slate-900">{{ $stats['total_motors'] }}</p>
                    <p class="mt-2 text-sm text-slate-500">Seluruh unit terdaftar</p>
                </article>
                <article class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">Tersedia</p>
                    <p class="mt-2 text-4xl font-black text-emerald-900">{{ $stats['motors_available'] }}</p>
                    <p class="mt-2 text-sm text-emerald-700">Siap untuk disewa</p>
                </article>
                <article class="rounded-2xl border border-blue-200 bg-blue-50 p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wide text-blue-700">Sedang Disewa</p>
                    <p class="mt-2 text-4xl font-black text-blue-900">{{ $stats['motors_rented'] }}</p>
                    <p class="mt-2 text-sm text-blue-700">Unit dalam pemakaian</p>
                </article>
                <article class="rounded-2xl border border-amber-200 bg-amber-50 p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wide text-amber-700">Perawatan</p>
                    <p class="mt-2 text-4xl font-black text-amber-900">{{ $stats['motors_maintenance'] }}</p>
                    <p class="mt-2 text-sm text-amber-700">Perlu perhatian teknis</p>
                </article>
            </section>

            <section class="grid grid-cols-1 gap-4 xl:grid-cols-3">
                <article class="rounded-2xl border border-emerald-200 bg-white p-6 shadow-sm xl:col-span-2">
                    <p class="text-sm font-semibold text-slate-500">Total Pendapatan (Lunas)</p>
                    <p class="mt-2 text-4xl font-black text-emerald-700">Rp {{ number_format($totalEarnings, 0, ',', '.') }}</p>
                    <p class="mt-2 text-sm text-slate-500">Akumulasi pendapatan yang sudah dibayarkan.</p>
                </article>

                <article class="rounded-2xl border border-amber-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-semibold text-slate-500">Pendapatan Menunggu</p>
                    <p class="mt-2 text-3xl font-black text-amber-700">Rp {{ number_format($pendingEarnings, 0, ',', '.') }}</p>
                    <p class="mt-2 text-sm text-slate-500">Nominal yang masih menunggu proses pembayaran.</p>
                </article>
            </section>

            <section class="space-y-4">
                <div class="flex items-end justify-between">
                    <h2 class="text-2xl font-black text-slate-900">Penyewaan Aktif</h2>
                    <span class="text-sm text-slate-500">{{ $activeMotors->count() }} motor aktif</span>
                </div>

                @if($activeMotors->count() > 0)
                    <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">
                        @foreach($activeMotors as $motor)
                            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <h3 class="text-lg font-bold text-slate-900">{{ $motor->brand }} {{ $motor->model_name }}</h3>
                                        <p class="text-sm text-slate-500">Plat: {{ $motor->plate_number }}</p>
                                    </div>
                                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">{{ $motor->bookings->count() }} sewa aktif</span>
                                </div>

                                <div class="mt-4 space-y-2">
                                    @foreach($motor->bookings->take(2) as $booking)
                                        <div class="rounded-lg border border-slate-100 bg-slate-50 p-3">
                                            <p class="text-sm font-semibold text-slate-800">{{ $booking->customer_name }}</p>
                                            <p class="text-xs text-slate-500">{{ $booking->start_at->format('d/m/Y') }} - {{ $booking->end_at->format('d/m/Y') }}</p>
                                        </div>
                                    @endforeach
                                </div>

                                <a href="{{ route('owner.rental-status', $motor->id) }}" class="mt-4 inline-block text-sm font-semibold text-blue-700 hover:text-blue-800 hover:underline">Lihat semua penyewaan</a>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">
                        <p class="text-lg font-bold text-slate-800">Belum Ada Penyewaan Aktif</p>
                        <p class="mt-1 text-sm text-slate-500">Saat ada booking berstatus confirmed atau ongoing, data akan muncul di sini.</p>
                    </div>
                @endif
            </section>
</div>
@endsection
