<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Motor;
use App\Models\RentalRate;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(): View
    {
        $bookings = Booking::with(['motor', 'payments'])
            ->latest()
            ->paginate(12);

        return view('bookings.index', compact('bookings'));
    }

    public function create(): View
    {
        $motors = Motor::where('status', 'available')->orderBy('brand')->get();
        $rates = RentalRate::where('is_active', true)->orderBy('package_name')->get();

        return view('bookings.create', compact('motors', 'rates'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'customer_id_number' => ['required', 'string', 'max:50'],
            'motor_id' => ['required', 'exists:motors,id'],
            'rental_rate_id' => ['nullable', 'exists:rental_rates,id'],
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after:start_at'],
            'notes' => ['nullable', 'string'],
        ]);

        $start = Carbon::parse($validated['start_at']);
        $end = Carbon::parse($validated['end_at']);
        $durationDays = max(1, (int) ceil($start->diffInHours($end) / 24));

        $motor = Motor::findOrFail($validated['motor_id']);
        $rate = null;
        if (!empty($validated['rental_rate_id'])) {
            $rate = RentalRate::find($validated['rental_rate_id']);
        }

        $dailyRate = $rate?->price ?? $motor->daily_rate;
        $totalAmount = $dailyRate * $durationDays;

        Booking::create([
            ...$validated,
            'booking_code' => 'BK-' . now()->format('YmdHis') . '-' . random_int(100, 999),
            'duration_days' => $durationDays,
            'total_amount' => $totalAmount,
            'status' => 'confirmed',
        ]);

        $motor->update(['status' => 'booked']);

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking): View
    {
        $booking->load(['motor', 'rentalRate', 'payments']);

        return view('bookings.show', compact('booking'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $booking)
    {
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,ongoing,completed,cancelled'],
        ]);

        $booking->update(['status' => $validated['status']]);

        if (in_array($validated['status'], ['completed', 'cancelled'], true)) {
            $booking->motor()->update(['status' => 'available']);
        }

        return redirect()->route('bookings.show', $booking)->with('success', 'Status booking diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking): RedirectResponse
    {
        $booking->motor()->update(['status' => 'available']);
        $booking->delete();

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil dihapus.');
    }
}
