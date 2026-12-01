@extends('layouts.staff.app')

@section('content')

<h2 class="mb-4">

Detail Pekerjaan

</h2>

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

<div class="card shadow">

<div class="card-body">

<table class="table table-bordered">

<tr>
<th width="220">Kode Booking</th>
<td>{{ $booking->booking_code }}</td>
</tr>

<tr>
<th>Customer</th>
<td>{{ $booking->customer->name }}</td>
</tr>

<tr>
<th>No HP</th>
<td>{{ $booking->customer_phone }}</td>
</tr>

<tr>
<th>Layanan</th>
<td>{{ $booking->service->name }}</td>
</tr>

<tr>
<th>Alamat</th>
<td>{{ $booking->address }}</td>
</tr>

<tr>
<th>Kota</th>
<td>{{ $booking->city }}</td>
</tr>

<tr>
<th>Provinsi</th>
<td>{{ $booking->province }}</td>
</tr>

<tr>
<th>Kode Pos</th>
<td>{{ $booking->postal_code }}</td>
</tr>

<tr>
<th>Tanggal</th>
<td>{{ $booking->booking_date }}</td>
</tr>

<tr>
<th>Jam</th>
<td>{{ $booking->booking_time }}</td>
</tr>

<tr>
<th>Jumlah Ruangan</th>
<td>{{ $booking->total_room }}</td>
</tr>

<tr>
<th>Jumlah Kamar Mandi</th>
<td>{{ $booking->total_bathroom }}</td>
</tr>

<tr>
<th>Total Pembayaran</th>
<td>

Rp {{ number_format($booking->total_price,0,',','.') }}

</td>
</tr>

<tr>
<th>Metode Pembayaran</th>
<td>{{ $booking->payment_method }}</td>
</tr>

<tr>
<th>Status Pembayaran</th>
<td>

@if($booking->payment_status=='Paid')

<span class="badge bg-success">

Lunas

</span>

@elseif($booking->payment_status=='Waiting Verification')

<span class="badge bg-warning text-dark">

Waiting Verification

</span>

@elseif($booking->payment_status=='Rejected')

<span class="badge bg-danger">

Rejected

</span>

@else

<span class="badge bg-secondary">

Pending

</span>

@endif

</td>
</tr>

<tr>
<th>Status Pekerjaan</th>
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
</tr>

<tr>

<th>Catatan Customer</th>

<td>

{{ $booking->note ?: '-' }}

</td>

</tr>

</table>

<hr>

<h5>

Update Status Pekerjaan

</h5>

<form
action="{{ route('staff.jobs.status',$booking) }}"
method="POST">

@csrf
@method('PUT')

<div class="mb-3">

<select
name="status"
class="form-select">

<option value="On The Way"
{{ $booking->status=='On The Way'?'selected':'' }}>

On The Way

</option>

<option value="Cleaning"
{{ $booking->status=='Cleaning'?'selected':'' }}>

Cleaning

</option>

<option value="Completed"
{{ $booking->status=='Completed'?'selected':'' }}>

Completed

</option>

</select>

</div>

<button class="btn btn-success">

Update Status

</button>

<a
href="{{ route('staff.jobs.index') }}"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

@endsection