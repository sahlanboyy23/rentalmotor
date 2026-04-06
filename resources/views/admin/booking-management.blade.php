@extends('layouts.app')

@section('title', 'Kelola Pemesanan')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Kelola Pemesanan</h1>

    <!-- Statistics -->
    <div class="grid grid-cols-2 md:grid-cols-6 gap-3 mb-6">
        <div class="bg-blue-50 p-4 rounded-lg">
            <p class="text-gray-600 text-xs">Total</p>
            <p class="text-2xl font-bold text-blue-600">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-yellow-50 p-4 rounded-lg">
            <p class="text-gray-600 text-xs">Pending</p>
            <p class="text-2xl font-bold text-yellow-600">{{ $stats['pending'] }}</p>
        </div>
        <div class="bg-blue-100 p-4 rounded-lg">
            <p class="text-gray-600 text-xs">Dikonfirmasi</p>
            <p class="text-2xl font-bold text-blue-700">{{ $stats['confirmed'] }}</p>
        </div>
        <div class="bg-green-50 p-4 rounded-lg">
            <p class="text-gray-600 text-xs">Berlangsung</p>
            <p class="text-2xl font-bold text-green-600">{{ $stats['ongoing'] }}</p>
        </div>
        <div class="bg-orange-50 p-4 rounded-lg">
            <p class="text-gray-600 text-xs">Siap Dikembalikan</p>
            <p class="text-2xl font-bold text-orange-600">{{ $stats['ready_for_return'] }}</p>
        </div>
        <div class="bg-purple-50 p-4 rounded-lg">
            <p class="text-gray-600 text-xs">Selesai</p>
            <p class="text-2xl font-bold text-purple-600">{{ $stats['completed'] }}</p>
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
                    <th class="text-left px-4 py-3 text-sm font-bold">Tanggal</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Total</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Status</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Aksi</th>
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
                    <td class="px-4 py-3 text-sm">{{ $booking->motor->brand }} {{ $booking->motor->model_name }}</td>
                    <td class="px-4 py-3 text-sm">{{ $booking->start_at->format('d/m/Y') }} - {{ $booking->end_at->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-sm font-bold">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-sm">
                        @if($booking->status === 'pending')
                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs">Pending</span>
                        @elseif($booking->status === 'confirmed')
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">Dikonfirmasi</span>
                        @elseif($booking->status === 'ongoing')
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">Berlangsung</span>
                        @elseif($booking->status === 'completed')
                            <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-xs">Selesai</span>
                        @else
                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">Dibatalkan</span>
                        @endif

                        @if($isReturnDue)
                            <p class="mt-1 text-xs font-semibold text-orange-600">Menunggu konfirmasi pengembalian</p>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-sm space-y-1">
                        @if($booking->status === 'pending')
                        <form method="POST" action="{{ route('admin.confirm-booking', $booking->id) }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="text-green-600 hover:underline text-xs">✓ Konfirmasi</button>
                        </form>
                        @endif

                        @if($isReturnDue)
                        <form method="POST" action="{{ route('admin.confirm-return', $booking->id) }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="text-blue-700 hover:underline text-xs">↺ Konfirmasi Pengembalian</button>
                        </form>
                        @endif
                        
                        @if(in_array($booking->status, ['pending', 'confirmed', 'ongoing']))
                        <button type="button" class="text-red-600 hover:underline text-xs" onclick="showCancelModal({{ $booking->id }})">
                            ✗ Batalkan
                        </button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-8 text-gray-600">
                        Belum ada pemesanan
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

<!-- Cancel Modal -->
<div id="cancelModal" style="display: none;" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-md">
        <h3 class="text-lg font-bold mb-4">Batalkan Pemesanan</h3>
        <form id="cancelForm" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Alasan Pembatalan</label>
                <textarea name="reason" class="w-full border rounded-lg px-4 py-2" rows="4" required></textarea>
            </div>
            <div class="flex gap-2">
                <button type="button" class="flex-1 border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50" onclick="closeCancelModal()">
                    Batal
                </button>
                <button type="submit" class="flex-1 bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 font-bold">
                    Batalkan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showCancelModal(bookingId) {
    const form = document.getElementById('cancelForm');
    form.action = `/admin/bookings/${bookingId}/cancel`;
    document.getElementById('cancelModal').style.display = 'flex';
}

function closeCancelModal() {
    document.getElementById('cancelModal').style.display = 'none';
}
</script>
@endsection
