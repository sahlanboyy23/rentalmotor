@extends('layouts.app')

@section('title', 'Tambah Motor')

@section('content')
    <section class="page-head">
        <div>
            <h1>Tambah Motor</h1>
            <p>Input unit baru untuk armada rental.</p>
        </div>
    </section>

    <section class="panel">
        <form method="POST" action="{{ route('motors.store') }}" class="form-grid">
            @csrf
            <div class="field"><label>Kode</label><input name="code" value="{{ old('code') }}" required></div>
            <div class="field"><label>Plat Nomor</label><input name="plate_number" value="{{ old('plate_number') }}" required></div>
            <div class="field"><label>Brand</label><input name="brand" value="{{ old('brand') }}" required></div>
            <div class="field"><label>Model</label><input name="model_name" value="{{ old('model_name') }}" required></div>
            <div class="field"><label>Warna</label><input name="color" value="{{ old('color') }}"></div>
            <div class="field"><label>Tahun</label><input type="number" name="year" value="{{ old('year') }}"></div>
            <div class="field">
                <label>Transmisi</label>
                <select name="transmission" required>
                    <option value="matic">Matic</option>
                    <option value="manual">Manual</option>
                </select>
            </div>
            <div class="field"><label>CC Mesin</label><input type="number" name="engine_cc" value="{{ old('engine_cc') }}"></div>
            <div class="field"><label>Rate Harian</label><input type="number" step="0.01" name="daily_rate" value="{{ old('daily_rate') }}" required></div>
            <div class="field">
                <label>Status</label>
                <select name="status" required>
                    <option value="available">Available</option>
                    <option value="booked">Booked</option>
                    <option value="service">Service</option>
                </select>
            </div>
            <div class="field full"><label>Deskripsi</label><textarea name="description" rows="4">{{ old('description') }}</textarea></div>
            <div class="field full actions">
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('motors.index') }}" class="btn btn-ghost">Kembali</a>
            </div>
        </form>
    </section>
@endsection