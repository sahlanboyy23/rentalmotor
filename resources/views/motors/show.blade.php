@extends('layouts.app')

@section('title', 'Detail Motor')

@section('content')
    <section class="page-head">
        <div>
            <h1>{{ $motor->brand }} {{ $motor->model_name }}</h1>
            <p>Detail unit motor.</p>
        </div>
        <a class="btn btn-ghost" href="{{ route('motors.index') }}">Kembali</a>
    </section>

    <section class="panel">
        <p><strong>Kode:</strong> {{ $motor->code }}</p>
        <p><strong>Plat:</strong> {{ $motor->plate_number }}</p>
        <p><strong>Tarif Harian:</strong> Rp {{ number_format($motor->daily_rate, 0, ',', '.') }}</p>
        <p><strong>Status:</strong> <span class="badge {{ $motor->status }}">{{ strtoupper($motor->status) }}</span></p>
        <p><strong>Deskripsi:</strong> {{ $motor->description ?: '-' }}</p>
    </section>
@endsection