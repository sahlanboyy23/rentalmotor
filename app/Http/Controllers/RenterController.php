<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Motor;
use App\Models\Payment;
use App\Models\RentalRate;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RenterController extends Controller
{
    /**
     * Dashboard renter - lihat status penyewaan
     */
    public function dashboard(): View
    {
        $user = auth()->user();
        
        $stats = [
            'total_bookings' => Booking::where('user_id', $user->id)->count(),
            'active_bookings' => Booking::where('user_id', $user->id)
                ->whereIn('status', ['confirmed', 'ongoing'])
                ->count(),
            'completed_bookings' => Booking::where('user_id', $user->id)
                ->where('status', 'completed')
                ->count(),
        ];

        $activeBookings = Booking::where('user_id', $user->id)
            ->with(['motor', 'payments'])
            ->whereIn('status', ['confirmed', 'ongoing'])
            ->latest()
            ->get();

        $historyBookings = Booking::where('user_id', $user->id)
            ->with(['motor', 'payments'])
            ->where('status', 'completed')
            ->latest()
            ->take(5)
            ->get();

        return view('renter.dashboard', compact('stats', 'activeBookings', 'historyBookings'));
    }

    /**
     * Cari motor berdasarkan brand dan cc
     */
    public function searchMotors(Request $request): View
    {
        $query = Motor::where('status', 'available');

        if ($request->filled('brand')) {
            $query->where('brand', 'like', '%' . $request->input('brand') . '%');
        }

        if ($request->filled('engine_cc')) {
            $query->where('engine_cc', $request->input('engine_cc'));
        }

        $motors = $query->with('rentalRates')
            ->paginate(12)
            ->appends($request->query());

        $brands = Motor::distinct('brand')->pluck('brand');
        $ccs = Motor::distinct('engine_cc')->orderBy('engine_cc')->pluck('engine_cc');

        return view('renter.search-motors', compact('motors', 'brands', 'ccs'));
    }

    /**
     * Lihat detail motor dan paket sewa
     */
    public function showMotor(Motor $motor): View
    {
        if ($motor->status !== 'available') {
            abort(404, 'Motor tidak tersedia untuk disewa');
        }

        $rentalRates = $motor->rentalRates()
            ->where('is_active', true)
            ->orderBy('duration_days')
            ->get();

        return view('renter.motor-detail', compact('motor', 'rentalRates'));
    }

    /**
     * Form booking motor
     */
    public function createBooking(Motor $motor): View
    {
        if ($motor->status !== 'available') {
            abort(404, 'Motor tidak tersedia untuk disewa');
        }

        $rentalRates = $motor->rentalRates()
            ->where('is_active', true)
            ->orderBy('duration_days')
            ->get();

        return view('renter.booking-form', compact('motor', 'rentalRates'));
    }

    /**
     * Simpan booking baru
     */
    public function storeBooking(Request $request, Motor $motor): RedirectResponse
    {
        $validated = $request->validate([
            'rental_rate_id' => ['required', 'exists:rental_rates,id'],
            'start_at' => ['required', 'date', 'after_or_equal:today'],
            'notes' => ['nullable', 'string'],
        ]);

        $user = auth()->user();
        $rentalRate = $motor->rentalRates()
            ->where('is_active', true)
            ->findOrFail($validated['rental_rate_id']);

        if (!in_array((int) $rentalRate->duration_days, [1, 7, 30], true)) {
            return back()->with('error', 'Paket sewa tidak valid. Gunakan harian, mingguan, atau bulanan.');
        }

        $startDate = Carbon::parse($validated['start_at']);
        $endDate = $startDate->clone()->addDays($rentalRate->duration_days);
        $totalAmount = $rentalRate->price;

        $bookingCode = 'BK' . date('YmdHis') . rand(100, 999);

        $booking = Booking::create([
            'user_id' => $user->id,
            'booking_code' => $bookingCode,
            'customer_name' => $user->name,
            'customer_phone' => $user->email,
            'customer_id_number' => '',
            'motor_id' => $motor->id,
            'rental_rate_id' => $rentalRate->id,
            'start_at' => $startDate,
            'end_at' => $endDate,
            'duration_days' => $rentalRate->duration_days,
            'total_amount' => $totalAmount,
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('renter.booking-detail', $booking->id)
            ->with('success', 'Pemesanan berhasil dibuat. Lanjutkan ke pembayaran.');
    }

    /**
     * Lihat detail booking dan lakukan pembayaran
     */
    public function bookingDetail(Booking $booking): View
    {
        // Pastikan user hanya bisa melihat booking miliknya
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        $booking->load(['motor', 'rentalRate', 'payments']);

        return view('renter.booking-detail', compact('booking'));
    }

    /**
     * Proses pembayaran
     */
    public function processPayment(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'in:transfer,cash,qris'],
            'reference_no' => ['required', 'string', 'max:100'],
        ]);

        $hasPendingVerification = $booking->payments()
            ->whereIn('status', ['unpaid', 'partial', 'pending'])
            ->exists();

        if ($hasPendingVerification) {
            return back()->with('error', 'Pembayaran Anda masih menunggu verifikasi admin.');
        }

        // Hitung total yang harus dibayar
        $paidAmount = $booking->payments()->where('status', 'paid')->sum('amount');
        $remainingAmount = $booking->total_amount - $paidAmount;

        if ($remainingAmount <= 0) {
            return back()->with('error', 'Pembayaran sudah lunas.');
        }

        Payment::create([
            'booking_id' => $booking->id,
            'payment_method' => $validated['payment_method'],
            'amount' => $remainingAmount,
            'status' => 'pending',
            'reference_no' => $validated['reference_no'],
            'paid_at' => now(),
        ]);

        return redirect()->route('renter.booking-detail', $booking->id)
            ->with('success', 'Pembayaran tercatat dan menunggu verifikasi admin.');
    }

    /**
     * Lihat status penyewaan aktif
     */
    public function rentalStatus(): View
    {
        $user = auth()->user();

        $bookings = Booking::where('user_id', $user->id)
            ->with(['motor', 'rentalRate', 'payments'])
            ->whereIn('status', ['pending', 'confirmed', 'ongoing'])
            ->latest()
            ->paginate(10);

        $statusSummary = [
            'pending' => Booking::where('user_id', $user->id)->where('status', 'pending')->count(),
            'confirmed' => Booking::where('user_id', $user->id)->where('status', 'confirmed')->count(),
            'ongoing' => Booking::where('user_id', $user->id)->where('status', 'ongoing')->count(),
        ];

        return view('renter.rental-status', compact('bookings', 'statusSummary'));
    }

    /**
     * Lihat riwayat penyewaan
     */
    public function rentalHistory(): View
    {
        $user = auth()->user();

        $bookings = Booking::where('user_id', $user->id)
            ->with(['motor', 'rentalRate', 'payments'])
            ->whereIn('status', ['completed', 'cancelled'])
            ->latest()
            ->paginate(10);

        return view('renter.rental-history', compact('bookings'));
    }

    /**
     * Laporan penyewa: riwayat, status aktif, dan ringkasan pembayaran
     */
    public function report(): View
    {
        $user = auth()->user();

        $bookings = Booking::where('user_id', $user->id)
            ->with(['motor', 'rentalRate', 'payments'])
            ->latest()
            ->paginate(10);

        $report = [
            'active_rentals' => Booking::where('user_id', $user->id)
                ->whereIn('status', ['confirmed', 'ongoing'])
                ->count(),
            'total_rentals' => Booking::where('user_id', $user->id)->count(),
            'completed_rentals' => Booking::where('user_id', $user->id)
                ->where('status', 'completed')
                ->count(),
            'total_paid' => Payment::whereHas('booking', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })->where('status', 'paid')->sum('amount'),
            'total_pending_payment' => Payment::whereHas('booking', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })->whereIn('status', ['unpaid', 'partial', 'pending'])->sum('amount'),
        ];

        return view('renter.report', compact('bookings', 'report'));
    }
}
