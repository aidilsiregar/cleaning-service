@extends('layouts.admin.app')

@section('title','Assign Staff')

@section('content')

<h2 class="mb-4">Assign Staff</h2>

<div class="card">

<div class="card-body">

<h5>Booking</h5>

<table class="table">

<tr>
<td>Kode Booking</td>
<td>{{ $booking->booking_code }}</td>
</tr>

<tr>
<td>Customer</td>
<td>{{ $booking->customer->name }}</td>
</tr>

<tr>
<td>Service</td>
<td>{{ $booking->service->name }}</td>
</tr>

<tr>
<td>Total</td>
<td>Rp {{ number_format($booking->total_price,0,',','.') }}</td>
</tr>

</table>

<form
method="POST"
action="{{ route('admin.bookings.assign.store',$booking) }}">

@csrf
@method('PUT')

<div class="mb-3">

<label>Pilih Staff</label>

<select
name="staff_id"
class="form-control">

@foreach($staffs as $staff)

<option value="{{ $staff->id }}">

{{ $staff->name }}

</option>

@endforeach

</select>

</div>

<button class="btn btn-success">

Assign Staff

</button>

<a
href="{{ route('admin.bookings.index') }}"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

@endsection