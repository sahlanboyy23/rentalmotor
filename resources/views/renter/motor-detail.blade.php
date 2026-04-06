@extends('layouts.app')

@section('title', $motor->brand . ' ' . $motor->model_name)

@section('content')
<div class="container mx-auto px-4 py-8">
    <a href="{{ route('renter.search-motors') }}" class="text-blue-600 hover:underline mb-4 inline-block">← Kembali</a>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Motor Image -->
        <div class="md:col-span-1">
            <div class="bg-gray-200 rounded-lg h-64 flex items-center justify-center text-gray-400">
                [Gambar Motor]
            </div>
        </div>

        <!-- Motor Details -->
        <div class="md:col-span-2">
            <h1 class="text-3xl font-bold mb-2">{{ $motor->brand }} {{ $motor->model_name }}</h1>
            <p class="text-gray-600 mb-6">Kode: {{ $motor->code }}</p>

            <div class="grid grid-cols-2 gap-4 mb-6 bg-gray-50 p-4 rounded-lg">
                <div>
                    <p class="text-gray-600 text-sm">Nomor Polisi</p>
                    <p class="font-bold">{{ $motor->plate_number }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">CC</p>
                    <p class="font-bold">{{ $motor->engine_cc }} cc</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Transmisi</p>
                    <p class="font-bold">{{ ucfirst($motor->transmission) }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Tahun</p>
                    <p class="font-bold">{{ $motor->year }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Warna</p>
                    <p class="font-bold">{{ $motor->color }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Status</p>
                    <p class="font-bold text-green-600">Tersedia</p>
                </div>
            </div>

            @if($motor->description)
            <div class="mb-6">
                <h3 class="font-bold mb-2">Deskripsi</h3>
                <p class="text-gray-700">{{ $motor->description }}</p>
            </div>
            @endif

            <!-- Paket Sewa -->
            <div class="mb-6">
                <h3 class="text-xl font-bold mb-4">Paket Sewa Tersedia</h3>
                <div class="space-y-3">
                    @forelse($rentalRates as $rate)
                    <div class="border rounded-lg p-4 hover:border-blue-500 transition">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-bold text-lg capitalize">{{ $rate->package_name }}</p>
                                <p class="text-gray-600">{{ $rate->duration_days }} hari</p>
                            </div>
                            <p class="text-2xl font-bold text-green-600">
                                Rp {{ number_format($rate->price, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                    @empty
                    <p class="text-gray-600">Belum ada paket sewa yang tersedia.</p>
                    @endforelse
                </div>
            </div>

            <!-- Booking Button -->
            @if($rentalRates->count() > 0)
            <a href="{{ route('renter.create-booking', $motor->id) }}" class="block bg-blue-600 text-white text-center px-6 py-3 rounded-lg font-bold hover:bg-blue-700 transition">
                🔖 Pesan Motor Ini
            </a>
            @else
            <p class="text-center text-gray-600 bg-yellow-50 p-4 rounded-lg">
                ⚠️ Paket sewa tidak tersedia saat ini. Silakan hubungi admin.
            </p>
            @endif
        </div>
    </div>
</div>
@endsection
