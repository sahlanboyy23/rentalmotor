@extends('layouts.app')

@section('title', 'Status Penyewaan')

@section('content')
<div class="space-y-6 pb-4">
    <section class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm lg:p-8">
        <div class="flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-zinc-500">Renter Area</p>
                <h1 class="mt-2 text-3xl font-black text-zinc-900 lg:text-4xl">Status Penyewaan</h1>
                <p class="mt-2 text-sm text-zinc-600">Pantau penyewaan yang sedang menunggu, dikonfirmasi, atau sedang berjalan.</p>
            </div>
            <a href="{{ route('renter.rental-history') }}" class="inline-flex rounded-xl border border-zinc-300 bg-white px-4 py-2 text-sm font-semibold text-zinc-700 transition hover:bg-zinc-50">
                Lihat Histori Sewa
            </a>
        </div>
    </section>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <article class="rounded-2xl border border-yellow-200 bg-yellow-50 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-yellow-700">Menunggu</p>
            <p class="mt-2 text-4xl font-black text-yellow-900">{{ $statusSummary['pending'] }}</p>
        </article>

        <article class="rounded-2xl border border-blue-200 bg-blue-50 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-blue-700">Dikonfirmasi</p>
            <p class="mt-2 text-4xl font-black text-blue-900">{{ $statusSummary['confirmed'] }}</p>
        </article>

        <article class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-emerald-700">Berjalan</p>
            <p class="mt-2 text-4xl font-black text-emerald-900">{{ $statusSummary['ongoing'] }}</p>
        </article>
    </section>

    <section class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm">
        <div class="border-b border-zinc-200 px-5 py-4">
            <h2 class="text-lg font-black text-zinc-900">Daftar Sewa Aktif</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[920px]">
                <thead class="bg-zinc-50 text-left text-xs uppercase tracking-wide text-zinc-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Kode</th>
                        <th class="px-5 py-3 font-semibold">Motor</th>
                        <th class="px-5 py-3 font-semibold">Periode</th>
                        <th class="px-5 py-3 font-semibold">Paket</th>
                        <th class="px-5 py-3 font-semibold">Tagihan</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200">
                    @forelse($bookings as $booking)
                        @php
                            $paidAmount = $booking->payments->where('status', 'paid')->sum('amount');
                            $remaining = max(0, $booking->total_amount - $paidAmount);
                            $isReturnDue = in_array($booking->status, ['confirmed', 'ongoing'], true) && $booking->end_at->isPast();
                        @endphp
                        <tr class="hover:bg-zinc-50">
                            <td class="px-5 py-4 text-sm font-bold text-zinc-900">{{ $booking->booking_code }}</td>
                            <td class="px-5 py-4 text-sm text-zinc-700">{{ $booking->motor->brand }} {{ $booking->motor->model_name }}</td>
                            <td class="px-5 py-4 text-sm text-zinc-700">{{ $booking->start_at->format('d/m/Y') }} - {{ $booking->end_at->format('d/m/Y') }}</td>
                            <td class="px-5 py-4 text-sm text-zinc-700">{{ $booking->rentalRate->package_name ?? '-' }}</td>
                            <td class="px-5 py-4 text-sm">
                                <p class="font-semibold text-zinc-900">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</p>
                                <p class="text-xs text-zinc-500">Sisa: Rp {{ number_format($remaining, 0, ',', '.') }}</p>
                            </td>
                            <td class="px-5 py-4 text-sm">
                                @if($booking->status === 'pending')
                                    <span class="rounded-full border border-yellow-200 bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800">Menunggu</span>
                                @elseif($isReturnDue)
                                    <span class="rounded-full border border-orange-200 bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-800">Menunggu Konfirmasi Pengembalian</span>
                                @elseif($booking->status === 'confirmed')
                                    <span class="rounded-full border border-blue-200 bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-800">Dikonfirmasi</span>
                                @else
                                    <span class="rounded-full border border-emerald-200 bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">Berjalan</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-sm">
                                <a href="{{ route('renter.booking-detail', $booking->id) }}" class="rounded-lg border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-700 hover:bg-zinc-100">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-sm text-zinc-500">Belum ada penyewaan aktif.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div>
        {{ $bookings->links() }}
    </div>
</div>
@endsection
