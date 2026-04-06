<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Motor;
use App\Models\ProfitSharing;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OwnerController extends Controller
{
    /**
     * Dashboard pemilik - lihat status motor dan bagi hasil
     */
    public function dashboard(): View
    {
        $user = auth()->user();

        $stats = [
            'total_motors' => Motor::where('owner_id', $user->id)->count(),
            'motors_available' => Motor::where('owner_id', $user->id)
                ->where('status', 'available')
                ->count(),
            'motors_rented' => Motor::where('owner_id', $user->id)
                ->where('status', 'rented')
                ->count(),
            'motors_maintenance' => Motor::where('owner_id', $user->id)
                ->where('status', 'maintenance')
                ->count(),
        ];

        $totalEarnings = ProfitSharing::where('owner_id', $user->id)
            ->where('status', 'paid')
            ->sum('owner_share');

        $pendingEarnings = ProfitSharing::where('owner_id', $user->id)
            ->where('status', 'pending')
            ->sum('owner_share');

        $motors = Motor::where('owner_id', $user->id)
            ->with(['bookings' => function ($query) {
                $query->whereIn('status', ['confirmed', 'ongoing']);
            }])
            ->latest()
            ->get();

        return view('owner.dashboard', compact('stats', 'totalEarnings', 'pendingEarnings', 'motors'));
    }

    /**
     * Daftar motor pemilik
     */
    public function motorsList(): View
    {
        $user = auth()->user();

        $motors = Motor::where('owner_id', $user->id)
            ->with('rentalRates')
            ->latest()
            ->paginate(10);

        return view('owner.motors-list', compact('motors'));
    }

    /**
     * Status motor pemilik (tersedia, disewa, perawatan)
     */
    public function motorStatus(): View
    {
        $user = auth()->user();

        $motors = Motor::where('owner_id', $user->id)
            ->withCount([
                'bookings as active_bookings_count' => function ($query) {
                    $query->whereIn('status', ['confirmed', 'ongoing']);
                },
                'bookings as total_bookings_count' => function ($query) {
                    $query->whereIn('status', ['pending', 'confirmed', 'ongoing', 'completed', 'cancelled']);
                },
            ])
            ->latest()
            ->paginate(12);

        $summary = [
            'total' => 0,
            'available' => 0,
            'rented' => 0,
            'maintenance' => 0,
        ];

        $allMotors = Motor::where('owner_id', $user->id)
            ->withCount([
                'bookings as active_bookings_count' => function ($query) {
                    $query->whereIn('status', ['confirmed', 'ongoing']);
                },
            ])
            ->get();

        foreach ($allMotors as $motor) {
            $summary['total']++;

            if ($motor->status === 'maintenance') {
                $summary['maintenance']++;
                continue;
            }

            if ($motor->status === 'rented' || $motor->active_bookings_count > 0) {
                $summary['rented']++;
                continue;
            }

            if ($motor->status === 'available') {
                $summary['available']++;
            }
        }

        return view('owner.motor-status', compact('motors', 'summary'));
    }

    /**
     * Form tambah motor
     */
    public function createMotor(): View
    {
        return view('owner.motor-form');
    }

    /**
     * Simpan motor baru
     */
    public function storeMotor(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'brand' => ['required', 'string', 'max:100'],
            'model_name' => ['required', 'string', 'max:100'],
            'plate_number' => ['required', 'string', 'max:30', 'unique:motors,plate_number'],
            'color' => ['nullable', 'string', 'max:50'],
            'year' => ['nullable', 'integer', 'between:1990,2100'],
            'transmission' => ['required', 'in:matic,manual'],
            'engine_cc' => ['required', 'integer', 'in:100,125,150'],
            'description' => ['nullable', 'string'],
        ]);

        Motor::create([
            ...$validated,
            'code' => $this->generateMotorCode(),
            'daily_rate' => 0,
            'owner_id' => auth()->id(),
            'status' => 'pending',  // Perlu verifikasi admin
        ]);

        return redirect()->route('owner.motors-list')
            ->with('success', 'Motor berhasil dititipkan. Menunggu verifikasi admin.');
    }

    /**
     * Edit motor
     */
    public function editMotor(Motor $motor): View
    {
        $this->authorizeOwner($motor);
        return view('owner.motor-edit', compact('motor'));
    }

    /**
     * Update motor
     */
    public function updateMotor(Request $request, Motor $motor): RedirectResponse
    {
        $this->authorizeOwner($motor);

        $validated = $request->validate([
            'brand' => ['required', 'string', 'max:100'],
            'model_name' => ['required', 'string', 'max:100'],
            'color' => ['nullable', 'string', 'max:50'],
            'year' => ['nullable', 'integer', 'between:1990,2100'],
            'transmission' => ['required', 'in:matic,manual'],
            'description' => ['nullable', 'string'],
        ]);

        $motor->update($validated);

        return redirect()->route('owner.motors-list')
            ->with('success', 'Data motor berhasil diperbarui.');
    }

    /**
     * Lihat detail motor
     */
    public function motorDetail(Motor $motor): View
    {
        $this->authorizeOwner($motor);

        $motor->load(['rentalRates', 'bookings' => function ($query) {
            $query->with('rentalRate', 'payments')
                ->whereIn('status', ['confirmed', 'ongoing', 'completed'])
                ->latest();
        }]);

        return view('owner.motor-detail', compact('motor'));
    }

    /**
     * Lihat status penyewaan motor
     */
    public function rentalStatus(Motor $motor): View
    {
        $this->authorizeOwner($motor);

        $bookings = $motor->bookings()
            ->with(['user', 'rentalRate', 'payments'])
            ->whereIn('status', ['pending', 'confirmed', 'ongoing', 'completed'])
            ->latest()
            ->paginate(15);

        return view('owner.rental-status', compact('motor', 'bookings'));
    }

    /**
     * Lihat laporan bagi hasil
     */
    public function profitReport(): View
    {
        $user = auth()->user();

        $profitSharings = ProfitSharing::where('owner_id', $user->id)
            ->with(['motor', 'booking.user'])
            ->latest()
            ->paginate(20);

        $summary = [
            'total_rental' => ProfitSharing::where('owner_id', $user->id)->sum('total_rental_amount'),
            'total_admin_fee' => ProfitSharing::where('owner_id', $user->id)->sum('admin_fee'),
            'total_earned' => ProfitSharing::where('owner_id', $user->id)->sum('owner_share'),
            'total_paid' => ProfitSharing::where('owner_id', $user->id)
                ->where('status', 'paid')
                ->sum('owner_share'),
            'total_pending' => ProfitSharing::where('owner_id', $user->id)
                ->where('status', 'pending')
                ->sum('owner_share'),
        ];

        return view('owner.profit-report', compact('profitSharings', 'summary'));
    }

    /**
     * Laporan pemilik: daftar motor, pendapatan per motor, dan total bagi hasil
     */
    public function report(): View
    {
        $user = auth()->user();

        $motorReports = Motor::where('owner_id', $user->id)
            ->withCount([
                'bookings as total_rentals' => function ($query) {
                    $query->whereIn('status', ['confirmed', 'ongoing', 'completed']);
                },
                'bookings as active_rentals' => function ($query) {
                    $query->whereIn('status', ['confirmed', 'ongoing']);
                },
            ])
            ->withSum('profitSharings as owner_income', 'owner_share')
            ->withSum('profitSharings as gross_revenue', 'total_rental_amount')
            ->latest()
            ->get();

        $summary = [
            'total_motors' => $motorReports->count(),
            'total_rented' => $motorReports->sum('total_rentals'),
            'total_owner_income' => ProfitSharing::where('owner_id', $user->id)->sum('owner_share'),
            'total_admin_fee' => ProfitSharing::where('owner_id', $user->id)->sum('admin_fee'),
            'total_profit_sharing' => ProfitSharing::where('owner_id', $user->id)->sum('owner_share'),
            'pending_profit_sharing' => ProfitSharing::where('owner_id', $user->id)
                ->where('status', 'pending')
                ->sum('owner_share'),
        ];

        return view('owner.report', compact('motorReports', 'summary'));
    }

    /**
     * Update status motor (untuk maintenance)
     */
    public function updateMotorStatus(Request $request, Motor $motor): RedirectResponse
    {
        $this->authorizeOwner($motor);

        $validated = $request->validate([
            'status' => ['required', 'in:available,maintenance'],
        ]);

        // Tidak boleh maintenance jika ada booking yang aktif
        if ($validated['status'] === 'maintenance') {
            $activeBooking = $motor->bookings()
                ->whereIn('status', ['confirmed', 'ongoing'])
                ->exists();

            if ($activeBooking) {
                return back()->with('error', 'Tidak bisa maintenance karena ada booking yang aktif.');
            }
        }

        $motor->update($validated);

        return back()->with('success', 'Status motor berhasil diperbarui.');
    }

    /**
     * Fungsi helper untuk otorisasi
     */
    private function authorizeOwner(Motor $motor): void
    {
        if ($motor->owner_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke motor ini.');
        }
    }

    /**
     * Generate kode motor unik otomatis agar owner tidak perlu input manual.
     */
    private function generateMotorCode(): string
    {
        do {
            $code = 'MTR-' . now()->format('ymd') . '-' . Str::upper(Str::random(4));
        } while (Motor::where('code', $code)->exists());

        return $code;
    }
}
