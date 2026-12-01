<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingHistory;
use App\Helpers\NotificationHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class JobController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['service', 'customer'])
            ->where('staff_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('staff.jobs.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        abort_if($booking->staff_id != Auth::id(), 403);

        return view('staff.jobs.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        abort_if($booking->staff_id != Auth::id(), 403);

        $request->validate([
            'status' => 'required',
            'before_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'after_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'staff_note' => 'nullable|string',
        ]);

        $allowed = ['Staff Assigned', 'On The Way', 'Cleaning', 'Completed'];

        if (!in_array($request->status, $allowed)) {
            return back()->with('error', 'Status tidak valid.');
        }

        if ($request->hasFile('before_photo')) {
            $booking->before_photo = $request->file('before_photo')->store('before_photo', 'public');
        }

        if ($request->hasFile('after_photo')) {
            $booking->after_photo = $request->file('after_photo')->store('after_photo', 'public');
        }

        $booking->staff_note = $request->staff_note;
        $booking->status = $request->status;

        if ($request->status == 'Cleaning') {
            $booking->started_at = now();
        }

        if ($request->status == 'Completed') {
            $booking->finished_at = now();
        }

        $booking->save();

        NotificationHelper::send(

            $booking->user_id,

            'Status Booking',

            'Status booking berubah menjadi '.$booking->status,

            'info'

        );

        BookingHistory::create([

            'booking_id' => $booking->id,

            'status' => $booking->status,

            'description' => $request->staff_note
                ?: 'Status diubah menjadi '.$booking->status,

            'created_by' => Auth::id()

        ]);

        return back()->with(
            'success',
            'Status pekerjaan berhasil diperbarui.'
        );
    }
}
