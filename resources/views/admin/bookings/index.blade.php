@extends('layouts.admin.app')

@section('title','Data Booking')

@section('content')

<h2 class="mb-3">Data Booking</h2>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

<a href="{{ route('admin.bookings.create') }}"
class="btn btn-primary mb-3">

Tambah Booking

</a>

<table class="table table-bordered table-hover align-middle">

<thead class="table-dark">

<tr>

<th>No</th>
<th>Kode</th>
<th>Customer</th>
<th>Service</th>
<th>Staff</th>
<th>Tanggal</th>
<th>Pembayaran</th>
<th>Status</th>
<th>Total</th>
<th width="260">Aksi</th>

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

@if($booking->staff)

<span class="badge bg-success">

{{ $booking->staff->name }}

</span>

@else

<span class="badge bg-secondary">

Belum Ditugaskan

</span>

@endif

</td>

<td>

{{ $booking->booking_date }}

<br>

<small>{{ $booking->booking_time }}</small>

</td>

<td>

@if($booking->payment_status=='Pending')

<span class="badge bg-secondary">

Pending

</span>

@elseif($booking->payment_status=='Waiting Verification')

<span class="badge bg-warning text-dark">

Waiting Verification

</span>

@elseif($booking->payment_status=='Paid')

<span class="badge bg-success">

Paid

</span>

@elseif($booking->payment_status=='Rejected')

<span class="badge bg-danger">

Rejected

</span>

@endif

</td>

<td>

@if($booking->status=='Pending')

<span class="badge bg-secondary">

Pending

</span>

@elseif($booking->status=='Confirmed')

<span class="badge bg-primary">

Confirmed

</span>

@elseif($booking->status=='Staff Assigned')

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

<span class="badge bg-danger">

Cancelled

</span>

@endif

</td>

<td>

Rp {{ number_format($booking->total_price,0,',','.') }}

</td>

<td>

<a
href="{{ route('admin.bookings.show',$booking) }}"
class="btn btn-info btn-sm">

Detail

</a>

@if($booking->payment_status=='Paid' && !$booking->staff_id)

<a
href="{{ route('admin.bookings.assign',$booking) }}"
class="btn btn-success btn-sm">

Assign

</a>

@endif

<a
href="{{ route('admin.bookings.edit',$booking) }}"
class="btn btn-warning btn-sm">

Edit

</a>

<form
action="{{ route('admin.bookings.destroy',$booking) }}"
method="POST"
style="display:inline">

@csrf
@method('DELETE')

<button
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin hapus booking?')">

Hapus

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="10" class="text-center">

Belum ada booking.

</td>

</tr>

@endforelse

</tbody>

</table>

{{ $bookings->links() }}

@endsection