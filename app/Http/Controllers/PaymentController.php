<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        $payments = Payment::with('booking')->latest()->paginate(12);

        return view('payments.index', compact('payments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort(404);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'booking_id' => ['required', 'exists:bookings,id'],
            'payment_method' => ['required', 'in:cash,transfer,qris'],
            'amount' => ['required', 'numeric', 'min:1'],
            'status' => ['required', 'in:unpaid,partial,paid'],
            'reference_no' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);

        Payment::create([
            ...$validated,
            'paid_at' => now(),
        ]);

        $booking = Booking::with('payments')->findOrFail($validated['booking_id']);
        $totalPaid = $booking->payments->sum('amount');

        if ($totalPaid >= $booking->total_amount) {
            $booking->update(['status' => 'completed']);
            $booking->motor()->update(['status' => 'available']);
        } elseif ($booking->status === 'confirmed') {
            $booking->update(['status' => 'ongoing']);
        }

        return redirect()->route('bookings.show', $booking)->with('success', 'Pembayaran berhasil dicatat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Payment $payment)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Payment $payment)
    {
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Payment $payment)
    {
        abort(404);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payment $payment): RedirectResponse
    {
        $booking = $payment->booking;
        $payment->delete();

        return redirect()->route('bookings.show', $booking)->with('success', 'Pembayaran berhasil dihapus.');
    }
}
