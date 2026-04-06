@extends('layouts.app')

@section('title', 'Kelola Pembayaran & Bagi Hasil')

@section('content')
@php
    $adminPercent = $shareConfig['admin_percentage'] ?? config('business.profit_share.admin_percentage', 30);
@endphp
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Kelola Pembayaran & Bagi Hasil</h1>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-blue-50 p-4 rounded-lg border-l-4 border-blue-500">
            <p class="text-gray-600 text-sm">Total Pembayaran</p>
            <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($stats['total_payment'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-yellow-50 p-4 rounded-lg border-l-4 border-yellow-500">
            <p class="text-gray-600 text-sm">Pembayaran Pending</p>
            <p class="text-2xl font-bold text-yellow-600">Rp {{ number_format($stats['pending_payment'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-green-50 p-4 rounded-lg border-l-4 border-green-500">
            <p class="text-gray-600 text-sm">Total Diterima Pemilik</p>
            <p class="text-2xl font-bold text-green-600">Rp {{ number_format($stats['total_owner_earned'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-red-50 p-4 rounded-lg border-l-4 border-red-500">
            <p class="text-gray-600 text-sm">Pembayaran ke Pemilik Pending</p>
            <p class="text-2xl font-bold text-red-600">Rp {{ number_format($stats['pending_owner_payment'], 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Tabs -->
    <div class="mb-8 flex gap-4 border-b">
        <button type="button" class="px-4 py-2 font-bold text-blue-600 border-b-2 border-blue-600" onclick="showTab('payments')">
            💳 Pembayaran Penyewaan
        </button>
        <button type="button" class="px-4 py-2 font-bold text-gray-600 border-b-2 border-transparent hover:border-gray-300" onclick="showTab('profits')">
            📊 Bagi Hasil Pemilik
        </button>
    </div>

    <!-- Payments Tab -->
    <div id="payments-tab" class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="text-left px-4 py-3 text-sm font-bold">Tanggal</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Kode Booking</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Penyewa</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Motor</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Jumlah</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Metode</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Status</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($payments as $payment)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm">{{ $payment->created_at->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-sm font-bold">{{ $payment->booking->booking_code }}</td>
                    <td class="px-4 py-3 text-sm">{{ $payment->booking->user->name }}</td>
                    <td class="px-4 py-3 text-sm">{{ $payment->booking->motor->brand }}</td>
                    <td class="px-4 py-3 text-sm font-bold">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-sm">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                    <td class="px-4 py-3 text-sm">
                        @if(in_array($payment->status, ['unpaid', 'partial', 'pending']))
                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs">⏳ Pending</span>
                        @else
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">✓ Lunas</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-sm">
                        @if(in_array($payment->status, ['unpaid', 'partial', 'pending']))
                        <form method="POST" action="{{ route('admin.confirm-payment', $payment->id) }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="text-green-600 hover:underline text-xs">Konfirmasi</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-8 text-gray-600">
                        Belum ada pembayaran
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Profits Tab -->
    <div id="profits-tab" style="display: none;" class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="text-left px-4 py-3 text-sm font-bold">Tanggal</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Pemilik</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Motor</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Total Rental</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Biaya Admin ({{ $adminPercent }}%)</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Bagian Pemilik</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Status</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($profitSharings as $profit)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm">{{ $profit->created_at->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-sm font-bold">{{ $profit->owner?->name ?? 'Belum terhubung' }}</td>
                    <td class="px-4 py-3 text-sm">{{ $profit->motor->brand }} {{ $profit->motor->model_name }}</td>
                    <td class="px-4 py-3 text-sm">Rp {{ number_format($profit->total_rental_amount, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-sm text-red-600">Rp {{ number_format($profit->admin_fee, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-sm font-bold text-green-600">Rp {{ number_format($profit->owner_share, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-sm">
                        @if($profit->status === 'pending')
                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs">⏳ Pending</span>
                        @elseif($profit->status === 'paid')
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">✓ Dibayar</span>
                        @else
                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">Dibatalkan</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-sm">
                        @if($profit->status === 'pending')
                        <button type="button" class="text-green-600 hover:underline text-xs" onclick="showPayModal({{ $profit->id }})">
                            Bayar
                        </button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-8 text-gray-600">
                        Belum ada bagi hasil
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{-- {{ $payments->links() }} --}}
    </div>
</div>

<!-- Payment Modal -->
<div id="payModal" style="display: none;" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-md">
        <h3 class="text-lg font-bold mb-4">Bayar Pemilik Motor</h3>
        <form id="payForm" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Tanggal Transfer</label>
                <input type="date" name="transfer_date" class="w-full border rounded-lg px-4 py-2" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Nomor Referensi</label>
                <input type="text" name="reference_no" class="w-full border rounded-lg px-4 py-2" placeholder="Nomor transfer bank" required>
            </div>
            <div class="flex gap-2">
                <button type="button" class="flex-1 border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50" onclick="closePayModal()">
                    Batal
                </button>
                <button type="submit" class="flex-1 bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 font-bold">
                    Bayar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showTab(tab) {
    document.getElementById('payments-tab').style.display = tab === 'payments' ? 'block' : 'none';
    document.getElementById('profits-tab').style.display = tab === 'profits' ? 'block' : 'none';
}

function showPayModal(profitId) {
    const form = document.getElementById('payForm');
    form.action = `/admin/profit/${profitId}/pay`;
    document.getElementById('payModal').style.display = 'flex';
}

function closePayModal() {
    document.getElementById('payModal').style.display = 'none';
}
</script>
@endsection
