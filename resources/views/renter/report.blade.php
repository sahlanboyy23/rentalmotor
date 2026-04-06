@extends('layouts.app')

@section('title', 'Laporan Penyewa')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold">Laporan Penyewa</h1>
        <span class="text-sm text-gray-500">Riwayat penyewaan, status aktif, dan pembayaran</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">
        <div class="bg-blue-50 border border-blue-100 rounded-lg p-4">
            <p class="text-xs text-gray-600">Total Penyewaan</p>
            <p class="text-2xl font-bold text-blue-700">{{ $report['total_rentals'] }}</p>
        </div>
        <div class="bg-green-50 border border-green-100 rounded-lg p-4">
            <p class="text-xs text-gray-600">Status Aktif</p>
            <p class="text-2xl font-bold text-green-700">{{ $report['active_rentals'] }}</p>
        </div>
        <div class="bg-purple-50 border border-purple-100 rounded-lg p-4">
            <p class="text-xs text-gray-600">Selesai</p>
            <p class="text-2xl font-bold text-purple-700">{{ $report['completed_rentals'] }}</p>
        </div>
        <div class="bg-emerald-50 border border-emerald-100 rounded-lg p-4">
            <p class="text-xs text-gray-600">Pembayaran Lunas</p>
            <p class="text-xl font-bold text-emerald-700">Rp {{ number_format($report['total_paid'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-amber-50 border border-amber-100 rounded-lg p-4">
            <p class="text-xs text-gray-600">Pembayaran Pending</p>
            <p class="text-xl font-bold text-amber-700">Rp {{ number_format($report['total_pending_payment'], 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="text-left px-4 py-3 text-sm font-bold">Kode Booking</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Motor</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Periode Sewa</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Status Sewa</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Status Pembayaran</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Nominal Dibayar</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($bookings as $booking)
                    @php
                        $paidAmount = $booking->payments->where('status', 'paid')->sum('amount');
                        $hasPendingPayment = $booking->payments->whereIn('status', ['unpaid', 'partial', 'pending'])->isNotEmpty();
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm font-bold">{{ $booking->booking_code }}</td>
                        <td class="px-4 py-3 text-sm">{{ $booking->motor->brand }} {{ $booking->motor->model_name }}</td>
                        <td class="px-4 py-3 text-sm">{{ $booking->start_at->format('d/m/Y') }} - {{ $booking->end_at->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-sm">
                            @if(in_array($booking->status, ['confirmed', 'ongoing']))
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">Aktif</span>
                            @elseif($booking->status === 'completed')
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">Selesai</span>
                            @elseif($booking->status === 'cancelled')
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">Dibatalkan</span>
                            @else
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs">Pending</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm">
                            @if($paidAmount >= $booking->total_amount)
                                <span class="bg-emerald-100 text-emerald-800 px-2 py-1 rounded text-xs">Lunas</span>
                            @elseif($hasPendingPayment)
                                <span class="bg-amber-100 text-amber-800 px-2 py-1 rounded text-xs">Menunggu Verifikasi</span>
                            @else
                                <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded text-xs">Belum Dibayar</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm font-bold">Rp {{ number_format($paidAmount, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-8 text-gray-600">Belum ada data penyewaan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $bookings->links() }}
    </div>
</div>
@endsection
