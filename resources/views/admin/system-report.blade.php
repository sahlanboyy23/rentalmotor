@extends('layouts.app')

@section('title', 'Laporan Sistem Admin')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold">Laporan Sistem</h1>
        <span class="text-sm text-gray-500">Ringkasan armada, pendapatan, dan grafik penyewaan</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">
        <div class="bg-blue-50 border border-blue-100 rounded-lg p-4">
            <p class="text-xs text-gray-600">Motor Terdaftar</p>
            <p class="text-2xl font-bold text-blue-700">{{ $summary['registered_motors'] }}</p>
        </div>
        <div class="bg-cyan-50 border border-cyan-100 rounded-lg p-4">
            <p class="text-xs text-gray-600">Motor Disewa</p>
            <p class="text-2xl font-bold text-cyan-700">{{ $summary['rented_motors'] }}</p>
        </div>
        <div class="bg-green-50 border border-green-100 rounded-lg p-4">
            <p class="text-xs text-gray-600">Owner Share</p>
            <p class="text-xl font-bold text-green-700">Rp {{ number_format($summary['owner_share_total'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-orange-50 border border-orange-100 rounded-lg p-4">
            <p class="text-xs text-gray-600">Admin Share</p>
            <p class="text-xl font-bold text-orange-700">Rp {{ number_format($summary['admin_share_total'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-purple-50 border border-purple-100 rounded-lg p-4">
            <p class="text-xs text-gray-600">Total Pendapatan Lunas</p>
            <p class="text-xl font-bold text-purple-700">Rp {{ number_format($summary['total_paid_income'], 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <h2 class="text-xl font-bold">Grafik Penyewaan per Periode</h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.system-report', ['period' => 'daily']) }}" class="px-3 py-2 rounded-lg text-sm font-semibold {{ $period === 'daily' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700' }}">Harian</a>
                <a href="{{ route('admin.system-report', ['period' => 'weekly']) }}" class="px-3 py-2 rounded-lg text-sm font-semibold {{ $period === 'weekly' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700' }}">Mingguan</a>
                <a href="{{ route('admin.system-report', ['period' => 'monthly']) }}" class="px-3 py-2 rounded-lg text-sm font-semibold {{ $period === 'monthly' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700' }}">Bulanan</a>
            </div>
        </div>

        <div class="h-80">
            <canvas id="rentalChart"></canvas>
        </div>

        <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-3">
            <div class="bg-gray-50 border rounded-lg p-3 text-sm">
                <p class="text-gray-500">Total Titik Data</p>
                <p class="font-bold text-gray-800">{{ count($chartData) }} periode</p>
            </div>
            <div class="bg-gray-50 border rounded-lg p-3 text-sm">
                <p class="text-gray-500">Puncak Booking</p>
                <p class="font-bold text-gray-800">{{ max(array_column($chartData, 'total')) }} booking</p>
            </div>
            <div class="bg-gray-50 border rounded-lg p-3 text-sm">
                <p class="text-gray-500">Total Booking Periode</p>
                <p class="font-bold text-gray-800">{{ array_sum(array_column($chartData, 'total')) }} booking</p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const labels = @json(array_column($chartData, 'label'));
    const totals = @json(array_column($chartData, 'total'));
    const period = @json($period);

    const periodLabelMap = {
        daily: 'Harian',
        weekly: 'Mingguan',
        monthly: 'Bulanan'
    };

    const ctx = document.getElementById('rentalChart');
    if (ctx) {
        new Chart(ctx, {
            type: period === 'daily' ? 'line' : 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: `Booking ${periodLabelMap[period] ?? 'Periode'}`,
                    data: totals,
                    borderColor: '#2563eb',
                    backgroundColor: period === 'daily' ? 'rgba(37, 99, 235, 0.18)' : 'rgba(37, 99, 235, 0.75)',
                    borderWidth: 2,
                    tension: 0.35,
                    fill: period === 'daily',
                    pointRadius: period === 'daily' ? 3 : 0,
                    pointHoverRadius: 5,
                    borderRadius: period === 'daily' ? 0 : 6,
                    maxBarThickness: 36
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        labels: {
                            boxWidth: 14,
                            color: '#334155'
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.parsed.y} booking`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    }
</script>
@endsection
