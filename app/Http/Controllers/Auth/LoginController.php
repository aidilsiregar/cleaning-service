<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Menampilkan halaman login berdasarkan role
     */
    public function showLogin($role)
    {
        if (!in_array($role, ['admin', 'customer', 'staff'])) {
            abort(404);
        }

        return view('auth.login', compact('role'));
    }

    /**
     * Proses Login
     */
    public function login(Request $request, $role)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credential = [
            'email' => $request->email,
            'password' => $request->password,
            'role' => $role,
            'status' => true
        ];

        if (Auth::attempt($credential, $request->remember)) {

            $request->session()->regenerate();

            switch ($role) {

                case 'admin':
                    return redirect()->route('admin.dashboard');

                case 'customer':
                    return redirect()->route('customer.dashboard');

                case 'staff':
                    return redirect()->route('staff.dashboard');
            }
        }

        return back()->withInput()->with(
            'error',
            'Email atau Password salah.'
        );
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}