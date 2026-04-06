@extends('layouts.app')

@section('title', 'Data Motor')

@section('content')
    <section class="page-head">
        <div>
            <h1>Data Motor</h1>
            <p>Kelola unit motor yang siap disewakan.</p>
        </div>
        <a href="{{ route('motors.create') }}" class="btn btn-primary">+ Tambah Motor</a>
    </section>

    <section class="panel">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Motor</th>
                    <th>Plat</th>
                    <th>Rate/Hari</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($motors as $motor)
                    <tr>
                        <td>{{ $motor->code }}</td>
                        <td>
                            <strong>{{ $motor->brand }} {{ $motor->model_name }}</strong><br>
                            <small>{{ strtoupper($motor->transmission) }} - {{ $motor->engine_cc ?? '-' }} cc</small>
                        </td>
                        <td>{{ $motor->plate_number }}</td>
                        <td>Rp {{ number_format($motor->daily_rate, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $motor->status }}">{{ strtoupper($motor->status) }}</span></td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('motors.edit', $motor) }}" class="btn btn-ghost">Edit</a>
                                <form method="POST" action="{{ route('motors.destroy', $motor) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger" onclick="return confirm('Hapus motor ini?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Belum ada data motor.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top: .8rem;">{{ $motors->links() }}</div>
    </section>
@endsection