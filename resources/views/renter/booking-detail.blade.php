@extends('layouts.app')

@section('title', 'Detail Pemesanan')

@section('content')
<div class="container mx-auto px-4 py-8">
    <a href="{{ route('renter.dashboard') }}" class="text-blue-600 hover:underline mb-4 inline-block">← Dashboard</a>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Status Summary -->
        <div class="md:col-span-2">
            <div class="bg-white rounded-lg shadow p-8">
                <h1 class="text-3xl font-bold mb-2">{{ $booking->booking_code }}</h1>
                
                <!-- Status -->
                <div class="flex items-center gap-2 mb-6">
                    @if($booking->status === 'pending')
                        <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full">Menunggu Konfirmasi</span>
                    @elseif($booking->status === 'confirmed')
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full">Dikonfirmasi</span>
                    @elseif($booking->status === 'ongoing')
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full">Sedang Berlangsung</span>
                    @elseif($booking->status === 'completed')
                        <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full">Selesai</span>
                    @elseif($booking->status === 'cancelled')
                        <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full">Dibatalkan</span>
                    @endif
                </div>

                <!-- Details -->
                <div class="grid grid-cols-2 gap-4 mb-8">
                    <div>
                        <p class="text-gray-600 text-sm">Motor</p>
                        <p class="font-bold text-lg">{{ $booking->motor->brand }} {{ $booking->motor->model_name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Nomor Polisi</p>
                        <p class="font-bold">{{ $booking->motor->plate_number }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Tanggal Mulai</p>
                        <p class="font-bold">{{ $booking->start_at->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Tanggal Berakhir</p>
                        <p class="font-bold">{{ $booking->end_at->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Durasi</p>
                        <p class="font-bold">{{ $booking->duration_days }} Hari</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Paket</p>
                        <p class="font-bold">{{ $booking->rentalRate->package_name }}</p>
                    </div>
                </div>

                @if($booking->notes)
                <div class="mb-8 bg-gray-50 p-4 rounded-lg">
                    <p class="text-gray-600 text-sm">Catatan</p>
                    <p class="text-gray-700">{{ $booking->notes }}</p>
                </div>
                @endif

                <!-- Payment Status -->
                <div class="border-t pt-6">
                    <h3 class="text-xl font-bold mb-4">Rincian Pembayaran</h3>
                    
                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Sewa</span>
                            <span class="font-bold">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</span>
                        </div>
                        
                        @php
                        $paidAmount = $booking->payments()->where('status', 'paid')->sum('amount');
                        $waitingVerification = $booking->payments()->whereIn('status', ['pending', 'unpaid', 'partial'])->exists();
                        $remainingAmount = $booking->total_amount - $paidAmount;
                        @endphp
                        
                        <div class="flex justify-between text-green-600">
                            <span>Sudah Dibayar</span>
                            <span class="font-bold">Rp {{ number_format($paidAmount, 0, ',', '.') }}</span>
                        </div>
                        
                        <div class="flex justify-between text-red-600 border-t pt-3">
                            <span><strong>Sisa Pembayaran</strong></span>
                            <span class="font-bold text-lg">Rp {{ number_format($remainingAmount, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Payment Details -->
                    @if($booking->payments->count() > 0)
                    <div class="bg-gray-50 p-4 rounded-lg mb-6">
                        <h4 class="font-bold mb-3">Riwayat Pembayaran</h4>
                        <div class="space-y-2 text-sm">
                            @foreach($booking->payments as $payment)
                            <div class="flex justify-between">
                                <div>
                                    <p class="font-medium">{{ ucfirst($payment->payment_method) }}</p>
                                    <p class="text-gray-600 text-xs">{{ $payment->reference_no }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold">Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
                                    <p class="text-gray-600 text-xs">
                                        @if($payment->status === 'paid')
                                            ✓ Lunas
                                        @else
                                            ⏳ Proses
                                        @endif
                                    </p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Payment Form -->
                    @if($remainingAmount > 0 && in_array($booking->status, ['pending', 'confirmed']) && !$waitingVerification)
                    <form method="POST" action="{{ route('renter.process-payment', $booking->id) }}" class="space-y-4">
                        @csrf
                        <h4 class="font-bold">Lakukan Pembayaran</h4>
                        
                        <div>
                            <label class="block text-sm font-medium mb-2">Metode Pembayaran</label>
                            <select name="payment_method" class="w-full border rounded-lg px-4 py-2" required>
                                <option value="">-- Pilih Metode --</option>
                                <option value="transfer">Transfer Bank</option>
                                <option value="qris">QRIS / E-Wallet</option>
                                <option value="cash">Tunai</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">Nomor Referensi</label>
                            <input type="text" name="reference_no" class="w-full border rounded-lg px-4 py-2" placeholder="Nomor transfer / referensi" required>
                        </div>

                        <button type="submit" class="w-full bg-green-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-green-700 transition">
                            💳 Kirim Pembayaran ke Admin
                        </button>
                    </form>
                    @elseif($waitingVerification)
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-center">
                        <p class="text-yellow-900 font-bold">⏳ Menunggu Verifikasi Admin</p>
                        <p class="text-yellow-700 text-sm">Pembayaran Anda sudah tercatat dan sedang diperiksa admin.</p>
                    </div>
                    @elseif($remainingAmount <= 0)
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4 text-center">
                        <p class="text-green-900 font-bold">✓ Pembayaran Lengkap</p>
                        <p class="text-green-700 text-sm">Pemesanan Anda telah dikonfirmasi</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Summary Card -->
        <div>
            <div class="bg-white rounded-lg shadow p-6 sticky top-8">
                <h3 class="font-bold text-lg mb-4">Ringkasan Pesanan</h3>
                
                <div class="space-y-3 mb-4">
                    <div>
                        <p class="text-gray-600 text-sm">Tanggal Dibuat</p>
                        <p class="font-bold">{{ $booking->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="border-t pt-3">
                        <p class="text-gray-600 text-sm">Total Bayar</p>
                        <p class="text-2xl font-bold text-green-600">
                            Rp {{ number_format($booking->total_amount, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                @if($booking->motor->owner)
                <div class="bg-gray-50 p-3 rounded-lg">
                    <p class="text-gray-600 text-xs mb-1">Pemilik Motor</p>
                    <p class="font-bold text-sm">{{ $booking->motor->owner->name }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
