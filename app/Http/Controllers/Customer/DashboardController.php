<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalBooking = Booking::where('user_id', $user->id)->count();

        $pendingBooking = Booking::where('user_id', $user->id)
            ->where('status', 'Pending')
            ->count();

        $processBooking = Booking::where('user_id', $user->id)
            ->whereIn('status', [
                'Confirmed',
                'Staff Assigned',
                'On The Way',
                'Cleaning'
            ])
            ->count();

        $completedBooking = Booking::where('user_id', $user->id)
            ->where('status', 'Completed')
            ->count();

        $paidPayment = Payment::whereHas('booking', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
        ->where('status', 'Paid')
        ->count();

        $latestBooking = Booking::with('service')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('customer.dashboard', compact(
            'totalBooking',
            'pendingBooking',
            'processBooking',
            'completedBooking',
            'paidPayment',
            'latestBooking'
        ));
    }

    public function profile()
    {
        $user = Auth::user();

        return view('customer.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return back()->with(
            'success',
            'Profil berhasil diperbarui.'
        );
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed'
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with(
                'error',
                'Password lama tidak sesuai.'
            );
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with(
            'success',
            'Password berhasil diganti.'
        );
    }
}