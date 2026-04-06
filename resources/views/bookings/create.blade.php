@extends('layouts.app')

@section('title', 'Buat Booking')

@section('content')
    <section class="page-head">
        <div>
            <h1>Booking Baru</h1>
            <p>Isi data penyewa dan pilih motor.</p>
        </div>
    </section>

    <section class="panel">
        <form method="POST" action="{{ route('bookings.store') }}" class="form-grid">
            @csrf
            <div class="field"><label>Nama Penyewa</label><input name="customer_name" value="{{ old('customer_name') }}" required></div>
            <div class="field"><label>No HP</label><input name="customer_phone" value="{{ old('customer_phone') }}" required></div>
            <div class="field"><label>No KTP/SIM</label><input name="customer_id_number" value="{{ old('customer_id_number') }}" required></div>
            <div class="field">
                <label>Motor</label>
                <select name="motor_id" required>
                    <option value="">Pilih motor</option>
                    @foreach($motors as $motor)
                        <option value="{{ $motor->id }}">{{ $motor->brand }} {{ $motor->model_name }} - {{ $motor->plate_number }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label>Paket (Opsional)</label>
                <select name="rental_rate_id">
                    <option value="">Tanpa paket</option>
                    @foreach($rates as $rate)
                        <option value="{{ $rate->id }}">{{ $rate->package_name }} ({{ $rate->duration_days }} hari) - Rp {{ number_format($rate->price, 0, ',', '.') }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field"><label>Mulai Sewa</label><input type="datetime-local" name="start_at" value="{{ old('start_at') }}" required></div>
            <div class="field"><label>Selesai Sewa</label><input type="datetime-local" name="end_at" value="{{ old('end_at') }}" required></div>
            <div class="field full"><label>Catatan</label><textarea name="notes" rows="3">{{ old('notes') }}</textarea></div>
            <div class="field full actions">
                <button class="btn btn-primary">Simpan Booking</button>
                <a href="{{ route('bookings.index') }}" class="btn btn-ghost">Kembali</a>
            </div>
        </form>
    </section>
@endsection