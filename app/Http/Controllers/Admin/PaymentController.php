<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with([
            'booking.customer',
            'booking.service'
        ])
        ->latest()
        ->paginate(10);

        return view(
            'admin.payments.index',
            compact('payments')
        );
    }

    public function verify(Payment $payment)
    {
        $payment->update([
            'status' => 'Paid',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        $payment->booking->update([
            'payment_status' => 'Paid',
            'status' => 'Confirmed',
        ]);

        Notification::create([
            'user_id' => $payment->booking->user_id,
            'title' => 'Pembayaran Diverifikasi',
            'message' => 'Pembayaran untuk booking '
                . $payment->booking->booking_code .
                ' telah diverifikasi. Booking Anda sedang diproses.',
            'type' => 'payment',
            'is_read' => false,
        ]);

        return back()->with(
            'success',
            'Pembayaran berhasil diverifikasi.'
        );
    }

    public function reject(Payment $payment)
    {
        $payment->update([
            'status' => 'Rejected',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        $payment->booking->update([
            'payment_status' => 'Rejected',
        ]);

        Notification::create([
            'user_id' => $payment->booking->user_id,
            'title' => 'Pembayaran Ditolak',
            'message' => 'Pembayaran untuk booking '
                . $payment->booking->booking_code .
                ' ditolak. Silakan upload bukti pembayaran yang benar.',
            'type' => 'payment',
            'is_read' => false,
        ]);

        return back()->with(
            'success',
            'Pembayaran ditolak.'
        );
    }
}