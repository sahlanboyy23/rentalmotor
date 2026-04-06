@extends('layouts.app')

@section('title', 'Detail Motor')

@section('content')
<div class="container mx-auto px-4 py-8">
    <a href="{{ route('owner.motors-list') }}" class="text-blue-600 hover:underline mb-4 inline-block">← Kembali</a>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Motor Details -->
        <div class="md:col-span-2">
            <div class="bg-white rounded-lg shadow p-8">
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
                        <p class="font-bold">{{ $motor->year ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Warna</p>
                        <p class="font-bold">{{ $motor->color ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Status</p>
                        <p class="font-bold">
                            @if($motor->status === 'available')
                                <span class="text-green-600">✓ Tersedia</span>
                            @elseif($motor->status === 'rented')
                                <span class="text-blue-600">⟳ Disewa</span>
                            @elseif($motor->status === 'maintenance')
                                <span class="text-red-600">🔧 Perawatan</span>
                            @else
                                <span class="text-yellow-600">⏳ Menunggu Verifikasi</span>
                            @endif
                        </p>
                    </div>
                </div>

                @if($motor->description)
                <div class="mb-8">
                    <h3 class="font-bold mb-2">Deskripsi</h3>
                    <p class="text-gray-700 bg-gray-50 p-4 rounded">{{ $motor->description }}</p>
                </div>
                @endif

                <!-- Rental Rates -->
                <div class="mb-8">
                    <h3 class="text-xl font-bold mb-4">Paket Sewa</h3>
                    @if($motor->rentalRates->count() > 0)
                    <div class="space-y-3">
                        @foreach($motor->rentalRates as $rate)
                        <div class="border rounded-lg p-4 {{ !$rate->is_active ? 'opacity-50' : '' }}">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-bold text-lg capitalize">{{ $rate->package_name }}</p>
                                    <p class="text-gray-600">{{ $rate->duration_days }} hari</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-2xl font-bold text-green-600">Rp {{ number_format($rate->price, 0, ',', '.') }}</p>
                                    @if(!$rate->is_active)
                                    <p class="text-xs text-red-600">❌ Belum Aktif</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-gray-600 bg-yellow-50 p-4 rounded">⚠️ Paket sewa belum diatur oleh admin</p>
                    @endif
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-4">
                    <a href="{{ route('owner.edit-motor', $motor->id) }}" class="flex-1 bg-blue-600 text-white text-center px-6 py-3 rounded-lg hover:bg-blue-700 font-bold">
                        ✏️ Edit Data
                    </a>
                    <a href="{{ route('owner.rental-status', $motor->id) }}" class="flex-1 bg-green-600 text-white text-center px-6 py-3 rounded-lg hover:bg-green-700 font-bold">
                        📊 Lihat Penyewaan
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div>
            <div class="bg-white rounded-lg shadow p-6 sticky top-8">
                <h3 class="font-bold text-lg mb-4">Statistik</h3>
                
                <div class="space-y-4">
                    <div class="border-b pb-3">
                        <p class="text-gray-600 text-sm">Total Penyewaan</p>
                        <p class="text-2xl font-bold">{{ $motor->bookings->count() }}</p>
                    </div>
                    
                    <div class="border-b pb-3">
                        <p class="text-gray-600 text-sm">Sedang Disewa</p>
                        <p class="text-2xl font-bold text-blue-600">{{ $motor->bookings->whereIn('status', ['confirmed', 'ongoing'])->count() }}</p>
                    </div>
                    
                    <div class="border-b pb-3">
                        <p class="text-gray-600 text-sm">Selesai</p>
                        <p class="text-2xl font-bold text-green-600">{{ $motor->bookings->where('status', 'completed')->count() }}</p>
                    </div>

                    <div class="pt-3">
                        <p class="text-gray-600 text-sm">Paket Aktif</p>
                        <p class="text-2xl font-bold">{{ $motor->rentalRates->where('is_active', true)->count() }}/3</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
