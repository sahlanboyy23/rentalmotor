@extends('layouts.app')

@section('title', 'Laporan Pendapatan')

@section('content')
@php
    $adminPercent = $shareConfig['admin_percentage'] ?? config('business.profit_share.admin_percentage', 30);
    $ownerPercent = $shareConfig['owner_percentage'] ?? config('business.profit_share.owner_percentage', 70);
@endphp
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Laporan Pendapatan Sistem</h1>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <form method="GET" action="{{ route('admin.income-report') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium mb-2">Tanggal Mulai</label>
                <input type="date" name="start_date" class="w-full border rounded-lg px-4 py-2" value="{{ request('start_date') }}">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Tanggal Selesai</label>
                <input type="date" name="end_date" class="w-full border rounded-lg px-4 py-2" value="{{ request('end_date') }}">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-bold">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Income Summary -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-blue-50 p-4 rounded-lg border-l-4 border-blue-500">
            <p class="text-gray-600 text-sm">Total Pendapatan</p>
            <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($report['total_income'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-red-50 p-4 rounded-lg border-l-4 border-red-500">
            <p class="text-gray-600 text-sm">Biaya Admin ({{ $adminPercent }}%)</p>
            <p class="text-2xl font-bold text-red-600">Rp {{ number_format($report['total_admin_fee'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-green-50 p-4 rounded-lg border-l-4 border-green-500">
            <p class="text-gray-600 text-sm">Bagian Pemilik ({{ $ownerPercent }}%)</p>
            <p class="text-2xl font-bold text-green-600">Rp {{ number_format($report['total_owner_share'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-yellow-50 p-4 rounded-lg border-l-4 border-yellow-500">
            <p class="text-gray-600 text-sm">Belum Dibayar ke Pemilik</p>
            <p class="text-2xl font-bold text-yellow-600">Rp {{ number_format($report['pending_owner_payment'], 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Payments Detail -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Payments from Renters -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-100 p-4 border-b">
                <h3 class="font-bold">💳 Pembayaran dari Penyewa</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="text-left px-4 py-2">Tanggal</th>
                            <th class="text-left px-4 py-2">Motor</th>
                            <th class="text-right px-4 py-2">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($payments->take(10) as $payment)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2">{{ $payment->paid_at?->format('d/m') ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $payment->booking->motor->brand }}</td>
                            <td class="px-4 py-2 text-right font-bold">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-gray-500">Belum ada pembayaran</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Financial Breakdown -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="font-bold text-lg mb-6">📊 Ringkasan Finansial</h3>
            
            <div class="space-y-4">
                <div class="flex justify-between items-center pb-3 border-b">
                    <span class="text-gray-700">Total Pendapatan Sistem</span>
                    <span class="font-bold text-lg text-blue-600">Rp {{ number_format($report['total_income'], 0, ',', '.') }}</span>
                </div>
                
                <div class="bg-red-50 p-4 rounded">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-gray-700">Biaya Admin ({{ $adminPercent }}%)</span>
                        <span class="font-bold text-red-600">Rp {{ number_format($report['total_admin_fee'], 0, ',', '.') }}</span>
                    </div>
                    <p class="text-xs text-gray-600">Komisi admin untuk pengelolaan system</p>
                </div>

                <div class="bg-green-50 p-4 rounded">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-gray-700">Bagian Pemilik ({{ $ownerPercent }}%)</span>
                        <span class="font-bold text-green-600">Rp {{ number_format($report['total_owner_share'], 0, ',', '.') }}</span>
                    </div>
                    <p class="text-xs text-gray-600">Dibayarkan ke pemilik motor</p>
                </div>

                <div class="bg-yellow-50 p-4 rounded">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-700">Belum Dibayar</span>
                        <span class="font-bold text-yellow-600">Rp {{ number_format($report['pending_owner_payment'], 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
