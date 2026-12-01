@extends('layouts.customer.app')

@section('content')

<div class="container">

<h2 class="mb-4">

Pembayaran Booking

</h2>

<div class="row">

<div class="col-lg-7">

<div class="card shadow mb-4">

<div class="card-header bg-primary text-white">

Informasi Pembayaran

</div>

<div class="card-body">

<table class="table">

<tr>

<th width="180">

Invoice

</th>

<td>

{{ $payment->invoice_number }}

</td>

</tr>

<tr>

<th>

Kode Booking

</th>

<td>

{{ $booking->booking_code }}

</td>

</tr>

<tr>

<th>

Service

</th>

<td>

{{ $booking->service->name }}

</td>

</tr>

<tr>

<th>

Total Bayar

</th>

<td>

<h4 class="text-success">

Rp {{ number_format($payment->amount,0,',','.') }}

</h4>

</td>

</tr>

<tr>

<th>

Batas Pembayaran

</th>

<td>

<span id="countdown"
class="fw-bold text-danger">

Loading...

</span>

</td>

</tr>

</table>

</div>

</div>

<div class="card shadow">

<div class="card-header bg-success text-white">

Transfer Bank

</div>

<div class="card-body">

<div class="mb-3">

<label>

Bank BCA

</label>

<div class="input-group">

<input
type="text"
id="bca"
class="form-control"
value="1234567890"
readonly>

<button
class="btn btn-outline-primary"
onclick="copyText('bca')">

Copy

</button>

</div>

<small>

a.n Cleaning Service Indonesia

</small>

</div>

<div class="mb-3">

<label>

Bank Mandiri

</label>

<div class="input-group">

<input
type="text"
id="mandiri"
class="form-control"
value="9876543210"
readonly>

<button
class="btn btn-outline-primary"
onclick="copyText('mandiri')">

Copy

</button>

</div>

<small>

a.n Cleaning Service Indonesia

</small>

</div>

<div class="mb-3">

<label>

Bank BNI

</label>

<div class="input-group">

<input
type="text"
id="bni"
class="form-control"
value="1122334455"
readonly>

<button
class="btn btn-outline-primary"
onclick="copyText('bni')">

Copy

</button>

</div>

<small>

a.n Cleaning Service Indonesia

</small>

</div>

<div class="mb-3">

<label>

Bank BRI

</label>

<div class="input-group">

<input
type="text"
id="bri"
class="form-control"
value="5566778899"
readonly>

<button
class="btn btn-outline-primary"
onclick="copyText('bri')">

Copy

</button>

</div>

<small>

a.n Cleaning Service Indonesia

</small>

</div>

</div>

</div>

</div>

<div class="col-lg-5">

<div class="card shadow">

<div class="card-header bg-warning">

Upload Bukti Pembayaran

</div>

<div class="card-body">

<form
action="{{ route('customer.payment.store',$booking) }}"
method="POST"
enctype="multipart/form-data">

@csrf

<div class="mb-3">

<label>

Nama Pengirim

</label>

<input
type="text"
name="sender_name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>

Upload Bukti Transfer

</label>

<input
type="file"
name="payment_proof"
class="form-control"
required>

</div>

<button
class="btn btn-success w-100">

Kirim Bukti Pembayaran

</button>

</form>

</div>

</div>

</div>

</div>

</div>

<script>

function copyText(id){

let copy=document.getElementById(id);

copy.select();

copy.setSelectionRange(0,99999);

navigator.clipboard.writeText(copy.value);

alert("Nomor rekening berhasil disalin.");

}

let countDownDate=new Date("{{ $booking->expired_at }}").getTime();

let x=setInterval(function(){

let now=new Date().getTime();

let distance=countDownDate-now;

if(distance<0){

document.getElementById("countdown").innerHTML="EXPIRED";

clearInterval(x);

return;

}

let h=Math.floor(distance/(1000*60*60));

let m=Math.floor((distance%(1000*60*60))/(1000*60));

let s=Math.floor((distance%(1000*60))/1000);

document.getElementById("countdown").innerHTML=h+" Jam "+m+" Menit "+s+" Detik";

},1000);

</script>

@endsection