@extends('layouts.admin.app')

@section('title','Laporan Booking')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

    <h3>Laporan Booking</h3>

    <a href="{{ route('admin.reports.booking.pdf') }}"
       class="btn btn-danger">
        📄 Export PDF
    </a>

</div>

<table class="table table-bordered table-striped">

    <thead class="table-dark">

    <tr>

        <th>No</th>
        <th>Kode</th>
        <th>Customer</th>
        <th>Service</th>
        <th>Staff</th>
        <th>Tanggal</th>
        <th>Status</th>
        <th>Total</th>

    </tr>

    </thead>

    <tbody>

    @forelse($bookings as $booking)

    <tr>

        <td>{{ $loop->iteration }}</td>

        <td>{{ $booking->booking_code }}</td>

        <td>{{ $booking->customer->name ?? '-' }}</td>

        <td>{{ $booking->service->name ?? '-' }}</td>

        <td>{{ $booking->staff->name ?? 'Belum Diassign' }}</td>

        <td>{{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('d F Y') }}</td>

        <td>{{ $booking->status }}</td>

        <td>

            Rp {{ number_format($booking->total_price,0,',','.') }}

        </td>

    </tr>

    @empty

    <tr>

        <td colspan="8" class="text-center">

            Tidak ada data booking.

        </td>

    </tr>

    @endforelse

    </tbody>

</table>

@endsection