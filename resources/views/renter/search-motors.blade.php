@extends('layouts.app')

@section('title', 'Cari Motor')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Cari Motor untuk Disewa</h1>
    
    <!-- Search Form -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <form method="GET" action="{{ route('renter.search-motors') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium mb-2">Brand</label>
                <select name="brand" class="w-full border rounded-lg px-4 py-2">
                    <option value="">Semua Brand</option>
                    @foreach($brands as $brand)
                    <option value="{{ $brand }}" {{ request('brand') === $brand ? 'selected' : '' }}>{{ $brand }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">CC</label>
                <select name="engine_cc" class="w-full border rounded-lg px-4 py-2">
                    <option value="">Semua CC</option>
                    @foreach($ccs as $cc)
                    <option value="{{ $cc }}" {{ request('engine_cc') == $cc ? 'selected' : '' }}>{{ $cc }} cc</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    Cari
                </button>
            </div>
        </form>
    </div>

    <!-- Motors List -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($motors as $motor)
        <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
            <div class="bg-gray-200 h-48"></div>
            <div class="p-4">
                <h3 class="text-lg font-bold mb-1">{{ $motor->brand }} {{ $motor->model_name }}</h3>
                <p class="text-gray-600 text-sm mb-3">
                    <span class="badge badge-info">{{ $motor->engine_cc }} cc</span>
                    <span class="badge">{{ $motor->transmission }}</span>
                </p>
                <p class="text-gray-700 mb-2">
                    <span class="font-semibold">Plat:</span> {{ $motor->plate_number }}
                </p>
                <p class="text-2xl font-bold text-green-600 mb-4">
                    Rp {{ number_format($motor->rentalRates->first()?->price ?? 0, 0, ',', '.') }}/hari
                </p>
                <div class="space-y-2 mb-4">
                    @foreach($motor->rentalRates as $rate)
                    <div class="text-sm bg-blue-50 p-2 rounded">
                        <span class="font-medium">{{ $rate->package_name }}:</span> 
                        Rp {{ number_format($rate->price, 0, ',', '.') }}
                    </div>
                    @endforeach
                </div>
                <a href="{{ route('renter.motor-detail', $motor->id) }}" class="block bg-blue-600 text-white text-center px-4 py-2 rounded-lg hover:bg-blue-700">
                    Lihat Detail
                </a>
            </div>
        </div>
        @empty
        <p class="col-span-full text-center text-gray-600 py-8">Tidak ada motor yang tersedia dengan kriteria pencarian Anda.</p>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $motors->links() }}
    </div>
</div>
@endsection
