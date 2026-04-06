@extends('layouts.app')

@section('title', 'Verifikasi Motor')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Verifikasi Motor Pemilik</h1>

    <div class="mb-6 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs uppercase tracking-wide text-slate-500">Total Data</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $stats['total'] }}</p>
        </div>
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 shadow-sm">
            <p class="text-xs uppercase tracking-wide text-amber-700">Pending</p>
            <p class="mt-1 text-2xl font-bold text-amber-900">{{ $stats['pending'] }}</p>
        </div>
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 shadow-sm">
            <p class="text-xs uppercase tracking-wide text-emerald-700">Terverifikasi</p>
            <p class="mt-1 text-2xl font-bold text-emerald-900">{{ $stats['verified'] }}</p>
        </div>
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 shadow-sm">
            <p class="text-xs uppercase tracking-wide text-rose-700">Ditolak</p>
            <p class="mt-1 text-2xl font-bold text-rose-900">{{ $stats['rejected'] }}</p>
        </div>
    </div>

    @if($ownerMotors->count() > 0)
    <div class="space-y-4">
        @foreach($ownerMotors as $motor)
        @php
            $statusMeta = match($motor->status) {
                'pending' => ['label' => 'Menunggu Verifikasi', 'card' => 'border-amber-400', 'badge' => 'bg-amber-100 text-amber-800'],
                'available' => ['label' => 'Terverifikasi', 'card' => 'border-emerald-400', 'badge' => 'bg-emerald-100 text-emerald-800'],
                'rejected' => ['label' => 'Ditolak', 'card' => 'border-rose-400', 'badge' => 'bg-rose-100 text-rose-800'],
                default => ['label' => ucfirst($motor->status), 'card' => 'border-slate-300', 'badge' => 'bg-slate-100 text-slate-700'],
            };
        @endphp

        <div class="bg-white rounded-lg shadow p-6 border-l-4 {{ $statusMeta['card'] }}">
            <div class="mb-4 flex items-center justify-between gap-3">
                <p class="text-xs text-slate-500">Diajukan: {{ $motor->created_at->format('d/m/Y H:i') }}</p>
                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold {{ $statusMeta['badge'] }}">
                    {{ $statusMeta['label'] }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div>
                    <p class="text-gray-600 text-sm">Brand & Model</p>
                    <p class="font-bold text-lg">{{ $motor->brand }} {{ $motor->model_name }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Nomor Polisi</p>
                    <p class="font-bold">{{ $motor->plate_number }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Pemilik</p>
                    <p class="font-bold">{{ $motor->owner?->name ?? 'Belum terhubung' }}</p>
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
            </div>

            @if($motor->description)
            <div class="mb-6 bg-gray-50 p-4 rounded">
                <p class="text-sm text-gray-600 mb-1">Deskripsi</p>
                <p class="text-gray-700">{{ $motor->description }}</p>
            </div>
            @endif

            @if($motor->status === 'pending')
                <div class="flex gap-3">
                    <form method="POST" action="{{ route('admin.approve-motor', $motor->id) }}" style="flex: 1;">
                        @csrf
                        <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 font-bold">
                            ✓ Setujui
                        </button>
                    </form>

                    <button type="button" class="flex-1 bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 font-bold" onclick="showRejectModal({{ $motor->id }})">
                        ✗ Tolak
                    </button>
                </div>
            @else
                <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600">
                    Motor ini sudah diproses oleh admin dan tetap ditampilkan sebagai riwayat verifikasi.
                </div>
            @endif
        </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $ownerMotors->links() }}
    </div>
    @else
    <div class="bg-slate-50 border border-slate-200 rounded-lg p-8 text-center">
        <p class="text-slate-900 text-lg font-bold">Belum ada data verifikasi motor</p>
        <p class="text-slate-600">Saat pemilik mendaftarkan motor, data akan muncul di halaman ini untuk diproses admin.</p>
    </div>
    @endif
</div>

<!-- Reject Modal -->
<div id="rejectModal" style="display: none;" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-md">
        <h3 class="text-lg font-bold mb-4">Tolak Motor</h3>
        <form id="rejectForm" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Alasan Penolakan</label>
                <textarea name="reason" class="w-full border rounded-lg px-4 py-2" rows="4" required></textarea>
            </div>
            <div class="flex gap-2">
                <button type="button" class="flex-1 border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50" onclick="closeRejectModal()">
                    Batal
                </button>
                <button type="submit" class="flex-1 bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 font-bold">
                    Tolak
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showRejectModal(motorId) {
    const form = document.getElementById('rejectForm');
    form.action = `/admin/motors/${motorId}/reject`;
    document.getElementById('rejectModal').style.display = 'flex';
}

function closeRejectModal() {
    document.getElementById('rejectModal').style.display = 'none';
}
</script>
@endsection
