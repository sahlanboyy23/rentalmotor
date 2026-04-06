@extends('layouts.app')

@section('title', 'Laporan Pemilik')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold">Laporan Pemilik</h1>
        <span class="text-sm text-gray-500">Motor disewakan, pendapatan per motor, dan bagi hasil</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
        <div class="bg-blue-50 border border-blue-100 rounded-lg p-4">
            <p class="text-xs text-gray-600">Total Motor</p>
            <p class="text-2xl font-bold text-blue-700">{{ $summary['total_motors'] }}</p>
        </div>
        <div class="bg-cyan-50 border border-cyan-100 rounded-lg p-4">
            <p class="text-xs text-gray-600">Total Disewakan</p>
            <p class="text-2xl font-bold text-cyan-700">{{ $summary['total_rented'] }}</p>
        </div>
        <div class="bg-green-50 border border-green-100 rounded-lg p-4">
            <p class="text-xs text-gray-600">Total Pendapatan Owner</p>
            <p class="text-xl font-bold text-green-700">Rp {{ number_format($summary['total_owner_income'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-red-50 border border-red-100 rounded-lg p-4">
            <p class="text-xs text-gray-600">Biaya Admin</p>
            <p class="text-xl font-bold text-red-700">Rp {{ number_format($summary['total_admin_fee'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-purple-50 border border-purple-100 rounded-lg p-4">
            <p class="text-xs text-gray-600">Total Bagi Hasil</p>
            <p class="text-xl font-bold text-purple-700">Rp {{ number_format($summary['total_profit_sharing'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-amber-50 border border-amber-100 rounded-lg p-4">
            <p class="text-xs text-gray-600">Bagi Hasil Pending</p>
            <p class="text-xl font-bold text-amber-700">Rp {{ number_format($summary['pending_profit_sharing'], 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto mb-8">
        <div class="px-4 py-3 border-b bg-gray-50">
            <h2 class="font-bold">Pendapatan Per Motor</h2>
        </div>
        <table class="w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="text-left px-4 py-3 text-sm font-bold">Motor</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Plat</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Total Disewa</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Sedang Aktif</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Omzet Motor</th>
                    <th class="text-left px-4 py-3 text-sm font-bold">Pendapatan Owner</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($motorReports as $motor)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm font-bold">{{ $motor->brand }} {{ $motor->model_name }}</td>
                        <td class="px-4 py-3 text-sm">{{ $motor->plate_number }}</td>
                        <td class="px-4 py-3 text-sm">{{ $motor->total_rentals }}</td>
                        <td class="px-4 py-3 text-sm">{{ $motor->active_rentals }}</td>
                        <td class="px-4 py-3 text-sm">Rp {{ number_format((float) ($motor->gross_revenue ?? 0), 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-sm font-bold text-green-700">Rp {{ number_format((float) ($motor->owner_income ?? 0), 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-8 text-gray-600">Belum ada data motor.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
