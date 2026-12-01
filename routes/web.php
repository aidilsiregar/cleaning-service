<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\BookingController as CustomerBookingController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Controllers\Staff\JobController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Customer\NotificationController;

/*
|--------------------------------------------------------------------------
| Landing Page
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| Login
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {

    Route::get('/login', [LoginController::class, 'showLogin'])
        ->defaults('role', 'admin')
        ->name('admin.login');

    Route::post('/login', [LoginController::class, 'login'])
        ->defaults('role', 'admin');

});

Route::prefix('customer')->group(function () {

    Route::get('/login', [LoginController::class, 'showLogin'])
        ->defaults('role', 'customer')
        ->name('customer.login');

    Route::post('/login', [LoginController::class, 'login'])
        ->defaults('role', 'customer');

});

Route::prefix('staff')->group(function () {

    Route::get('/login', [LoginController::class, 'showLogin'])
        ->defaults('role', 'staff')
        ->name('staff.login');

    Route::post('/login', [LoginController::class, 'login'])
        ->defaults('role', 'staff');

});

/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function(){

        Route::get('/dashboard',
            [DashboardController::class,'index']
        )->name('dashboard');

        Route::get(
            'bookings/{booking}/assign',
            [BookingController::class,'assign']
        )->name('bookings.assign');

        Route::put(
            'bookings/{booking}/assign',
            [BookingController::class,'assignStore']
        )->name('bookings.assign.store');

        Route::put(
            'payments/{payment}/verify',
            [PaymentController::class,'verify']
        )->name('payments.verify');

        Route::put(
            'payments/{payment}/reject',
            [PaymentController::class,'reject']
        )->name('payments.reject');

        Route::get(
            '/reports/bookings',
            [ReportController::class,'booking']
        )->name('reports.booking');

        Route::get(
            '/reports/payments',
            [ReportController::class,'payment']
        )->name('reports.payment');

        Route::get(
            '/reports/customers',
            [ReportController::class,'customer']
        )->name('reports.customer');

        Route::get(
            '/reports/staffs',
            [ReportController::class,'staff']
        )->name('reports.staff');

        Route::get(
            '/reports/bookings/pdf',
            [ReportController::class,'bookingPdf']
        )->name('reports.booking.pdf');

        Route::get(
            '/reports/payments/pdf',
            [ReportController::class,'paymentPdf']
        )->name('reports.payment.pdf');

        Route::get(
            '/reports/customers/pdf',
            [ReportController::class,'customerPdf']
        )->name('reports.customer.pdf');

        Route::get(
            '/reports/staffs/pdf',
            [ReportController::class,'staffPdf']
        )->name('reports.staff.pdf');

        Route::resource('services', ServiceController::class);
        Route::resource('customers', UserController::class);
        Route::resource('staffs', StaffController::class);
        Route::resource('bookings', BookingController::class);
        Route::resource('payments', PaymentController::class);
});

/*
|--------------------------------------------------------------------------
| CUSTOMER
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function(){

        Route::get(
            '/dashboard',
            [CustomerDashboardController::class, 'index']
        )->name('dashboard');

        Route::get(
            '/profile',
            [CustomerDashboardController::class,'profile']
        )->name('profile');

        Route::put(
            '/profile',
            [CustomerDashboardController::class,'updateProfile']
        )->name('profile.update');

        Route::put(
            '/profile/password',
            [CustomerDashboardController::class,'updatePassword']
        )->name('profile.password');

        Route::get(
            '/booking',
            [CustomerBookingController::class,'index']
        )->name('booking.index');

        Route::get(
            '/booking/create',
            [CustomerBookingController::class,'create']
        )->name('booking.create');

        Route::get(
            '/booking/{booking}',
            [CustomerBookingController::class,'show']
        )->name('booking.show');

        Route::get(
            '/booking/{booking}/invoice',
            [CustomerBookingController::class,'invoice']
        )->name('booking.invoice');

        Route::post(
            '/booking',
            [CustomerBookingController::class,'store']
        )->name('booking.store');

        Route::get(
            '/payment/{booking}',
            [CustomerBookingController::class, 'payment']
        )->name('payment');

        Route::post(
            '/payment/{booking}',
            [CustomerBookingController::class, 'paymentStore']
        )->name('payment.store');

        Route::get(
            '/review/{booking}',
            [CustomerBookingController::class,'review']
        )->name('review');

        Route::post(
            '/review/{booking}',
            [CustomerBookingController::class,'reviewStore']
        )->name('review.store');

        Route::get(
            '/notifications',
            [NotificationController::class,'index']
        )->name('notifications');

        Route::get(
            '/notifications/read-all',
            [NotificationController::class,'readAll']
        )->name('notifications.readAll');

        Route::get(
            '/notifications/{id}',
            [NotificationController::class,'read']
        )->name('notifications.read');

});

/*
|--------------------------------------------------------------------------
| STAFF
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:staff'])
    ->prefix('staff')
    ->name('staff.')
    ->group(function(){

        Route::get(
            '/dashboard',
            [StaffDashboardController::class,'index']
        )->name('dashboard');

        Route::get(
            '/jobs',
            [JobController::class,'index']
        )->name('jobs.index');

        Route::get(
            '/jobs/{booking}',
            [JobController::class,'show']
        )->name('jobs.show');

        Route::put(
            '/jobs/{booking}/status',
            [JobController::class,'updateStatus']
        )->name('jobs.status');

});