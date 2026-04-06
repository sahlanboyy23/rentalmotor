@extends('layouts.app')

@section('title', 'Dashboard Penyewa')

@section('content')
@php
    $totalSpent = $historyBookings->sum('total_amount');
@endphp

<div class="space-y-6 pb-4">
    <section class="overflow-hidden rounded-3xl border border-zinc-200 bg-gradient-to-r from-white to-zinc-50 p-6 shadow-sm lg:p-8">
        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-zinc-500">Dashboard Penyewa</p>
        <h1 class="mt-3 text-3xl font-black leading-tight text-zinc-900 lg:text-4xl">Kelola Sewa Motor Lebih Mudah</h1>
        <p class="mt-2 max-w-2xl text-sm text-zinc-600 lg:text-base">
            Pantau status booking aktif, cek riwayat transaksi, dan lanjutkan pemesanan hanya dari satu halaman.
        </p>
        <a href="{{ route('renter.search-motors') }}" class="mt-5 inline-flex rounded-xl bg-sky-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-sky-700">
            Mulai Cari Motor
        </a>
    </section>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-zinc-500">Total Pemesanan</p>
            <p class="mt-2 text-3xl font-black text-zinc-900">{{ $stats['total_bookings'] }}</p>
            <p class="mt-2 text-sm text-zinc-500">Semua booking yang pernah dibuat</p>
        </article>

        <article class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-zinc-500">Sedang Aktif</p>
            <p class="mt-2 text-3xl font-black text-sky-700">{{ $stats['active_bookings'] }}</p>
            <p class="mt-2 text-sm text-zinc-500">Booking status confirmed dan ongoing</p>
        </article>

        <article class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-zinc-500">Selesai</p>
            <p class="mt-2 text-3xl font-black text-emerald-700">{{ $stats['completed_bookings'] }}</p>
            <p class="mt-2 text-sm text-zinc-500">Penyewaan yang sudah completed</p>
        </article>

        <article class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-zinc-500">Total Pengeluaran</p>
            <p class="mt-2 text-3xl font-black text-zinc-900">Rp {{ number_format($totalSpent, 0, ',', '.') }}</p>
            <p class="mt-2 text-sm text-zinc-500">Akumulasi dari riwayat selesai</p>
        </article>
    </section>

    <section class="rounded-3xl border border-zinc-200 bg-white p-5 shadow-sm lg:p-6">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-black text-zinc-900">Penyewaan Aktif</h2>
                <p class="text-sm text-zinc-500">Booking yang sedang berjalan saat ini</p>
            </div>
        </div>

        @forelse($activeBookings as $booking)
            <article class="mb-3 rounded-2xl border border-zinc-200 bg-zinc-50 p-4 last:mb-0">
                <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-zinc-500">{{ $booking->booking_code }}</p>
                        <h3 class="mt-1 text-lg font-bold text-zinc-900">{{ $booking->motor->brand }} {{ $booking->motor->model_name }}</h3>
                        <p class="mt-1 text-sm text-zinc-600">
                            {{ $booking->start_at->format('d M Y') }} - {{ $booking->end_at->format('d M Y') }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @if($booking->status === 'confirmed')
                            <span class="rounded-full border border-sky-200 bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-800">Dikonfirmasi</span>
                        @else
                            <span class="rounded-full border border-emerald-200 bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">Sedang Berjalan</span>
                        @endif

                        <a href="{{ route('renter.booking-detail', $booking->id) }}" class="rounded-xl border border-zinc-300 bg-white px-4 py-2 text-sm font-semibold text-zinc-700 transition hover:border-zinc-900 hover:text-zinc-900">
                            Detail Booking
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-zinc-300 bg-zinc-50 px-4 py-8 text-center text-sm text-zinc-600">
                Belum ada penyewaan aktif saat ini.
            </div>
        @endforelse
    </section>

    <section class="rounded-3xl border border-zinc-200 bg-white p-5 shadow-sm lg:p-6">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-black text-zinc-900">Riwayat Terbaru</h2>
                <p class="text-sm text-zinc-500">5 transaksi selesai terakhir</p>
            </div>
            <a href="{{ route('renter.rental-history') }}" class="text-sm font-semibold text-zinc-700 transition hover:text-zinc-900">
                Lihat semua
            </a>
        </div>

        @forelse($historyBookings as $booking)
            <article class="mb-3 rounded-2xl border border-zinc-200 p-4 last:mb-0">
                <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-zinc-500">{{ $booking->booking_code }}</p>
                        <p class="mt-1 text-sm font-semibold text-zinc-900">{{ $booking->motor->brand }} {{ $booking->motor->model_name }}</p>
                        <p class="text-sm text-zinc-600">{{ $booking->duration_days }} hari</p>
                    </div>

                    <div class="flex items-center gap-3">
                        <p class="text-sm font-bold text-zinc-900">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</p>
                        <a href="{{ route('renter.booking-detail', $booking->id) }}" class="rounded-xl border border-zinc-300 bg-white px-4 py-2 text-sm font-semibold text-zinc-700 transition hover:border-zinc-900 hover:text-zinc-900">
                            Detail
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-zinc-300 bg-zinc-50 px-4 py-8 text-center text-sm text-zinc-600">
                Riwayat penyewaan belum tersedia.
            </div>
        @endforelse
    </section>
</div>
@endsection
