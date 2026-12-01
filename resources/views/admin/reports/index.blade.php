@extends('layouts.admin.app')

@section('title','Laporan')

@section('content')

<h2 class="mb-4">Laporan Booking</h2>

<form method="GET" class="row mb-4">

    <div class="col-md-4">
        <input
            type="date"
            name="start_date"
            value="{{ request('start_date') }}"
            class="form-control">
    </div>

    <div class="col-md-4">
        <input
            type="date"
            name="end_date"
            value="{{ request('end_date') }}"
            class="form-control">
    </div>

    <div class="col-md-4">

        <button class="btn btn-primary">

            Filter

        </button>

    </div>

</form>

<div class="row">

    <div class="col-md-3 mb-3">
        <a href="{{ route('admin.reports.booking.pdf') }}"
           class="btn btn-danger w-100">
            📄 Export Booking PDF
        </a>
    </div>

    <div class="col-md-3 mb-3">
        <a href="{{ route('admin.reports.payment.pdf') }}"
           class="btn btn-danger w-100">
            📄 Export Payment PDF
        </a>
    </div>

    <div class="col-md-3 mb-3">
        <a href="{{ route('admin.reports.customer.pdf') }}"
           class="btn btn-danger w-100">
            📄 Export Customer PDF
        </a>
    </div>

    <div class="col-md-3 mb-3">
        <a href="{{ route('admin.reports.staff.pdf') }}"
           class="btn btn-danger w-100">
            📄 Export Staff PDF
        </a>
    </div>

</div>

<div class="row mb-4">

<div class="col-md-3">

<div class="card">

<div class="card-body">

<h3>{{ $totalBooking }}</h3>

<p>Total Booking</p>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<h3>{{ $completedBooking }}</h3>

<p>Booking Selesai</p>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<h3>{{ $pendingBooking }}</h3>

<p>Booking Pending</p>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<h3>

Rp {{ number_format($totalIncome,0,',','.') }}

</h3>

<p>Total Pendapatan</p>

</div>

</div>

</div>

</div>

<table class="table table-bordered">

<thead class="table-dark">

<tr>

<th>Kode</th>

<th>Customer</th>

<th>Service</th>

<th>Staff</th>

<th>Tanggal</th>

<th>Total</th>

<th>Status</th>

</tr>

</thead>

<tbody>

@foreach($bookings as $booking)

<tr>

<td>{{ $booking->booking_code }}</td>

<td>{{ $booking->customer->name }}</td>

<td>{{ $booking->service->name }}</td>

<td>{{ $booking->staff->name ?? '-' }}</td>

<td>{{ $booking->booking_date }}</td>

<td>

Rp {{ number_format($booking->total_price,0,',','.') }}

</td>

<td>

{{ $booking->status }}

</td>

</tr>

@endforeach

</tbody>

</table>

@endsection