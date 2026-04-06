@extends('layouts.app')

@section('title', 'Form Pemesanan Motor')

@section('content')
<div class="container mx-auto px-4 py-8">
    <a href="{{ route('renter.motor-detail', $motor->id) }}" class="text-blue-600 hover:underline mb-4 inline-block">← Kembali</a>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Motor Summary -->
        <div class="md:col-span-1">
            <div class="bg-white rounded-lg shadow p-6 sticky top-8">
                <h3 class="text-lg font-bold mb-4">Ringkasan Motor</h3>
                <div class="mb-4">
                    <p class="text-gray-600 text-sm">Motor</p>
                    <p class="font-bold">{{ $motor->brand }} {{ $motor->model_name }}</p>
                </div>
                <div class="mb-4">
                    <p class="text-gray-600 text-sm">Nomor Polisi</p>
                    <p class="font-bold">{{ $motor->plate_number }}</p>
                </div>
                <div class="border-t pt-4 mt-4">
                    <p class="text-gray-600 text-sm">Paket Sewa</p>
                    <p class="text-2xl font-bold text-green-600 mt-2" id="priceDisplay">
                        Rp 0
                    </p>
                </div>
            </div>
        </div>

        <!-- Booking Form -->
        <div class="md:col-span-2">
            <div class="bg-white rounded-lg shadow p-8">
                <h1 class="text-3xl font-bold mb-6">Form Pemesanan</h1>

                <form method="POST" action="{{ route('renter.store-booking', $motor->id) }}" class="space-y-6">
                    @csrf

                    <!-- Rental Rate Selection -->
                    <div>
                        <label class="block text-lg font-bold mb-3">
                            Pilih Paket Sewa <span class="text-red-600">*</span>
                        </label>
                        <div class="space-y-2">
                            @foreach($rentalRates as $rate)
                            <label class="flex items-center p-4 border-2 rounded-lg cursor-pointer hover:border-blue-500 transition" onclick="updatePrice({{ $rate->price }})">
                                <input type="radio" name="rental_rate_id" value="{{ $rate->id }}" class="mr-4" required>
                                <div class="flex-1">
                                    <p class="font-bold capitalize">{{ $rate->package_name }} - {{ $rate->duration_days }} Hari</p>
                                    <p class="text-sm text-gray-600">Rp {{ number_format($rate->price, 0, ',', '.') }}</p>
                                </div>
                            </label>
                            @endforeach
                        </div>
                        @error('rental_rate_id')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Start Date -->
                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Tanggal Mulai Sewa <span class="text-red-600">*</span>
                        </label>
                        <input type="date" name="start_at" class="w-full border rounded-lg px-4 py-2" min="{{ date('Y-m-d') }}" required>
                        @error('start_at')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Notes -->
                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Catatan Tambahan
                        </label>
                        <textarea name="notes" class="w-full border rounded-lg px-4 py-2" rows="4" placeholder="Contoh: Ada kebutuhan khusus atau permintaan khusus?"></textarea>
                        @error('notes')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Info Box -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <p class="text-sm text-blue-900">
                            <strong>ℹ️ Informasi:</strong> Setelah form ini, Anda akan diminta melakukan pembayaran untuk mengkonfirmasi pemesanan.
                        </p>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex gap-4 pt-4">
                        <a href="{{ route('renter.motor-detail', $motor->id) }}" class="flex-1 border border-gray-300 text-gray-700 px-6 py-3 rounded-lg font-bold hover:bg-gray-50 transition text-center">
                            Batal
                        </a>
                        <button type="submit" class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-blue-700 transition">
                            Lanjutkan ke Pembayaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function updatePrice(price) {
    const formatter = new Intl.NumberFormat('id-ID');
    document.getElementById('priceDisplay').textContent = 'Rp ' + formatter.format(price);
}
</script>
@endsection
