@extends('layouts.app')

@section('title', 'Status Penyewaan Motor')

@section('content')
<div class="container mx-auto px-4 py-8">
    <a href="{{ route('owner.motors-list') }}" class="text-blue-600 hover:underline mb-4 inline-block">← Kembali</a>

    <h1 class="text-3xl font-bold mb-2">Status Penyewaan Motor</h1>
    <p class="text-gray-600 mb-6">{{ $motor->brand }} {{ $motor->model_name }} ({{ $motor->plate_number }})</p>

    <!-- Motor Status Overview -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <p class="text-gray-600 text-sm">Current Status</p>
                <p class="font-bold text-lg">
                    @if($motor->status === 'available')
                        <span class="text-green-600">✓ Tersedia</span>
                    @elseif($motor->status === 'rented')
                        <span class="text-blue-600">⟳ Disewa</span>
                    @else
                        <span class="text-red-600">🔧 Perawatan</span>
                    @endif
                </p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Pemesanan Aktif</p>
                <p class="font-bold text-lg">{{ $bookings->filter(fn($b) => in_array($b->status, ['confirmed', 'ongoing']))->count() }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Total Penyewaan</p>
                <p class="font-bold text-lg">{{ $bookings->count() }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Paket Sewa Aktif</p>
                <p class="font-bold text-lg">{{ $motor->rentalRates->where('is_active', true)->count() }}</p>
            </div>
        </div>
    </div>

    <!-- Rental Rates -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h3 class="text-xl font-bold mb-4">Paket Sewa</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @forelse($motor->rentalRates as $rate)
            <div class="border rounded-lg p-4 {{ !$rate->is_active ? 'opacity-50 bg-gray-50' : '' }}">
                <p class="font-bold capitalize">{{ $rate->package_name }}</p>
                <p class="text-sm text-gray-600">{{ $rate->duration_days }} hari</p>
                <p class="text-xl font-bold text-green-600 mt-2">Rp {{ number_format($rate->price, 0, ',', '.') }}</p>
                @if(!$rate->is_active)
                <p class="text-xs text-red-600 mt-2">⚠️ Belum Aktif</p>
                @endif
            </div>
            @empty
            <p class="text-gray-600 text-sm">Belum ada paket sewa yang diatur</p>
            @endforelse
        </div>
    </div>

    <!-- Update Status Form -->
    @if(in_array($motor->status, ['available', 'maintenance']))
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h3 class="text-xl font-bold mb-4">Update Status Motor</h3>
        <form method="POST" action="{{ route('owner.update-motor-status', $motor->id) }}">
            @csrf
            <div class="flex items-end gap-4">
                <div class="flex-1">
                    <label class="block text-sm font-medium mb-2">Status</label>
                    <select name="status" class="w-full border rounded-lg px-4 py-2">
                        <option value="available" {{ $motor->status === 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="maintenance" {{ $motor->status === 'maintenance' ? 'selected' : '' }}>Perawatan</option>
                    </select>
                </div>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    Update
                </button>
            </div>
        </form>
    </div>
    @endif

    <!-- Bookings List -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="bg-gray-100 p-4 border-b">
            <h3 class="font-bold">Daftar Penyewaan</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="text-left px-4 py-3 text-sm font-bold">Kode Booking</th>
                        <th class="text-left px-4 py-3 text-sm font-bold">Penyewa</th>
                        <th class="text-left px-4 py-3 text-sm font-bold">Periode</th>
                        <th class="text-left px-4 py-3 text-sm font-bold">Paket</th>
                        <th class="text-left px-4 py-3 text-sm font-bold">Total Bayar</th>
                        <th class="text-left px-4 py-3 text-sm font-bold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($bookings as $booking)
                    @php
                        $isReturnDue = in_array($booking->status, ['confirmed', 'ongoing'], true) && $booking->end_at->isPast();
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm font-bold">{{ $booking->booking_code }}</td>
                        <td class="px-4 py-3 text-sm">{{ $booking->user->name }}</td>
                        <td class="px-4 py-3 text-sm">
                            {{ $booking->start_at->format('d/m') }} - {{ $booking->end_at->format('d/m/Y') }}
                        </td>
                        <td class="px-4 py-3 text-sm">{{ $booking->rentalRate->package_name }}</td>
                        <td class="px-4 py-3 text-sm font-bold">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-sm">
                            @if($booking->status === 'pending')
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs">Pending</span>
                            @elseif($isReturnDue)
                                <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded text-xs">Menunggu Pengembalian</span>
                            @elseif($booking->status === 'confirmed')
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">Dikonfirmasi</span>
                            @elseif($booking->status === 'ongoing')
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">Berlangsung</span>
                            @elseif($booking->status === 'completed')
                                <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-xs">Selesai</span>
                            @else
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">Dibatalkan</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-8 text-gray-600">
                            Belum ada penyewaan untuk motor ini
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $bookings->links() }}
    </div>
</div>
@endsection
