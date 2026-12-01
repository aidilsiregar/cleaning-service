@extends('layouts.customer.app')

@section('title','Riwayat Booking')

@section('content')

<h2 class="mb-4">Riwayat Booking</h2>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<a href="{{ route('customer.booking.create') }}"
class="btn btn-primary mb-3">
    + Booking Baru
</a>

<div class="card shadow-sm">

<div class="card-body">

<table class="table table-bordered table-hover align-middle">

<thead class="table-dark">

<tr>

<th>Kode</th>
<th>Invoice</th>
<th>Service</th>
<th>Tanggal</th>
<th>Status Booking</th>
<th>Status Pembayaran</th>
<th>Total</th>
<th>Countdown</th>
<th width="320">Aksi</th>

</tr>

</thead>

<tbody>

@forelse($bookings as $booking)

<tr>

<td>

<strong>

{{ $booking->booking_code }}

</strong>

</td>

<td>

@if($booking->payment)

{{ $booking->payment->invoice_number }}

@else

-

@endif

</td>

<td>

{{ $booking->service->name ?? '-' }}

</td>

<td>

{{ \Carbon\Carbon::parse($booking->booking_date)->format('d-m-Y') }}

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

<span class="badge bg-info">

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

@if($booking->payment_status=='Pending')

<span class="badge bg-warning">

Pending

</span>

@elseif($booking->payment_status=='Waiting Verification')

<span class="badge bg-info">

Verifikasi

</span>

@elseif($booking->payment_status=='Paid')

<span class="badge bg-success">

Lunas

</span>

@elseif($booking->payment_status=='Rejected')

<span class="badge bg-danger">

Ditolak

</span>

@elseif($booking->payment_status=='Expired')

<span class="badge bg-dark">

Expired

</span>

@endif

</td>

<td>

<strong>

Rp {{ number_format($booking->total_price,0,',','.') }}

</strong>

</td>

<td>

@if($booking->payment_status=='Pending')

<span
class="countdown"
data-time="{{ \Carbon\Carbon::parse($booking->expired_at)->format('Y-m-d H:i:s') }}">

-

</span>

@else

-

@endif

</td>

<td>

<a
href="{{ route('customer.booking.show',$booking) }}"
class="btn btn-primary btn-sm">

Detail

</a>

@if($booking->payment_status=='Pending')

<a
href="{{ route('customer.payment',$booking) }}"
class="btn btn-success btn-sm">

Bayar

</a>

@elseif($booking->payment_status=='Rejected')

<a
href="{{ route('customer.payment',$booking) }}"
class="btn btn-warning btn-sm">

Upload Lagi

</a>

@elseif($booking->payment_status=='Waiting Verification')

<span class="badge bg-info">

Menunggu Admin

</span>

@elseif($booking->payment_status=='Paid')

<span class="badge bg-success">

Lunas

</span>

@endif

@if($booking->status=='Completed')

<br><br>

<a
href="{{ route('customer.review',$booking) }}"
class="btn btn-dark btn-sm">

Review

</a>

@endif

</td>

</tr>

@empty

<tr>

<td colspan="9" class="text-center">

Belum ada data booking.

</td>

</tr>

@endforelse

</tbody>

</table>

{{ $bookings->links() }}

</div>

</div>

@endsection

@push('scripts')

<script>

document.querySelectorAll('.countdown').forEach(function(el){

let end=new Date(el.dataset.time).getTime();

let timer=setInterval(function(){

let now=new Date().getTime();

let diff=end-now;

if(diff<=0){

el.innerHTML='<span class="text-danger fw-bold">Expired</span>';

clearInterval(timer);

return;

}

let day=Math.floor(diff/(1000*60*60*24));

let hour=Math.floor((diff%(1000*60*60*24))/(1000*60*60));

let minute=Math.floor((diff%(1000*60*60))/(1000*60));

let second=Math.floor((diff%(1000*60))/1000);

el.innerHTML=

day+'h '+hour+'j '+minute+'m '+second+'d';

},1000);

});

</script>

@endpush