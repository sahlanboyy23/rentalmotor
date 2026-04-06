@extends('layouts.app')

@section('title', 'Dashboard Sewa Motor')

@section('content')
    <section class="page-head">
        <div>
            <h1>Dashboard Operasional</h1>
            <p>Monitoring stok, transaksi booking, dan pemasukan harian.</p>
        </div>
        <a href="{{ route('bookings.create') }}" class="btn btn-primary">+ Booking Baru</a>
    </section>

    <section class="grid cols-4">
        <article class="stat-card">
            <div class="stat-title">Total Motor</div>
            <div class="stat-value">{{ $stats['motors_total'] }}</div>
        </article>
        <article class="stat-card">
            <div class="stat-title">Motor Tersedia</div>
            <div class="stat-value">{{ $stats['motors_available'] }}</div>
        </article>
        <article class="stat-card">
            <div class="stat-title">Booking Aktif</div>
            <div class="stat-value">{{ $stats['bookings_active'] }}</div>
        </article>
        <article class="stat-card">
            <div class="stat-title">Pendapatan Lunas</div>
            <div class="stat-value">Rp {{ number_format($stats['revenue_paid'], 0, ',', '.') }}</div>
        </article>
    </section>

    <section class="panel" style="margin-top: 1rem; animation: rise .6s ease .1s both;">
        <div class="page-head" style="margin-top: .1rem; margin-bottom: .7rem;">
            <h2>Booking Terbaru</h2>
            <a href="{{ route('bookings.index') }}" class="btn btn-ghost">Lihat Semua</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Motor</th>
                    <th>Durasi</th>
                    <th>Status</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($latestBookings as $item)
                    <tr>
                        <td>{{ $item->booking_code }}</td>
                        <td>
                            <strong>{{ $item->customer_name }}</strong><br>
                            <small>{{ $item->customer_phone }}</small>
                        </td>
                        <td>{{ $item->motor->brand }} {{ $item->motor->model_name }}</td>
                        <td>{{ $item->duration_days }} hari</td>
                        <td><span class="badge {{ $item->status }}">{{ strtoupper($item->status) }}</span></td>
                        <td>Rp {{ number_format($item->total_amount, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Belum ada booking.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection