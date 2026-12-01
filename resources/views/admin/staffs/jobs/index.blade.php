@extends('layouts.staff.app')

@section('content')

<h2 class="mb-4">

Daftar Pekerjaan Saya

</h2>

@if(session('success'))
<div class="alert alert-success">

{{ session('success') }}

</div>
@endif

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>No</th>

<th>Kode Booking</th>

<th>Customer</th>

<th>Service</th>

<th>Tanggal</th>

<th>Pembayaran</th>

<th>Status</th>

<th width="120">Aksi</th>

</tr>

</thead>

<tbody>

@forelse($bookings as $booking)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $booking->booking_code }}</td>

<td>{{ $booking->customer->name }}</td>

<td>{{ $booking->service->name }}</td>

<td>

{{ $booking->booking_date }}

<br>

<small>{{ $booking->booking_time }}</small>

</td>

<td>

@if($booking->payment_status=='Paid')

<span class="badge bg-success">

Lunas

</span>

@elseif($booking->payment_status=='Waiting Verification')

<span class="badge bg-warning text-dark">

Verifikasi

</span>

@elseif($booking->payment_status=='Rejected')

<span class="badge bg-danger">

Ditolak

</span>

@else

<span class="badge bg-secondary">

Pending

</span>

@endif

</td>

<td>

@if($booking->status=='Staff Assigned')

<span class="badge bg-info">

Staff Assigned

</span>

@elseif($booking->status=='On The Way')

<span class="badge bg-warning text-dark">

On The Way

</span>

@elseif($booking->status=='Cleaning')

<span class="badge bg-primary">

Cleaning

</span>

@elseif($booking->status=='Completed')

<span class="badge bg-success">

Completed

</span>

@else

<span class="badge bg-secondary">

{{ $booking->status }}

</span>

@endif

</td>

<td>

<a
href="{{ route('staff.jobs.show',$booking) }}"
class="btn btn-primary btn-sm">

Detail

</a>

</td>

</tr>

@empty

<tr>

<td colspan="8" class="text-center">

Belum ada pekerjaan.

</td>

</tr>

@endforelse

</tbody>

</table>

{{ $bookings->links() }}

@endsection