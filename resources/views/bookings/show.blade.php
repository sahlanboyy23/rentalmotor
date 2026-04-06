@extends('layouts.app')

@section('title', 'Detail Booking')

@section('content')
    <section class="page-head">
        <div>
            <h1>Detail Booking {{ $booking->booking_code }}</h1>
            <p>{{ $booking->customer_name }} - {{ $booking->motor->brand }} {{ $booking->motor->model_name }}</p>
        </div>
        <a class="btn btn-ghost" href="{{ route('bookings.index') }}">Kembali</a>
    </section>

    <section class="panel" style="margin-bottom:1rem;">
        <div class="grid" style="grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .8rem;">
            <div><strong>Periode</strong><p>{{ $booking->start_at->format('d M Y H:i') }} - {{ $booking->end_at->format('d M Y H:i') }}</p></div>
            <div><strong>Status</strong><p><span class="badge {{ $booking->status }}">{{ strtoupper($booking->status) }}</span></p></div>
            <div><strong>Total</strong><p>Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</p></div>
        </div>
    </section>

    <section class="panel" style="margin-bottom:1rem;">
        <h3 style="margin-bottom:.8rem;">Update Status Booking</h3>
        <form method="POST" action="{{ route('bookings.update', $booking) }}" class="actions">
            @csrf
            @method('PUT')
            <select name="status" style="max-width:220px;">
                @foreach(['pending','confirmed','ongoing','completed','cancelled'] as $status)
                    <option value="{{ $status }}" @selected($booking->status === $status)>{{ strtoupper($status) }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary">Update Status</button>
        </form>
    </section>

    <section class="panel">
        <h3 style="margin-bottom:.8rem;">Catat Pembayaran</h3>
        <form method="POST" action="{{ route('payments.store') }}" class="form-grid">
            @csrf
            <input type="hidden" name="booking_id" value="{{ $booking->id }}">
            <div class="field">
                <label>Metode</label>
                <select name="payment_method" required>
                    <option value="cash">Cash</option>
                    <option value="transfer">Transfer</option>
                    <option value="qris">QRIS</option>
                </select>
            </div>
            <div class="field"><label>Jumlah</label><input type="number" step="0.01" name="amount" required></div>
            <div class="field">
                <label>Status</label>
                <select name="status" required>
                    <option value="paid">Paid</option>
                    <option value="partial">Partial</option>
                    <option value="unpaid">Unpaid</option>
                </select>
            </div>
            <div class="field"><label>Ref No</label><input name="reference_no"></div>
            <div class="field full"><label>Catatan</label><textarea name="notes" rows="2"></textarea></div>
            <div class="field full"><button class="btn btn-primary">Simpan Pembayaran</button></div>
        </form>

        <h3 style="margin:1rem 0 .6rem;">Riwayat Pembayaran</h3>
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Metode</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Ref</th>
                </tr>
            </thead>
            <tbody>
                @forelse($booking->payments as $pay)
                    <tr>
                        <td>{{ optional($pay->paid_at)->format('d M Y H:i') }}</td>
                        <td>{{ strtoupper($pay->payment_method) }}</td>
                        <td>Rp {{ number_format($pay->amount, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $pay->status }}">{{ strtoupper($pay->status) }}</span></td>
                        <td>{{ $pay->reference_no ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada pembayaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection