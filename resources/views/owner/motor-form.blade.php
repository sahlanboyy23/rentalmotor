@extends('layouts.app')

@section('title', 'Titipkan Motor Baru')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl">
    <a href="{{ route('owner.motors-list') }}" class="text-blue-600 hover:underline mb-4 inline-block">← Kembali</a>

    <div class="bg-white rounded-lg shadow p-8">
        <h1 class="text-3xl font-bold mb-6">Titipkan Motor Baru</h1>

        <form method="POST" action="{{ route('owner.store-motor') }}" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Brand -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Brand <span class="text-red-600">*</span>
                    </label>
                    <input type="text" name="brand" class="w-full border rounded-lg px-4 py-2" placeholder="Contoh: Honda, Yamaha" value="{{ old('brand') }}" required>
                    @error('brand')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Model Name -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Model <span class="text-red-600">*</span>
                    </label>
                    <input type="text" name="model_name" class="w-full border rounded-lg px-4 py-2" placeholder="Contoh: Beat, Scoopy" value="{{ old('model_name') }}" required>
                    @error('model_name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Plate Number -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Nomor Polisi <span class="text-red-600">*</span>
                    </label>
                    <input type="text" name="plate_number" class="w-full border rounded-lg px-4 py-2" placeholder="Contoh: BE 1234 ABC" value="{{ old('plate_number') }}" required>
                    @error('plate_number')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Color -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Warna
                    </label>
                    <input type="text" name="color" class="w-full border rounded-lg px-4 py-2" placeholder="Contoh: Merah, Hitam" value="{{ old('color') }}">
                    @error('color')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Year -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Tahun Produksi
                    </label>
                    <input type="number" name="year" class="w-full border rounded-lg px-4 py-2" placeholder="Contoh: 2023" value="{{ old('year') }}" min="1990" max="{{ date('Y') }}">
                    @error('year')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Engine CC -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        CC <span class="text-red-600">*</span>
                    </label>
                    <select name="engine_cc" class="w-full border rounded-lg px-4 py-2" required>
                        <option value="">-- Pilih CC --</option>
                        <option value="100" {{ old('engine_cc') === '100' ? 'selected' : '' }}>100 cc</option>
                        <option value="125" {{ old('engine_cc') === '125' ? 'selected' : '' }}>125 cc</option>
                        <option value="150" {{ old('engine_cc') === '150' ? 'selected' : '' }}>150 cc</option>
                    </select>
                    @error('engine_cc')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Transmission -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Transmisi <span class="text-red-600">*</span>
                    </label>
                    <select name="transmission" class="w-full border rounded-lg px-4 py-2" required>
                        <option value="">-- Pilih --</option>
                        <option value="matic" {{ old('transmission') === 'matic' ? 'selected' : '' }}>Matic</option>
                        <option value="manual" {{ old('transmission') === 'manual' ? 'selected' : '' }}>Manual</option>
                    </select>
                    @error('transmission')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-medium mb-2">
                    Deskripsi
                </label>
                <textarea name="description" class="w-full border rounded-lg px-4 py-2" rows="4" placeholder="Deskripsi kondisi dan fitur motor...">{{ old('description') }}</textarea>
                @error('description')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Info Box -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <p class="text-sm text-blue-900">
                    <strong>ℹ️ Informasi:</strong> Motor Anda akan diverifikasi oleh admin sebelum dapat disewakan. Kode motor dibuat otomatis, dan harga sewa ditentukan oleh admin.
                </p>
            </div>

            <!-- Buttons -->
            <div class="flex gap-4 pt-4">
                <a href="{{ route('owner.motors-list') }}" class="flex-1 border border-gray-300 text-gray-700 px-6 py-3 rounded-lg font-bold hover:bg-gray-50 transition text-center">
                    Batal
                </a>
                <button type="submit" class="flex-1 bg-green-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-green-700 transition">
                    Titipkan Motor
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
