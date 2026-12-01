<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Review;
use App\Models\BookingHistory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('service')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view(
            'customer.booking.index',
            compact('bookings')
        );
    }

    public function create()
    {
        $services = Service::where(
            'status',
            true
        )->get();

        return view(
            'customer.booking.create',
            compact('services')
        );
    }

    public function show(Booking $booking)
    {
        abort_if($booking->user_id != Auth::id(), 403);

        $booking->load([

            'service',

            'staff',

            'payment',

            'review',

            'histories.user'

        ]);

        return view(
            'customer.booking.show',
            compact('booking')
        );
    }

    public function store(Request $request)
    {
        $request->validate([

            'service_id'      => 'required|exists:services,id',

            'booking_date'    => 'required|date',

            'booking_time'    => 'required',

            'address'         => 'required|string',

            'city'            => 'required|string',

            'province'        => 'required|string',

            'postal_code'     => 'required|string|max:10',

            'total_room'      => 'required|integer|min:1',

            'total_bathroom'  => 'required|integer|min:1',

            'note'            => 'nullable|string'

        ]);

        $service = Service::findOrFail(
            $request->service_id
        );

        $user = Auth::user();
        
        $booking = Booking::create([

            'user_id'=>Auth::id(),

            'service_id'=>$service->id,

            'staff_id'=>null,

            'booking_code'=>'BK'.date('YmdHis'),

            'customer_name' => $user->name,
            
            'customer_phone' => $user->phone,

            'booking_date'=>$request->booking_date,

            'booking_time'=>$request->booking_time,

            'address'=>$request->address,

            'city' => $request->city,

            'province' => $request->province,

            'postal_code' => $request->postal_code,

            'latitude' => null,

            'longitude'=> null,

            'total_room' => $request->total_room,

            'total_bathroom' => $request->total_bathroom,

            'service_price'=>$service->price,

            'additional_price'=>0,

            'discount'=>0,

            'total_price'=>$service->price,

            'payment_method'=>'Transfer',

            'payment_status'=>'Pending',

            'status'=>'Pending',

            'note' => $request->note,

            'expired_at'=>now()->addDay()

        ]);

        BookingHistory::create([
            'booking_id'=>$booking->id,
            'status'=>'Pending',
            'description'=>'Booking berhasil dibuat',
            'created_by'=>Auth::id(),
        ]);

        return redirect()
            ->route('customer.booking.index')
            ->with(
                'success',
                'Booking berhasil dibuat.'
            );
    }

    public function payment(Booking $booking)
    {
        abort_if($booking->user_id != Auth::id(), 403);

        $payment = Payment::firstOrCreate(

            [
                'booking_id' => $booking->id
            ],

            [
                'invoice_number' => 'INV-'.date('Ymd').'-'.str_pad($booking->id,5,'0',STR_PAD_LEFT),

                'payment_method' => $booking->payment_method,

                'amount' => $booking->total_price,

                'status' => 'Pending'
            ]

        );

        return view(
            'customer.booking.payment',
            compact('booking','payment')
        );
    }

    public function invoice(Booking $booking)
    {
        abort_if($booking->user_id != Auth::id(),403);

        $payment = Payment::where(
            'booking_id',
            $booking->id
        )->first();

        $pdf = Pdf::loadView(
            'customer.booking.pdf',
            compact(
                'booking',
                'payment',
            )
        );

        return $pdf->download(
            'Invoice-'.$booking->booking_code.'.pdf'
        );
    }

    public function paymentStore(Request $request, Booking $booking)
    {
        abort_if($booking->user_id != Auth::id(),403);

        $request->validate([

            'sender_name'=>'required',

            'payment_proof'=>'required|image|mimes:jpg,jpeg,png|max:2048'

        ]);

        $payment = Payment::where(
            'booking_id',
            $booking->id
        )->first();

        if(!$payment){

            return back()->with(
                'error',
                'Data pembayaran tidak ditemukan.'
            );

        }

        if($request->hasFile('payment_proof')){

            if($payment->payment_proof){

                Storage::disk('public')
                    ->delete($payment->payment_proof);

            }

            $payment->payment_proof = $request
                ->file('payment_proof')
                ->store('payments','public');

        }

        $payment->sender_name = $request->sender_name;

        $payment->paid_at = now();

        $payment->status = 'Waiting Verification';

        $payment->save();

        $booking->update([

            'payment_status'=>'Waiting Verification'

        ]);

        BookingHistory::create([

            'booking_id' => $booking->id,

            'status' => 'Waiting Verification',

            'description' => 'Customer mengupload bukti pembayaran dan menunggu verifikasi admin.',

            'created_by' => Auth::id()

        ]);

        return redirect()

            ->route('customer.booking.index')

            ->with(

                'success',

                'Bukti pembayaran berhasil dikirim.'

            );
    }

    public function review(Booking $booking)
    {
        abort_if($booking->user_id != Auth::id(),403);

        abort_if($booking->status != 'Completed',403);

        return view(
            'customer.booking.review',
            compact('booking')
        );
    }

    public function reviewStore(Request $request, Booking $booking)
    {
        abort_if($booking->user_id != Auth::id(),403);

        $request->validate([

            'rating'=>'required|integer|min:1|max:5',

            'review'=>'required'

        ]);

        Review::updateOrCreate(

            [

                'booking_id'=>$booking->id

            ],

            [

                'user_id'=>Auth::id(),

                'service_id'=>$booking->service_id,

                'rating'=>$request->rating,

                'review'=>$request->review,

                'status'=>true

            ]

        );

        return redirect()

            ->route('customer.booking.index')

            ->with(

                'success',

                'Terima kasih atas review Anda.'

            );
    }
}