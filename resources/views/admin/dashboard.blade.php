@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<section class="space-y-6">
    <div class="relative overflow-hidden rounded-3xl border border-slate-200 bg-gradient-to-br from-white via-sky-50 to-indigo-50 p-6 shadow-sm">
        <div class="pointer-events-none absolute -right-14 -top-14 h-48 w-48 rounded-full bg-blue-300/20"></div>
        <div class="pointer-events-none absolute -bottom-16 -left-10 h-40 w-40 rounded-full bg-cyan-200/20"></div>
        <div class="relative flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm text-slate-500">{{ now()->format('l, d F Y') }}</p>
                <h2 class="mt-1 text-4xl font-bold text-blue-900">Selamat Datang, Admin</h2>
                <p class="mt-2 text-lg text-slate-600">Kelola data rental motor lebih cepat dengan tampilan dashboard yang rapi.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.booking-management') }}" class="rounded-xl bg-blue-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-800">Kelola Booking</a>
                <a href="{{ route('admin.motor-verification') }}" class="rounded-xl border border-emerald-300 bg-white px-4 py-2 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-50">Verifikasi Motor</a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-2xl border border-blue-200 bg-white p-5 shadow-sm">
            <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-xl font-bold text-blue-800">U</span>
            <p class="mt-4 text-base font-semibold text-slate-500">Total User</p>
            <p class="mt-1 text-5xl font-extrabold text-blue-900">{{ $stats['total_users'] }}</p>
            <p class="mt-3 text-sm text-slate-600">Penyewa {{ $stats['total_renters'] }} | Pemilik {{ $stats['total_owners'] }}</p>
        </article>

        <article class="rounded-2xl border border-indigo-200 bg-white p-5 shadow-sm">
            <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-100 text-xl font-bold text-indigo-800">M</span>
            <p class="mt-4 text-base font-semibold text-slate-500">Total Motor</p>
            <p class="mt-1 text-5xl font-extrabold text-indigo-900">{{ $stats['total_motors'] }}</p>
            <p class="mt-3 text-sm text-slate-600">Verified {{ $stats['motors_verified'] }} | Pending {{ $stats['motors_pending'] }} | Rejected {{ $stats['motors_rejected'] }}</p>
        </article>

        <article class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-sm">
            <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-xl font-bold text-emerald-800">B</span>
            <p class="mt-4 text-base font-semibold text-slate-500">Total Booking</p>
            <p class="mt-1 text-5xl font-extrabold text-emerald-900">{{ $stats['total_bookings'] }}</p>
            <p class="mt-3 text-sm text-slate-600">Pending {{ $stats['bookings_pending'] }} | Confirmed {{ $stats['bookings_confirmed'] }} | Ongoing {{ $stats['bookings_ongoing'] }}</p>
        </article>

        <article class="rounded-2xl border border-amber-200 bg-white p-5 shadow-sm">
            <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-amber-100 text-xl font-bold text-amber-800">R</span>
            <p class="mt-4 text-base font-semibold text-slate-500">Pendapatan</p>
            <p class="mt-1 text-3xl font-extrabold text-amber-900">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
            <p class="mt-3 inline-flex items-center rounded-md bg-amber-50 px-2 py-1 text-sm font-semibold text-amber-800">{{ $stats['paid_transactions'] }} transaksi paid</p>
        </article>
    </div>

    <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">
        <section class="rounded-2xl border border-cyan-200 bg-white p-5 shadow-sm">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold text-cyan-900">Aktivitas Verifikasi</h3>
                    <p class="text-sm text-slate-500">{{ $pendingMotors->count() }} motor menunggu verifikasi</p>
                </div>
                <a href="{{ route('admin.motor-verification') }}" class="rounded-lg bg-cyan-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-cyan-800">Lihat Semua</a>
            </div>
            <div class="space-y-3">
                @forelse($pendingMotors as $motor)
                    <div class="rounded-xl border border-cyan-100 bg-cyan-50/40 p-4">
                        <p class="font-bold text-cyan-900">{{ $motor->brand }} {{ $motor->model_name }}</p>
                        <p class="text-sm text-slate-600">Pemilik: {{ $motor->owner?->name ?? 'Belum terhubung' }}</p>
                        <p class="text-sm text-slate-600">{{ $motor->plate_number }} | {{ $motor->engine_cc }} cc</p>
                    </div>
                @empty
                    <div class="rounded-xl border border-dashed border-cyan-200 bg-cyan-50 p-5 text-sm text-cyan-700">Tidak ada motor pending verifikasi.</div>
                @endforelse
            </div>
        </section>

        <section class="rounded-2xl border border-indigo-200 bg-white p-5 shadow-sm">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold text-indigo-900">Pemesanan Terbaru</h3>
                    <p class="text-sm text-slate-500">{{ $pendingBookings->count() }} booking perlu konfirmasi</p>
                </div>
                <a href="{{ route('admin.booking-management') }}" class="rounded-lg bg-indigo-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-800">Kelola</a>
            </div>
            <div class="space-y-3">
                @forelse($pendingBookings as $booking)
                    <div class="rounded-xl border border-indigo-100 bg-indigo-50/40 p-4">
                        <p class="font-bold text-indigo-900">{{ $booking->booking_code }}</p>
                        <p class="text-sm text-slate-600">Penyewa: {{ $booking->user->name }}</p>
                        <p class="text-sm text-slate-600">Motor: {{ $booking->motor->brand }} {{ $booking->motor->model_name }}</p>
                        <p class="mt-2 text-sm font-semibold text-indigo-900">Total: Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</p>
                    </div>
                @empty
                    <div class="rounded-xl border border-dashed border-indigo-200 bg-indigo-50 p-5 text-sm text-indigo-700">Tidak ada pemesanan pending.</div>
                @endforelse
            </div>
        </section>
    </div>

    <div class="grid grid-cols-1 gap-4 2xl:grid-cols-3">
        <section class="rounded-2xl border border-blue-200 bg-white p-5 shadow-sm 2xl:col-span-2">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-2xl font-bold text-blue-900">Tren Booking dan Pendapatan</h3>
                <span class="rounded-md bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-700">14 hari terakhir</span>
            </div>
            <div class="h-80">
                <canvas id="adminTrendChart"></canvas>
            </div>
        </section>

        <section class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-sm">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-2xl font-bold text-emerald-900">Status Booking</h3>
            </div>
            <div class="h-80">
                <canvas id="bookingStatusChart"></canvas>
            </div>
        </section>
    </div>

    <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4">
            <h3 class="text-2xl font-bold text-slate-900">Pembayaran Terbaru</h3>
            <p class="text-sm text-slate-500">10 transaksi paid terakhir</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[660px]">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs uppercase tracking-wide text-slate-500">Tanggal</th>
                        <th class="px-5 py-3 text-left text-xs uppercase tracking-wide text-slate-500">Penyewa</th>
                        <th class="px-5 py-3 text-left text-xs uppercase tracking-wide text-slate-500">Motor</th>
                        <th class="px-5 py-3 text-left text-xs uppercase tracking-wide text-slate-500">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentPayments as $payment)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3 text-sm text-slate-700">{{ $payment->paid_at?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td class="px-5 py-3 text-sm text-slate-700">{{ $payment->booking->user->name }}</td>
                            <td class="px-5 py-3 text-sm text-slate-700">{{ $payment->booking->motor->brand }}</td>
                            <td class="px-5 py-3 text-sm font-bold text-indigo-900">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-6 text-center text-sm text-slate-500">Belum ada pembayaran terbaru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const trendLabels = @json($dashboardCharts['labels']);
    const trendBookings = @json($dashboardCharts['booking_totals']);
    const trendRevenue = @json($dashboardCharts['revenue_totals']);

    const bookingStatusLabels = @json($dashboardCharts['status_labels']);
    const bookingStatusTotals = @json($dashboardCharts['status_totals']);

    const trendChartCanvas = document.getElementById('adminTrendChart');
    if (trendChartCanvas) {
        new Chart(trendChartCanvas, {
            type: 'line',
            data: {
                labels: trendLabels,
                datasets: [
                    {
                        label: 'Total Booking',
                        data: trendBookings,
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.15)',
                        yAxisID: 'y',
                        fill: true,
                        tension: 0.35,
                        pointRadius: 3,
                    },
                    {
                        label: 'Pendapatan (Rp)',
                        data: trendRevenue,
                        borderColor: '#059669',
                        backgroundColor: 'rgba(5, 150, 105, 0.12)',
                        yAxisID: 'y1',
                        fill: false,
                        tension: 0.35,
                        pointRadius: 2,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        labels: {
                            color: '#334155'
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: '#2563eb'
                        },
                        grid: {
                            color: 'rgba(148, 163, 184, 0.2)'
                        }
                    },
                    y1: {
                        beginAtZero: true,
                        position: 'right',
                        grid: {
                            drawOnChartArea: false,
                        },
                        ticks: {
                            color: '#047857',
                            callback: function(value) {
                                return 'Rp ' + Number(value).toLocaleString('id-ID');
                            }
                        }
                    },
                    x: {
                        ticks: {
                            color: '#475569'
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    const statusChartCanvas = document.getElementById('bookingStatusChart');
    if (statusChartCanvas) {
        new Chart(statusChartCanvas, {
            type: 'doughnut',
            data: {
                labels: bookingStatusLabels,
                datasets: [{
                    data: bookingStatusTotals,
                    backgroundColor: ['#2563eb', '#4f46e5', '#059669', '#f59e0b', '#ef4444'],
                    borderColor: '#ffffff',
                    borderWidth: 2,
                    hoverOffset: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#334155',
                            boxWidth: 12,
                        }
                    }
                },
                cutout: '62%'
            }
        });
    }
</script>
@endsection
