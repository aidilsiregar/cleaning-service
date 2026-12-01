<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use App\Models\BookingHistory;
use App\Helpers\NotificationHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with([
            'customer',
            'service',
            'staff'
        ])->latest()->paginate(10);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function create()
    {
        $customers = User::where('role','customer')->get();

        $services = Service::where('status',true)->get();

        $staffs = User::where('role','staff')->get();

        return view('admin.bookings.create', compact(
            'customers',
            'services',
            'staffs'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'service_id' => 'required|exists:services,id',
            'staff_id' => 'nullable|exists:users,id',
            'booking_date' => 'required|date',
            'booking_time' => 'required',
            'address' => 'required',
        ]);

        $service = Service::findOrFail($request->service_id);

        Booking::create([

            'user_id' => $request->user_id,

            'service_id' => $request->service_id,

            'staff_id' => $request->staff_id,

            'booking_code' => 'BK'.date('YmdHis'),

            'booking_date' => $request->booking_date,

            'booking_time' => $request->booking_time,

            'address' => $request->address,

            'city' => '-',

            'province' => '-',

            'postal_code' => null,

            'latitude' => null,

            'longitude' => null,

            'total_room' => 1,

            'total_bathroom' => 1,

            'service_price' => $service->price,

            'additional_price' => 0,

            'discount' => 0,

            'total_price' => $service->price,

            'payment_method' => 'Cash',

            'payment_status' => 'Pending',

            'status' => 'Pending',

            'note' => null,

            'expired_at' => now()->addDay(),

        ]);

        return redirect()
                ->route('admin.bookings.index')
                ->with('success','Booking berhasil dibuat.');
    }

    public function show(Booking $booking)
    {
        $booking->load([

            'customer',

            'service',

            'staff',

            'payment',

            'review.customer',

            'histories'

        ]);

        return view(
            'admin.bookings.show',
            compact('booking')
        );
    }

    public function edit(Booking $booking)
    {
        $customers = User::where('role','customer')->get();

        $services = Service::where('status',true)->get();

        $staffs = User::where('role','staff')->get();

        return view(
            'admin.bookings.edit',
            compact(
                'booking',
                'customers',
                'services',
                'staffs'
            )
        );
    }

    public function update(Request $request, Booking $booking)
    {
        $service = Service::find($request->service_id);

        $booking->update([

            'user_id' => $request->user_id,

            'service_id' => $request->service_id,

            'staff_id' => $request->staff_id,

            'booking_date' => $request->booking_date,

            'booking_time' => $request->booking_time,

            'address' => $request->address,

            'service_price' => $service->price,

            'total_price' => $service->price,

        ]);

        return redirect()
                ->route('admin.bookings.index')
                ->with('success','Booking berhasil diperbarui.');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();

        return back()->with(
            'success',
            'Booking berhasil dihapus.'
        );
    }

    public function assign(Booking $booking)
    {
        $staffs = User::where('role','staff')
        ->where('status', true)
        ->orderBy('name')
        ->get();

        return view(
            'admin.bookings.assign',
            compact(
                'booking',
                'staffs'
            )
        );
    }

    public function assignStore(Request $request, Booking $booking)
    {
        $request->validate([
            'staff_id' => 'required|exists:users,id'
        ]);

        if ($booking->payment_status != 'Paid') {

            return back()->with(
                'error',
                'Booking belum lunas.'
            );

        }

        $staff = User::findOrFail($request->staff_id);

        $booking->update([

            'staff_id' => $staff->id,

            'status' => 'Staff Assigned'

        ]);

        NotificationHelper::send(

            $booking->user_id,

            'Staff Ditugaskan',

            'Petugas telah ditugaskan ke booking Anda.',

            'success'

        );

        NotificationHelper::send(

            $request->staff_id,

            'Job Baru',

            'Anda mendapatkan pekerjaan baru.',

            'info'

        );

        BookingHistory::create([
            'booking_id'=>$booking->id,
            'status'=>'Staff Assigned',
            'description'=>'Staff berhasil ditugaskan',
            'created_by'=>Auth::id(),
        ]);

        return redirect()
            ->route('admin.bookings.index')
            ->with(
                'success',
                'Staff berhasil ditugaskan.'
            );
    }
}