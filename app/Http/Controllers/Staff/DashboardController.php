<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $staff = Auth::id();

        // Semua job milik staff
        $jobs = Booking::where('staff_id', $staff);

        // Job hari ini
        $todayBookings = Booking::with([
                'service',
                'customer'
            ])
            ->where('staff_id', $staff)
            ->whereDate('booking_date', today())
            ->orderBy('booking_time')
            ->get();

        // Job terbaru
        $latestBookings = Booking::with([
                'service',
                'customer'
            ])
            ->where('staff_id', $staff)
            ->latest('created_at')
            ->take(5)
            ->get();

        return view('staff.dashboard', [

            // Total seluruh job
            'totalJob' => (clone $jobs)->count(),

            // Job hari ini
            'todayJob' => $todayBookings->count(),

            // Status pekerjaan
            'assignedJob' => (clone $jobs)
                ->where('status', 'Staff Assigned')
                ->count(),

            'onTheWayJob' => (clone $jobs)
                ->where('status', 'On The Way')
                ->count(),

            'cleaningJob' => (clone $jobs)
                ->where('status', 'Cleaning')
                ->count(),

            'completedJob' => (clone $jobs)
                ->where('status', 'Completed')
                ->count(),

            // Data tabel
            'todayBookings' => $todayBookings,

            'latestBookings' => $latestBookings,

        ]);
    }
}