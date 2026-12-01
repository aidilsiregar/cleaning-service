<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * Laporan Booking
     */
    public function booking(Request $request)
    {
        $query = Booking::with([
            'customer',
            'service',
            'staff'
        ]);

        if ($request->filled('start')) {
            $query->whereDate('booking_date', '>=', $request->start);
        }

        if ($request->filled('end')) {
            $query->whereDate('booking_date', '<=', $request->end);
        }

        $bookings = $query->latest()->get();

        return view('admin.reports.booking', compact('bookings'));
    }

    /**
     * Laporan Pembayaran
     */
    public function payment(Request $request)
    {
        $query = Payment::with([
            'booking.customer',
            'booking.service'
        ]);

        if ($request->filled('start')) {
            $query->whereDate('created_at', '>=', $request->start);
        }

        if ($request->filled('end')) {
            $query->whereDate('created_at', '<=', $request->end);
        }

        $payments = $query->latest()->get();

        $total = $payments
            ->where('status', 'Paid')
            ->sum('amount');

        return view(
            'admin.reports.payment',
            compact(
                'payments',
                'total'
            )
        );
    }

    /**
     * Laporan Customer
     */
    public function customer()
    {
        $customers = User::where('role', 'customer')
            ->latest()
            ->get();

        return view(
            'admin.reports.customer',
            compact('customers')
        );
    }

    /**
     * Laporan Staff
     */
    public function staff()
    {
        $staffs = User::where('role', 'staff')
            ->latest()
            ->get();

        return view(
            'admin.reports.staff',
            compact('staffs')
        );
    }

    public function bookingPdf()
    {
        $bookings = Booking::with([
            'customer',
            'service',
            'staff'
        ])
        ->latest()
        ->get();

        $pdf = Pdf::loadView(
            'admin.reports.booking_pdf',
            compact('bookings')
        );

        $pdf->setPaper('A4','landscape');

        return $pdf->download('laporan-booking.pdf');
    }

    public function paymentPdf()
    {
        $payments = Payment::with([
            'booking.customer',
            'booking.service'
        ])
        ->latest()
        ->get();

        $pdf = Pdf::loadView(
            'admin.reports.payment_pdf',
            compact('payments')
        );

        $pdf->setPaper('A4','landscape');

        return $pdf->download('laporan-pembayaran.pdf');
    }

    public function customerPdf()
    {
        $customers = User::where('role','customer')
            ->latest()
            ->get();

        $pdf = Pdf::loadView(
            'admin.reports.customer_pdf',
            compact('customers')
        );

        return $pdf->download('laporan-customer.pdf');
    }

    public function staffPdf()
    {
        $staffs = User::where('role','staff')
            ->latest()
            ->get();

        $pdf = Pdf::loadView(
            'admin.reports.staff_pdf',
            compact('staffs')
        );

        return $pdf->download('laporan-staff.pdf');
    }
}