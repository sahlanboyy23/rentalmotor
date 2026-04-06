@extends('layouts.app')

@section('title', 'Daftar Booking')

@section('content')
    <section class="page-head">
        <div>
            <h1>Daftar Booking</h1>
            <p>Kontrol status penyewaan secara real-time.</p>
        </div>
        <a href="{{ route('bookings.create') }}" class="btn btn-primary">+ Booking Baru</a>
    </section>

    <section class="panel">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Motor</th>
                    <th>Periode</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $item)
                    <tr>
                        <td>{{ $item->booking_code }}</td>
                        <td>
                            <strong>{{ $item->customer_name }}</strong><br>
                            <small>{{ $item->customer_phone }}</small>
                        </td>
                        <td>{{ $item->motor->brand }} {{ $item->motor->model_name }}</td>
                        <td>{{ $item->start_at->format('d M Y H:i') }} - {{ $item->end_at->format('d M Y H:i') }}</td>
                        <td>Rp {{ number_format($item->total_amount, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $item->status }}">{{ strtoupper($item->status) }}</span></td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-ghost" href="{{ route('bookings.show', $item) }}">Detail</a>
                                <form method="POST" action="{{ route('bookings.destroy', $item) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger" onclick="return confirm('Hapus booking ini?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">Belum ada booking.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top:.8rem;">{{ $bookings->links() }}</div>
    </section>
@endsection