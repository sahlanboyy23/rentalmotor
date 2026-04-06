<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Motor;
use App\Models\Payment;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'motors_total' => Motor::count(),
            'motors_available' => Motor::where('status', 'available')->count(),
            'bookings_active' => Booking::whereIn('status', ['confirmed', 'ongoing'])->count(),
            'revenue_paid' => (float) Payment::where('status', 'paid')->sum('amount'),
        ];

        $latestBookings = Booking::with('motor')
            ->latest()
            ->take(6)
            ->get();

        return view('dashboard.index', compact('stats', 'latestBookings'));
    }
}
