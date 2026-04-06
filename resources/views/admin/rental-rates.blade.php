@extends('layouts.app')

@section('title', 'Atur Harga Sewa')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Atur Harga Sewa Motor</h1>
    <p class="text-sm text-gray-600 mb-6">Harga ditetapkan admin per motor berdasarkan kombinasi merk dan kapasitas mesin (100cc, 125cc, 150cc), dengan paket tetap harian (1 hari), mingguan (7 hari), dan bulanan (30 hari).</p>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6 text-green-900">
        {{ session('success') }}
    </div>
    @endif

    <div class="space-y-8">
        @forelse($motors as $motor)
        <div class="bg-white rounded-lg shadow p-6">
            <div class="mb-6">
                <h3 class="text-2xl font-bold">{{ $motor->brand }} {{ $motor->model_name }}</h3>
                <p class="text-gray-600">{{ $motor->plate_number }} | {{ $motor->engine_cc }} cc</p>
                <p class="text-sm text-gray-500">Pemilik: {{ $motor->owner?->name ?? 'Belum terhubung' }}</p>
            </div>

            <form method="POST" action="{{ route('admin.set-rental-rate', $motor->id) }}" class="space-y-4">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Paket Harian -->
                    <div class="border rounded-lg p-4">
                        <p class="font-bold mb-3">📅 Paket Harian</p>
                        <input type="hidden" name="rates[0][package_name]" value="harian">
                        <input type="hidden" name="rates[0][duration_days]" value="1">
                        
                        <label class="block text-sm font-medium mb-2">Harga (Rp)</label>
                        <input type="number" name="rates[0][price]" class="w-full border rounded px-3 py-2 mb-3" 
                            value="{{ $motor->rentalRates->firstWhere('package_name', 'harian')?->price ?? '' }}" step="1000" required>
                        
                        <label class="flex items-center">
                            <input type="hidden" name="rates[0][is_active]" value="0">
                            <input type="checkbox" name="rates[0][is_active]" value="1" 
                                {{ $motor->rentalRates->firstWhere('package_name', 'harian')?->is_active ? 'checked' : '' }} class="mr-2">
                            <span class="text-sm">Aktif</span>
                        </label>
                    </div>

                    <!-- Paket Mingguan -->
                    <div class="border rounded-lg p-4">
                        <p class="font-bold mb-3">📆 Paket Mingguan</p>
                        <input type="hidden" name="rates[1][package_name]" value="mingguan">
                        <input type="hidden" name="rates[1][duration_days]" value="7">
                        
                        <label class="block text-sm font-medium mb-2">Harga (Rp)</label>
                        <input type="number" name="rates[1][price]" class="w-full border rounded px-3 py-2 mb-3" 
                            value="{{ $motor->rentalRates->firstWhere('package_name', 'mingguan')?->price ?? '' }}" step="1000" required>
                        
                        <label class="flex items-center">
                            <input type="hidden" name="rates[1][is_active]" value="0">
                            <input type="checkbox" name="rates[1][is_active]" value="1" 
                                {{ $motor->rentalRates->firstWhere('package_name', 'mingguan')?->is_active ? 'checked' : '' }} class="mr-2">
                            <span class="text-sm">Aktif</span>
                        </label>
                    </div>

                    <!-- Paket Bulanan -->
                    <div class="border rounded-lg p-4">
                        <p class="font-bold mb-3">📋 Paket Bulanan</p>
                        <input type="hidden" name="rates[2][package_name]" value="bulanan">
                        <input type="hidden" name="rates[2][duration_days]" value="30">
                        
                        <label class="block text-sm font-medium mb-2">Harga (Rp)</label>
                        <input type="number" name="rates[2][price]" class="w-full border rounded px-3 py-2 mb-3" 
                            value="{{ $motor->rentalRates->firstWhere('package_name', 'bulanan')?->price ?? '' }}" step="1000" required>
                        
                        <label class="flex items-center">
                            <input type="hidden" name="rates[2][is_active]" value="0">
                            <input type="checkbox" name="rates[2][is_active]" value="1" 
                                {{ $motor->rentalRates->firstWhere('package_name', 'bulanan')?->is_active ? 'checked' : '' }} class="mr-2">
                            <span class="text-sm">Aktif</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-bold">
                        💾 Simpan Harga Sewa
                    </button>
                </div>
            </form>
        </div>
        @empty
        <div class="bg-gray-50 border rounded-lg p-8 text-center">
            <p class="text-gray-600">Belum ada motor yang tersedia untuk pengaturan harga</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $motors->links() }}
    </div>
</div>
@endsection
