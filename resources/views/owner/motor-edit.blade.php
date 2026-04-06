@extends('layouts.app')

@section('title', 'Edit Motor')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl">
    <a href="{{ route('owner.motors-list') }}" class="text-blue-600 hover:underline mb-4 inline-block">← Kembali</a>

    <div class="bg-white rounded-lg shadow p-8">
        <h1 class="text-3xl font-bold mb-6">Edit Data Motor</h1>

        <form method="POST" action="{{ route('owner.update-motor', $motor->id) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Brand -->
                <div>
                    <label class="block text-sm font-medium mb-2">Brand</label>
                    <input type="text" name="brand" class="w-full border rounded-lg px-4 py-2" value="{{ old('brand', $motor->brand) }}" required>
                    @error('brand')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Model Name -->
                <div>
                    <label class="block text-sm font-medium mb-2">Model</label>
                    <input type="text" name="model_name" class="w-full border rounded-lg px-4 py-2" value="{{ old('model_name', $motor->model_name) }}" required>
                    @error('model_name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Color -->
                <div>
                    <label class="block text-sm font-medium mb-2">Warna</label>
                    <input type="text" name="color" class="w-full border rounded-lg px-4 py-2" value="{{ old('color', $motor->color) }}">
                    @error('color')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Year -->
                <div>
                    <label class="block text-sm font-medium mb-2">Tahun Produksi</label>
                    <input type="number" name="year" class="w-full border rounded-lg px-4 py-2" value="{{ old('year', $motor->year) }}" min="1990" max="{{ date('Y') }}">
                    @error('year')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Transmission -->
                <div>
                    <label class="block text-sm font-medium mb-2">Transmisi</label>
                    <select name="transmission" class="w-full border rounded-lg px-4 py-2" required>
                        <option value="matic" {{ old('transmission', $motor->transmission) === 'matic' ? 'selected' : '' }}>Matic</option>
                        <option value="manual" {{ old('transmission', $motor->transmission) === 'manual' ? 'selected' : '' }}>Manual</option>
                    </select>
                    @error('transmission')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-medium mb-2">Deskripsi</label>
                <textarea name="description" class="w-full border rounded-lg px-4 py-2" rows="4">{{ old('description', $motor->description) }}</textarea>
                @error('description')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Read-only fields -->
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-600 mb-3">Data yang tidak bisa diubah:</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-600 text-sm">Kode Motor</p>
                        <p class="font-bold">{{ $motor->code }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Nomor Polisi</p>
                        <p class="font-bold">{{ $motor->plate_number }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">CC</p>
                        <p class="font-bold">{{ $motor->engine_cc }} cc</p>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex gap-4 pt-4">
                <a href="{{ route('owner.motors-list') }}" class="flex-1 border border-gray-300 text-gray-700 px-6 py-3 rounded-lg font-bold hover:bg-gray-50 transition text-center">
                    Batal
                </a>
                <button type="submit" class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-blue-700 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
