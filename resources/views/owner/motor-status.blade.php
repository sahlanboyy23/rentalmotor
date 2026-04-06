@extends('layouts.app')

@section('title', 'Status Motor')

@section('content')
<div class="mx-auto w-full max-w-[1320px] space-y-6">
    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm lg:p-8">
        <div class="flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-sm font-semibold text-slate-500">Owner Panel</p>
                <h1 class="mt-1 text-3xl font-black text-slate-900 lg:text-4xl">Status Motor</h1>
                <p class="mt-2 text-sm text-slate-600">Pantau motor dengan status tersedia, disewa, dan perawatan dalam satu halaman.</p>
            </div>
            <a href="{{ route('owner.motors-list') }}" class="inline-flex rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                Kelola Motor Saya
            </a>
        </div>
    </section>

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Motor</p>
            <p class="mt-2 text-4xl font-black text-slate-900">{{ $summary['total'] }}</p>
        </article>

        <article class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">Tersedia</p>
            <p class="mt-2 text-4xl font-black text-emerald-900">{{ $summary['available'] }}</p>
        </article>

        <article class="rounded-2xl border border-blue-200 bg-blue-50 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-blue-700">Disewa</p>
            <p class="mt-2 text-4xl font-black text-blue-900">{{ $summary['rented'] }}</p>
        </article>

        <article class="rounded-2xl border border-amber-200 bg-amber-50 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-amber-700">Perawatan</p>
            <p class="mt-2 text-4xl font-black text-amber-900">{{ $summary['maintenance'] }}</p>
        </article>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="text-lg font-black text-slate-900">Daftar Status Unit</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[860px]">
                <thead class="bg-slate-50">
                    <tr class="text-left text-xs uppercase tracking-wide text-slate-500">
                        <th class="px-5 py-3 font-semibold">Motor</th>
                        <th class="px-5 py-3 font-semibold">Plat</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold">Booking Aktif</th>
                        <th class="px-5 py-3 font-semibold">Total Sewa</th>
                        <th class="px-5 py-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($motors as $motor)
                        @php
                            $displayStatus = $motor->status;
                            if ($motor->status === 'maintenance') {
                                $displayStatus = 'maintenance';
                            } elseif ($motor->status === 'rented' || $motor->active_bookings_count > 0) {
                                $displayStatus = 'rented';
                            } elseif ($motor->status === 'available') {
                                $displayStatus = 'available';
                            }
                        @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4 text-sm font-bold text-slate-900">{{ $motor->brand }} {{ $motor->model_name }}</td>
                            <td class="px-5 py-4 text-sm text-slate-700">{{ $motor->plate_number }}</td>
                            <td class="px-5 py-4 text-sm">
                                @if($displayStatus === 'available')
                                    <span class="rounded-full border border-emerald-200 bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">Tersedia</span>
                                @elseif($displayStatus === 'rented')
                                    <span class="rounded-full border border-blue-200 bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-800">Disewa</span>
                                @elseif($displayStatus === 'maintenance')
                                    <span class="rounded-full border border-amber-200 bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">Perawatan</span>
                                @elseif($displayStatus === 'pending')
                                    <span class="rounded-full border border-yellow-200 bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800">Menunggu Verifikasi</span>
                                @else
                                    <span class="rounded-full border border-rose-200 bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-800">Ditolak</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-sm font-semibold text-slate-800">{{ $motor->active_bookings_count }}</td>
                            <td class="px-5 py-4 text-sm text-slate-700">{{ $motor->total_bookings_count }}</td>
                            <td class="px-5 py-4 text-sm">
                                <div class="flex gap-2">
                                    <a href="{{ route('owner.rental-status', $motor->id) }}" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100">Penyewaan</a>
                                    <a href="{{ route('owner.motor-detail', $motor->id) }}" class="rounded-lg bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-700">Detail</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-500">Belum ada motor yang dititipkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div>
        {{ $motors->links() }}
    </div>
</div>
@endsection
