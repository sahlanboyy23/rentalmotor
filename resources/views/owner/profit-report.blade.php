@extends('layouts.app')

@section('title', 'Laporan Bagi Hasil')

@section('content')
@php
    $adminPercent = config('business.profit_share.admin_percentage', 30);
@endphp
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Laporan Bagi Hasil</h1>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-blue-50 p-4 rounded-lg border-l-4 border-blue-500">
            <p class="text-gray-600 text-sm">Total Penyewaan</p>
            <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($summary['total_rental'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-red-50 p-4 rounded-lg border-l-4 border-red-500">
            <p class="text-gray-600 text-sm">Biaya Admin ({{ $adminPercent }}%)</p>
            <p class="text-2xl font-bold text-red-600">Rp {{ number_format($summary['total_admin_fee'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-green-50 p-4 rounded-lg border-l-4 border-green-500">
            <p class="text-gray-600 text-sm">Total Pendapatan</p>
            <p class="text-2xl font-bold text-green-600">Rp {{ number_format($summary['total_earned'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-purple-50 p-4 rounded-lg border-l-4 border-purple-500">
            <p class="text-gray-600 text-sm">Sudah Dibayar</p>
            <p class="text-2xl font-bold text-purple-600">Rp {{ number_format($summary['total_paid'], 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Pending Payment Alert -->
    @if($summary['total_pending'] > 0)
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-8 text-yellow-900">
        <p class="font-bold">⏳ Menunggu Pembayaran: Rp {{ number_format($summary['total_pending'], 0, ',', '.') }}</p>
        <p class="text-sm">Hubungi admin untuk pencairan dana</p>
    </div>
    @endif

    <!-- Profit Sharing Table -->
    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="text-left px-4 py-3 text-sm font-bold">Tanggal</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Motor</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Penyewa</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Total Sewa</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Biaya Admin ({{ $adminPercent }}%)</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Bagian Anda</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($profitSharings as $profit)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm">{{ $profit->created_at->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-sm font-bold">{{ $profit->motor->brand }} {{ $profit->motor->model_name }}</td>
                    <td class="px-4 py-3 text-sm">{{ $profit->booking->user->name }}</td>
                    <td class="px-4 py-3 text-sm">Rp {{ number_format($profit->total_rental_amount, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-sm text-red-600">- Rp {{ number_format($profit->admin_fee, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-sm font-bold text-green-600">Rp {{ number_format($profit->owner_share, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-sm">
                        @if($profit->status === 'pending')
                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs">⏳ Menunggu</span>
                        @elseif($profit->status === 'paid')
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">✓ Dibayar</span>
                        @else
                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">Dibatalkan</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-8 text-gray-600">
                        Belum ada penyewaan yang menghasilkan bagi hasil
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $profitSharings->links() }}
    </div>
</div>
@endsection
