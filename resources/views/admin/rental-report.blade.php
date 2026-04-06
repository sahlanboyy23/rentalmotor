@extends('layouts.app')

@section('title', 'Laporan Penyewaan')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Laporan Penyewaan</h1>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <form method="GET" action="{{ route('admin.rental-report') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium mb-2">Tanggal Mulai</label>
                <input type="date" name="start_date" class="w-full border rounded-lg px-4 py-2" value="{{ request('start_date') }}">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Tanggal Selesai</label>
                <input type="date" name="end_date" class="w-full border rounded-lg px-4 py-2" value="{{ request('end_date') }}">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Status</label>
                <select name="status" class="w-full border rounded-lg px-4 py-2">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
                    <option value="ongoing" {{ request('status') === 'ongoing' ? 'selected' : '' }}>Berlangsung</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-bold">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Report Summary -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-blue-50 p-4 rounded-lg border-l-4 border-blue-500">
            <p class="text-gray-600 text-sm">Total Penyewaan</p>
            <p class="text-2xl font-bold text-blue-600">{{ $report['total_bookings'] }}</p>
        </div>
        <div class="bg-green-50 p-4 rounded-lg border-l-4 border-green-500">
            <p class="text-gray-600 text-sm">Total Pendapatan</p>
            <p class="text-2xl font-bold text-green-600">Rp {{ number_format($report['total_revenue'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-purple-50 p-4 rounded-lg border-l-4 border-purple-500">
            <p class="text-gray-600 text-sm">Selesai</p>
            <p class="text-2xl font-bold text-purple-600">{{ $report['completed_bookings'] }}</p>
        </div>
        <div class="bg-orange-50 p-4 rounded-lg border-l-4 border-orange-500">
            <p class="text-gray-600 text-sm">Rata-rata Durasi</p>
            <p class="text-2xl font-bold text-orange-600">{{ $report['average_duration'] }} hari</p>
        </div>
    </div>

    <!-- Bookings Table -->
    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="text-left px-4 py-3 text-sm font-bold">Kode</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Penyewa</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Motor</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Paket</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Tanggal</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Durasi</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Total</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($bookings as $booking)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm font-bold">{{ $booking->booking_code }}</td>
                    <td class="px-4 py-3 text-sm">{{ $booking->user->name }}</td>
                    <td class="px-4 py-3 text-sm">{{ $booking->motor->brand }}</td>
                    <td class="px-4 py-3 text-sm">{{ $booking->rentalRate?->package_name ?? '-' }}</td>
                    <td class="px-4 py-3 text-sm">{{ $booking->start_at->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-sm">{{ $booking->duration_days }} hari</td>
                    <td class="px-4 py-3 text-sm font-bold">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-sm">
                        <span class="
                            @if($booking->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($booking->status === 'confirmed') bg-blue-100 text-blue-800
                            @elseif($booking->status === 'ongoing') bg-green-100 text-green-800
                            @elseif($booking->status === 'completed') bg-purple-100 text-purple-800
                            @else bg-red-100 text-red-800
                            @endif
                            px-2 py-1 rounded text-xs
                        ">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-8 text-gray-600">
                        Tidak ada data penyewaan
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
