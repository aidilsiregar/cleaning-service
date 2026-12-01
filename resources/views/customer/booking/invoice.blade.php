@extends('layouts.customer.app')

@section('title','Invoice')

@section('content')

<div class="container">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>Invoice Pembayaran</h3>

</div>

<div class="card-body">

<table class="table">

<tr>

<th width="35%">Invoice</th>

<td>{{ $payment->invoice_number }}</td>

</tr>

<tr>

<th>Kode Booking</th>

<td>{{ $booking->booking_code }}</td>

</tr>

<tr>

<th>Nama Customer</th>

<td>{{ $booking->customer_name }}</td>

</tr>

<tr>

<th>No HP</th>

<td>{{ $booking->customer_phone }}</td>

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

<th>Alamat</th>

<td>

{{ $booking->address }}

<br>

{{ $booking->city }}

{{ $booking->province }}

{{ $booking->postal_code }}

</td>

</tr>

<tr>

<th>Jumlah Ruangan</th>

<td>

{{ $booking->total_room }}

</td>

</tr>

<tr>

<th>Jumlah Kamar Mandi</th>

<td>

{{ $booking->total_bathroom }}

</td>

</tr>

<tr>

<th>Harga Service</th>

<td>

Rp {{ number_format($booking->service_price,0,',','.') }}

</td>

</tr>

<tr>

<th>Biaya Tambahan</th>

<td>

Rp {{ number_format($booking->additional_price,0,',','.') }}

</td>

</tr>

<tr>

<th>Diskon</th>

<td>

Rp {{ number_format($booking->discount,0,',','.') }}

</td>

</tr>

<tr class="table-success">

<th>Total Pembayaran</th>

<td>

<strong>

Rp {{ number_format($booking->total_price,0,',','.') }}

</strong>

</td>

</tr>

<tr>

<th>Status Booking</th>

<td>

<span class="badge bg-warning">

{{ $booking->status }}

</span>

</td>

</tr>

<tr>

<th>Status Pembayaran</th>

<td>

@if($payment)

<span class="badge bg-info">

{{ $payment->status }}

</span>

@else

<span class="badge bg-secondary">

Belum Ada Data

</span>

@endif

</td>

</tr>

</table>

<a

href="{{ route('customer.payment',$booking) }}"

class="btn btn-success">

Lanjut Pembayaran

</a>

</div>

</div>

</div>

@endsection