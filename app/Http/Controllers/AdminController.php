<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Motor;
use App\Models\Payment;
use App\Models\ProfitSharing;
use App\Models\RentalRate;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Dashboard admin - ringkasan sistem
     */
    public function dashboard(): View
    {
        $startDate = Carbon::now()->subDays(13)->startOfDay();

        $stats = [
            'total_users' => User::count(),
            'total_renters' => User::where('role', 'renter')->count(),
            'total_owners' => User::where('role', 'owner')->count(),
            'total_motors' => Motor::count(),
            'motors_verified' => Motor::where('status', 'available')->count(),
            'motors_pending' => Motor::where('status', 'pending')->count(),
            'motors_rejected' => Motor::where('status', 'rejected')->count(),
            'total_bookings' => Booking::count(),
            'bookings_pending' => Booking::where('status', 'pending')->count(),
            'bookings_confirmed' => Booking::where('status', 'confirmed')->count(),
            'bookings_ongoing' => Booking::where('status', 'ongoing')->count(),
            'total_revenue' => Payment::where('status', 'paid')->sum('amount'),
            'paid_transactions' => Payment::where('status', 'paid')->count(),
        ];

        $chartMap = [];
        for ($i = 13; $i >= 0; $i--) {
            $day = Carbon::now()->subDays($i);
            $key = $day->format('Y-m-d');

            $chartMap[$key] = [
                'label' => $day->format('d M'),
                'booking_total' => 0,
                'revenue_total' => 0,
            ];
        }

        $recentBookings = Booking::whereDate('created_at', '>=', $startDate->toDateString())
            ->get(['created_at']);

        foreach ($recentBookings as $booking) {
            $key = Carbon::parse($booking->created_at)->format('Y-m-d');
            if (isset($chartMap[$key])) {
                $chartMap[$key]['booking_total']++;
            }
        }

        $recentPaidPayments = Payment::where('status', 'paid')
            ->whereDate('paid_at', '>=', $startDate->toDateString())
            ->get(['paid_at', 'amount']);

        foreach ($recentPaidPayments as $payment) {
            $key = Carbon::parse($payment->paid_at)->format('Y-m-d');
            if (isset($chartMap[$key])) {
                $chartMap[$key]['revenue_total'] += (float) $payment->amount;
            }
        }

        $statusLabels = ['pending', 'confirmed', 'ongoing', 'completed', 'cancelled'];
        $statusTotals = [];
        foreach ($statusLabels as $status) {
            $statusTotals[] = Booking::where('status', $status)->count();
        }

        $chartData = array_values($chartMap);

        $dashboardCharts = [
            'labels' => array_column($chartData, 'label'),
            'booking_totals' => array_column($chartData, 'booking_total'),
            'revenue_totals' => array_column($chartData, 'revenue_total'),
            'status_labels' => ['Pending', 'Confirmed', 'Ongoing', 'Completed', 'Cancelled'],
            'status_totals' => $statusTotals,
        ];

        $pendingMotors = Motor::where('status', 'pending')
            ->with('owner')
            ->whereNotNull('owner_id')
            ->whereHas('owner', function ($query) {
                $query->where('role', 'owner');
            })
            ->latest()
            ->take(5)
            ->get();

        $pendingBookings = Booking::where('status', 'pending')
            ->with(['user', 'motor'])
            ->latest()
            ->take(5)
            ->get();

        $recentPayments = Payment::where('status', 'paid')
            ->with('booking.motor', 'booking.user')
            ->orderByDesc('paid_at')
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingMotors', 'pendingBookings', 'recentPayments', 'dashboardCharts'));
    }

    /**
     * Verifikasi motor dari pemilik
     */
    public function motorVerification(): View
    {
        $ownerMotors = Motor::query()
            ->with('owner')
            ->whereNotNull('owner_id')
            ->whereHas('owner', function ($query) {
                $query->where('role', 'owner');
            })
            ->whereIn('status', ['pending', 'available', 'rejected'])
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 WHEN status = 'available' THEN 1 WHEN status = 'rejected' THEN 2 ELSE 3 END")
            ->latest()
            ->paginate(15);

        $stats = [
            'total' => Motor::whereNotNull('owner_id')
                ->whereHas('owner', function ($query) {
                    $query->where('role', 'owner');
                })
                ->whereIn('status', ['pending', 'available', 'rejected'])
                ->count(),
            'pending' => Motor::where('status', 'pending')
                ->whereNotNull('owner_id')
                ->whereHas('owner', function ($query) {
                    $query->where('role', 'owner');
                })
                ->count(),
            'verified' => Motor::where('status', 'available')
                ->whereNotNull('owner_id')
                ->whereHas('owner', function ($query) {
                    $query->where('role', 'owner');
                })
                ->count(),
            'rejected' => Motor::where('status', 'rejected')
                ->whereNotNull('owner_id')
                ->whereHas('owner', function ($query) {
                    $query->where('role', 'owner');
                })
                ->count(),
            'owners' => Motor::where('status', 'available')
                ->whereNotNull('owner_id')
                ->whereHas('owner', function ($query) {
                    $query->where('role', 'owner');
                })
                ->distinct('owner_id')
                ->count('owner_id'),
        ];

            return view('admin.motor-verification', compact('ownerMotors', 'stats'));
    }

    /**
     * Setujui motor
     */
    public function approveMotor(Motor $motor): RedirectResponse
    {
        if ($motor->status !== 'pending') {
            return back()->with('error', 'Motor bukan dalam status pending.');
        }

        $motor->update(['status' => 'available']);

        return back()->with('success', "Motor {$motor->brand} berhasil diverifikasi.");
    }

    /**
     * Tolak motor
     */
    public function rejectMotor(Request $request, Motor $motor): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string'],
        ]);

        if ($motor->status !== 'pending') {
            return back()->with('error', 'Motor bukan dalam status pending.');
        }

        $motor->update(['status' => 'rejected']);

        // Bisa tambah kolom reason di migration jika diperlukan

        return back()->with('success', 'Motor ditolak.');
    }

    /**
     * Kelola harga sewa (rental rates)
     */
    public function rentalRates(): View
    {
        $motors = Motor::with(['rentalRates', 'owner'])
            ->where('status', '!=', 'pending')
            ->latest()
            ->paginate(10);

        return view('admin.rental-rates', compact('motors'));
    }

    /**
     * Set harga sewa untuk motor
     */
    public function setRentalRate(Request $request, Motor $motor): RedirectResponse
    {
        $packageDurations = [
            'harian' => 1,
            'mingguan' => 7,
            'bulanan' => 30,
        ];

        $validated = $request->validate([
            'rates' => ['required', 'array', 'min:3'],
            'rates.*.package_name' => ['required', 'string', 'in:harian,mingguan,bulanan'],
            'rates.*.price' => ['required', 'numeric', 'min:0'],
            'rates.*.is_active' => ['nullable', 'boolean'],
        ]);

        $submittedPackages = collect($validated['rates'])
            ->pluck('package_name')
            ->unique()
            ->sort()
            ->values()
            ->all();

        $expectedPackages = collect(array_keys($packageDurations))
            ->sort()
            ->values()
            ->all();

        if ($submittedPackages !== $expectedPackages) {
            return back()->with('error', 'Paket sewa wajib lengkap: harian, mingguan, dan bulanan.');
        }

        foreach ($validated['rates'] as $rateData) {
            $packageName = $rateData['package_name'];

            RentalRate::updateOrCreate(
                [
                    'motor_id' => $motor->id,
                    'package_name' => $packageName,
                ],
                [
                    'duration_days' => $packageDurations[$packageName],
                    'price' => $rateData['price'],
                    'overtime_per_hour' => 0,
                    'is_active' => (bool) ($rateData['is_active'] ?? false),
                ]
            );
        }

        return back()->with('success', 'Harga sewa berhasil diperbarui.');
    }

    /**
     * Kelola pemesanan
     */
    public function bookingManagement(): View
    {
        $this->syncBookingTimelineStatuses();

        $bookings = Booking::with(['user', 'motor', 'rentalRate', 'payments'])
            ->latest()
            ->paginate(15);

        $stats = [
            'total' => Booking::count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'ongoing' => Booking::where('status', 'ongoing')->count(),
            'ready_for_return' => Booking::whereIn('status', ['confirmed', 'ongoing'])
                ->where('end_at', '<=', now())
                ->count(),
            'completed' => Booking::where('status', 'completed')->count(),
            'cancelled' => Booking::where('status', 'cancelled')->count(),
        ];

        return view('admin.booking-management', compact('bookings', 'stats'));
    }

    /**
     * Konfirmasi pemesanan
     */
    public function confirmBooking(Booking $booking): RedirectResponse
    {
        if ($booking->status !== 'pending') {
            return back()->with('error', 'Pemesanan bukan dalam status pending.');
        }

        $submittedPaymentAmount = $booking->payments()
            ->whereIn('status', ['pending', 'partial', 'paid'])
            ->sum('amount');

        $booking->update(['status' => 'confirmed']);
        $booking->motor()->update(['status' => 'rented']);

        if ($submittedPaymentAmount > 0) {
            return back()->with('success', 'Pemesanan berhasil dikonfirmasi.');
        }

        return back()->with('success', 'Pemesanan berhasil dikonfirmasi meskipun pembayaran belum diajukan.');
    }

    /**
     * Batalkan pemesanan
     */
    public function cancelBooking(Request $request, Booking $booking): RedirectResponse
    {
        if (in_array($booking->status, ['completed', 'cancelled'])) {
            return back()->with('error', 'Pemesanan tidak bisa dibatalkan.');
        }

        $validated = $request->validate([
            'reason' => ['required', 'string'],
        ]);

        $booking->update(['status' => 'cancelled']);

        // Return motor ke status available jika tidak ada booking lain
        if ($booking->motor->bookings()
            ->whereIn('status', ['confirmed', 'ongoing'])
            ->count() === 0) {
            $booking->motor()->update(['status' => 'available']);
        }

        return back()->with('success', 'Pemesanan berhasil dibatalkan.');
    }

    /**
     * Konfirmasi pengembalian motor setelah masa sewa berakhir.
     */
    public function confirmReturn(Booking $booking): RedirectResponse
    {
        if (!in_array($booking->status, ['confirmed', 'ongoing'], true)) {
            return back()->with('error', 'Pengembalian hanya bisa dikonfirmasi untuk sewa aktif.');
        }

        if ($booking->end_at->isFuture()) {
            return back()->with('error', 'Belum bisa konfirmasi pengembalian sebelum waktu sewa berakhir.');
        }

        $booking->update(['status' => 'completed']);

        $hasOtherActiveBooking = Booking::where('motor_id', $booking->motor_id)
            ->whereIn('status', ['confirmed', 'ongoing'])
            ->where('id', '!=', $booking->id)
            ->exists();

        if (!$hasOtherActiveBooking) {
            $booking->motor()->update(['status' => 'available']);
        }

        return back()->with('success', 'Pengembalian motor berhasil dikonfirmasi admin.');
    }

    /**
     * Kelola pembayaran dan bagi hasil
     */
    public function paymentManagement(): View
    {
        $payments = Payment::with('booking.user', 'booking.motor')
            ->latest()
            ->paginate(20);

        $profitSharings = ProfitSharing::with(['owner', 'motor', 'booking.user'])
            ->latest()
            ->paginate(20);

        $stats = [
            'total_payment' => Payment::where('status', 'paid')->sum('amount'),
            'pending_payment' => Payment::whereIn('status', ['unpaid', 'partial', 'pending'])->sum('amount'),
            'total_owner_earned' => ProfitSharing::sum('owner_share'),
            'pending_owner_payment' => ProfitSharing::where('status', 'pending')->sum('owner_share'),
        ];

        $shareConfig = $this->getProfitShareConfig();

        return view('admin.payment-management', compact('payments', 'profitSharings', 'stats', 'shareConfig'));
    }

    /**
     * Konfirmasi pembayaran
     */
    public function confirmPayment(Payment $payment): RedirectResponse
    {
        if (!in_array($payment->status, ['unpaid', 'partial', 'pending'])) {
            return back()->with('error', 'Pembayaran sudah diproses sebelumnya.');
        }

        $payment->update(['status' => 'paid', 'paid_at' => now()]);

        // Hitung dan buat profit sharing jika pemesanan sudah lengkap dibayar
        $booking = $payment->booking;
        $totalPaid = $booking->payments()->where('status', 'paid')->sum('amount');
        $shareConfig = $this->getProfitShareConfig();

        if ($totalPaid >= $booking->total_amount && !ProfitSharing::where('booking_id', $booking->id)->exists()) {
            $adminFee = round($booking->total_amount * $shareConfig['admin_rate'], 2);
            $ownerShare = round($booking->total_amount - $adminFee, 2);

            ProfitSharing::create([
                'owner_id' => $booking->motor->owner_id,
                'motor_id' => $booking->motor_id,
                'booking_id' => $booking->id,
                'total_rental_amount' => $booking->total_amount,
                'admin_fee' => $adminFee,
                'owner_share' => $ownerShare,
                'status' => 'pending',
            ]);
        }

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }

    /**
     * Bayar pemilik motor
     */
    public function payOwner(Request $request, ProfitSharing $profitSharing): RedirectResponse
    {
        if ($profitSharing->status !== 'pending') {
            return back()->with('error', 'Pembayaran sudah diproses sebelumnya.');
        }

        $validated = $request->validate([
            'transfer_date' => ['required', 'date'],
            'reference_no' => ['required', 'string'],
        ]);

        $profitSharing->update([
            'status' => 'paid',
            'paid_at' => Carbon::parse($validated['transfer_date']),
        ]);

        return back()->with('success', 'Pembayaran ke pemilik berhasil diproses.');
    }

    /**
     * Laporan penyewaan
     */
    public function rentalReport(Request $request): View
    {
        $query = Booking::with('motor', 'user', 'rentalRate');

        if ($request->filled('start_date')) {
            $query->whereDate('start_at', '>=', $request->input('start_date'));
        }

        if ($request->filled('end_date')) {
            $query->whereDate('end_at', '<=', $request->input('end_date'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $bookings = $query->latest()->paginate(20);

        $report = [
            'total_bookings' => $bookings->total(),
            'total_revenue' => Booking::sum('total_amount'),
            'completed_bookings' => Booking::where('status', 'completed')->count(),
            'average_duration' => round(Booking::avg('duration_days'), 2),
        ];

        return view('admin.rental-report', compact('bookings', 'report'));
    }

    /**
     * Laporan pendapatan
     */
    public function incomeReport(Request $request): View
    {
        $query = Payment::where('status', 'paid')
            ->with('booking.motor', 'booking.user');

        if ($request->filled('start_date')) {
            $query->whereDate('paid_at', '>=', $request->input('start_date'));
        }

        if ($request->filled('end_date')) {
            $query->whereDate('paid_at', '<=', $request->input('end_date'));
        }

        $payments = $query->latest()->paginate(20);

        $report = [
            'total_income' => Payment::where('status', 'paid')->sum('amount'),
            'total_owner_share' => ProfitSharing::sum('owner_share'),
            'total_admin_fee' => ProfitSharing::sum('admin_fee'),
            'pending_owner_payment' => ProfitSharing::where('status', 'pending')->sum('owner_share'),
        ];

        $shareConfig = $this->getProfitShareConfig();

        return view('admin.income-report', compact('payments', 'report', 'shareConfig'));
    }

    /**
     * Laporan sistem admin: motor, pendapatan, dan grafik penyewaan per periode
     */
    public function systemReport(Request $request): View
    {
        $period = $request->input('period', 'daily');
        if (!in_array($period, ['daily', 'weekly', 'monthly'], true)) {
            $period = 'daily';
        }

        $summary = [
            'registered_motors' => Motor::count(),
            'rented_motors' => Motor::where('status', 'rented')->count(),
            'owner_share_total' => ProfitSharing::sum('owner_share'),
            'admin_share_total' => ProfitSharing::sum('admin_fee'),
            'total_paid_income' => Payment::where('status', 'paid')->sum('amount'),
        ];

        $now = Carbon::now();
        $chart = [];

        if ($period === 'daily') {
            for ($i = 13; $i >= 0; $i--) {
                $day = $now->copy()->subDays($i);
                $key = $day->format('Y-m-d');
                $chart[$key] = [
                    'label' => $day->format('d M'),
                    'total' => 0,
                ];
            }

            $bookings = Booking::whereDate('created_at', '>=', $now->copy()->subDays(13)->toDateString())
                ->get(['created_at']);

            foreach ($bookings as $booking) {
                $key = Carbon::parse($booking->created_at)->format('Y-m-d');
                if (isset($chart[$key])) {
                    $chart[$key]['total']++;
                }
            }
        }

        if ($period === 'weekly') {
            for ($i = 11; $i >= 0; $i--) {
                $weekStart = $now->copy()->startOfWeek()->subWeeks($i);
                $key = $weekStart->format('o-\\WW');
                $chart[$key] = [
                    'label' => $weekStart->format('d M'),
                    'total' => 0,
                ];
            }

            $bookings = Booking::whereDate('created_at', '>=', $now->copy()->startOfWeek()->subWeeks(11)->toDateString())
                ->get(['created_at']);

            foreach ($bookings as $booking) {
                $weekStart = Carbon::parse($booking->created_at)->startOfWeek();
                $key = $weekStart->format('o-\\WW');
                if (isset($chart[$key])) {
                    $chart[$key]['total']++;
                }
            }
        }

        if ($period === 'monthly') {
            for ($i = 11; $i >= 0; $i--) {
                $month = $now->copy()->startOfMonth()->subMonths($i);
                $key = $month->format('Y-m');
                $chart[$key] = [
                    'label' => $month->format('M Y'),
                    'total' => 0,
                ];
            }

            $bookings = Booking::whereDate('created_at', '>=', $now->copy()->startOfMonth()->subMonths(11)->toDateString())
                ->get(['created_at']);

            foreach ($bookings as $booking) {
                $key = Carbon::parse($booking->created_at)->format('Y-m');
                if (isset($chart[$key])) {
                    $chart[$key]['total']++;
                }
            }
        }

        $chartData = array_values($chart);
        $maxValue = max(array_column($chartData, 'total'));
        $maxValue = $maxValue > 0 ? $maxValue : 1;

        return view('admin.system-report', compact('summary', 'chartData', 'maxValue', 'period'));
    }

    private function getProfitShareConfig(): array
    {
        $ownerPercentage = (float) config('business.profit_share.owner_percentage', 70);
        $adminPercentage = (float) config('business.profit_share.admin_percentage', 30);

        $totalPercentage = $ownerPercentage + $adminPercentage;
        if ($totalPercentage <= 0) {
            $ownerPercentage = 70;
            $adminPercentage = 30;
            $totalPercentage = 100;
        }

        return [
            'owner_percentage' => round($ownerPercentage, 2),
            'admin_percentage' => round($adminPercentage, 2),
            'owner_rate' => $ownerPercentage / $totalPercentage,
            'admin_rate' => $adminPercentage / $totalPercentage,
        ];
    }

    /**
     * Sinkronkan status booking berdasarkan timeline sewa.
     */
    private function syncBookingTimelineStatuses(): void
    {
        Booking::where('status', 'confirmed')
            ->where('start_at', '<=', now())
            ->update(['status' => 'ongoing']);
    }
}
