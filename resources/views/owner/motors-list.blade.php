@extends('layouts.app')

@section('title', 'Daftar Motor Saya')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Daftar Motor Saya</h1>
        <a href="{{ route('owner.create-motor') }}" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
            ➕ Titipkan Motor Baru
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6 text-green-900">
        {{ session('success') }}
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($motors as $motor)
        <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
            <div class="bg-gray-200 h-40"></div>
            <div class="p-4">
                <div class="flex items-start justify-between mb-2">
                    <div>
                        <h3 class="text-lg font-bold">{{ $motor->brand }} {{ $motor->model_name }}</h3>
                        <p class="text-gray-600 text-sm">{{ $motor->plate_number }}</p>
                    </div>
                    <span class="
                        @if($motor->status === 'available') bg-green-100 text-green-800
                        @elseif($motor->status === 'rented') bg-blue-100 text-blue-800
                        @elseif($motor->status === 'maintenance') bg-red-100 text-red-800
                        @else bg-yellow-100 text-yellow-800
                        @endif
                        px-3 py-1 rounded-full text-xs font-bold
                    ">
                        @if($motor->status === 'available') Tersedia
                        @elseif($motor->status === 'rented') Disewa
                        @elseif($motor->status === 'maintenance') Perawatan
                        @else Menunggu Verifikasi
                        @endif
                    </span>
                </div>

                <div class="text-sm text-gray-600 mb-4">
                    <p>{{ $motor->engine_cc }} cc | {{ ucfirst($motor->transmission) }}</p>
                </div>

                <!-- Paket Sewa -->
                @if($motor->rentalRates->count() > 0)
                <div class="bg-gray-50 p-3 rounded-lg mb-4">
                    <p class="text-xs font-bold text-gray-700 mb-2">Paket Sewa:</p>
                    <div class="space-y-1 text-xs">
                        @foreach($motor->rentalRates as $rate)
                        <p>{{ ucfirst($rate->package_name) }}: Rp {{ number_format($rate->price, 0, ',', '.') }}</p>
                        @endforeach
                    </div>
                </div>
                @else
                <p class="text-xs text-gray-500 mb-4 bg-yellow-50 p-2 rounded">⚠️ Paket sewa belum diatur</p>
                @endif

                <!-- Actions -->
                <div class="space-y-2">
                    <a href="{{ route('owner.motor-detail', $motor->id) }}" class="block bg-blue-600 text-white text-center px-3 py-2 rounded text-sm hover:bg-blue-700">
                        Detail & Penyewaan
                    </a>
                    <a href="{{ route('owner.edit-motor', $motor->id) }}" class="block bg-gray-600 text-white text-center px-3 py-2 rounded text-sm hover:bg-gray-700">
                        Edit Data
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12 bg-gray-50 rounded-lg">
            <p class="text-gray-600 mb-4">Anda belum menitipkan motor apapun</p>
            <a href="{{ route('owner.create-motor') }}" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
                ➕ Titipkan Motor Sekarang
            </a>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $motors->links() }}
    </div>
</div>
@endsection
