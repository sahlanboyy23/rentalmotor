@extends('layouts.app')

@section('title', 'Data Pembayaran')

@section('content')
    <section class="page-head">
        <div>
            <h1>Data Pembayaran</h1>
            <p>Semua transaksi pembayaran booking.</p>
        </div>
    </section>

    <section class="panel">
        <table>
            <thead>
                <tr>
                    <th>Booking</th>
                    <th>Tanggal</th>
                    <th>Metode</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Ref</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                    <tr>
                        <td>{{ $payment->booking->booking_code ?? '-' }}</td>
                        <td>{{ optional($payment->paid_at)->format('d M Y H:i') }}</td>
                        <td>{{ strtoupper($payment->payment_method) }}</td>
                        <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $payment->status }}">{{ strtoupper($payment->status) }}</span></td>
                        <td>{{ $payment->reference_no ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6">Belum ada data pembayaran.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top: .8rem;">{{ $payments->links() }}</div>
    </section>
@endsection