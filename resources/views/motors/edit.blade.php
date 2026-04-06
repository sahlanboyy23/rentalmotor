@extends('layouts.app')

@section('title', 'Edit Motor')

@section('content')
    <section class="page-head">
        <div>
            <h1>Edit Motor</h1>
            <p>Perbarui detail unit {{ $motor->brand }} {{ $motor->model_name }}.</p>
        </div>
    </section>

    <section class="panel">
        <form method="POST" action="{{ route('motors.update', $motor) }}" class="form-grid">
            @csrf
            @method('PUT')
            <div class="field"><label>Kode</label><input name="code" value="{{ old('code', $motor->code) }}" required></div>
            <div class="field"><label>Plat Nomor</label><input name="plate_number" value="{{ old('plate_number', $motor->plate_number) }}" required></div>
            <div class="field"><label>Brand</label><input name="brand" value="{{ old('brand', $motor->brand) }}" required></div>
            <div class="field"><label>Model</label><input name="model_name" value="{{ old('model_name', $motor->model_name) }}" required></div>
            <div class="field"><label>Warna</label><input name="color" value="{{ old('color', $motor->color) }}"></div>
            <div class="field"><label>Tahun</label><input type="number" name="year" value="{{ old('year', $motor->year) }}"></div>
            <div class="field">
                <label>Transmisi</label>
                <select name="transmission" required>
                    <option value="matic" @selected(old('transmission', $motor->transmission) === 'matic')>Matic</option>
                    <option value="manual" @selected(old('transmission', $motor->transmission) === 'manual')>Manual</option>
                </select>
            </div>
            <div class="field"><label>CC Mesin</label><input type="number" name="engine_cc" value="{{ old('engine_cc', $motor->engine_cc) }}"></div>
            <div class="field"><label>Rate Harian</label><input type="number" step="0.01" name="daily_rate" value="{{ old('daily_rate', $motor->daily_rate) }}" required></div>
            <div class="field">
                <label>Status</label>
                <select name="status" required>
                    <option value="available" @selected(old('status', $motor->status) === 'available')>Available</option>
                    <option value="booked" @selected(old('status', $motor->status) === 'booked')>Booked</option>
                    <option value="service" @selected(old('status', $motor->status) === 'service')>Service</option>
                </select>
            </div>
            <div class="field full"><label>Deskripsi</label><textarea name="description" rows="4">{{ old('description', $motor->description) }}</textarea></div>
            <div class="field full actions">
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('motors.index') }}" class="btn btn-ghost">Kembali</a>
            </div>
        </form>
    </section>
@endsection