<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Service;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\BookingHistory;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $monthlyBooking = Booking::select(
                DB::raw('MONTH(booking_date) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $monthlyIncome = Payment::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(amount) as total')
            )
            ->where('status', 'Paid')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.dashboard', [

            // Statistik User
            'totalCustomer' => User::where('role', 'customer')->count(),
            'totalStaff'    => User::where('role', 'staff')->count(),

            // Statistik Service
            'totalService' => Service::count(),

            // Statistik Booking
            'totalBooking'     => Booking::count(),
            'pendingBooking'   => Booking::where('status', 'Pending')->count(),
            'confirmedBooking' => Booking::where('status', 'Confirmed')->count(),
            'assignedBooking'  => Booking::where('status', 'Staff Assigned')->count(),
            'onTheWayBooking'  => Booking::where('status', 'On The Way')->count(),
            'cleaningBooking'  => Booking::where('status', 'Cleaning')->count(),
            'completedBooking' => Booking::where('status', 'Completed')->count(),

            // Statistik Pembayaran
            'waitingPayment' => Payment::where('status', 'Waiting Verification')->count(),
            'paidPayment'    => Payment::where('status', 'Paid')->sum('amount'),

            // Booking Terbaru
            'latestBooking' => Booking::with([
                'customer',
                'service',
                'staff'
            ])
            ->latest()
            ->take(5)
            ->get(),

            // Aktivitas Terbaru
            'latestActivity' => BookingHistory::with([
                'booking',
                'user'
            ])
            ->latest()
            ->take(8)
            ->get(),

            // Grafik
            'monthlyBooking' => $monthlyBooking,
            'monthlyIncome'  => $monthlyIncome,
        ]);
    }
}