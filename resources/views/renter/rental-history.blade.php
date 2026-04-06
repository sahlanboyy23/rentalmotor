@extends('layouts.app')

@section('title', 'Riwayat Penyewaan')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Riwayat Penyewaan</h1>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="text-left px-6 py-3 font-bold">Kode Booking</th>
                    <th class="text-left px-6 py-3 font-bold">Motor</th>
                    <th class="text-left px-6 py-3 font-bold">Tanggal Mulai</th>
                    <th class="text-left px-6 py-3 font-bold">Durasi</th>
                    <th class="text-left px-6 py-3 font-bold">Total Bayar</th>
                    <th class="text-left px-6 py-3 font-bold">Status</th>
                    <th class="text-left px-6 py-3 font-bold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($bookings as $booking)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-bold">{{ $booking->booking_code }}</td>
                    <td class="px-6 py-4">{{ $booking->motor->brand }} {{ $booking->motor->model_name }}</td>
                    <td class="px-6 py-4">{{ $booking->start_at->format('d/m/Y') }}</td>
                    <td class="px-6 py-4">{{ $booking->duration_days }} hari</td>
                    <td class="px-6 py-4 font-bold">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        @if($booking->status === 'pending')
                            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm">Menunggu</span>
                        @elseif($booking->status === 'confirmed')
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">Dikonfirmasi</span>
                        @elseif($booking->status === 'ongoing')
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Berlangsung</span>
                        @elseif($booking->status === 'completed')
                            <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm">Selesai</span>
                        @else
                            <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">Dibatalkan</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('renter.booking-detail', $booking->id) }}" class="text-blue-600 hover:underline text-sm">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-8 text-gray-600">
                        Belum ada riwayat penyewaan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $bookings->links() }}
    </div>
</div>
@endsection
