@extends('layouts.admin.app')

@section('title','Data Pembayaran')

@section('content')

<h2 class="mb-4">Verifikasi Pembayaran</h2>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<table class="table table-bordered table-hover align-middle">

<thead class="table-dark">

<tr>

<th>Invoice</th>

<th>Customer</th>

<th>Service</th>

<th>Total</th>

<th>Status</th>

<th>Bukti Transfer</th>

<th width="180">Aksi</th>

</tr>

</thead>

<tbody>

@forelse($payments as $payment)

<tr>

<td>
{{ $payment->invoice_number }}
</td>

<td>

<b>{{ $payment->booking->customer->name }}</b>

<br>

<small>{{ $payment->booking->customer->phone }}</small>

</td>

<td>

{{ $payment->booking->service->name }}

</td>

<td>

Rp {{ number_format($payment->amount,0,',','.') }}

</td>

<td>

@if($payment->status=='Pending')

<span class="badge bg-secondary">
Pending
</span>

@elseif($payment->status=='Waiting Verification')

<span class="badge bg-warning text-dark">
Waiting Verification
</span>

@elseif($payment->status=='Paid')

<span class="badge bg-success">
Paid
</span>

@else

<span class="badge bg-danger">
Rejected
</span>

@endif

</td>

<td>

@if($payment->payment_proof)

<a
href="{{ asset('storage/'.$payment->payment_proof) }}"
target="_blank"
class="btn btn-info btn-sm">

Lihat Bukti

</a>

@else

-

@endif

</td>

<td>

@if($payment->status=='Waiting Verification')

<form
action="{{ route('admin.payments.verify',$payment) }}"
method="POST"
class="d-inline">

@csrf
@method('PUT')

<button
class="btn btn-success btn-sm">

Terima

</button>

</form>

<form
action="{{ route('admin.payments.reject',$payment) }}"
method="POST"
class="d-inline">

@csrf
@method('PUT')

<button
class="btn btn-danger btn-sm">

Tolak

</button>

</form>

@elseif($payment->status=='Paid')

<span class="text-success">
✔ Sudah Diverifikasi
</span>

@else

-

@endif

</td>

</tr>

@empty

<tr>

<td colspan="7" class="text-center">

Belum ada pembayaran.

</td>

</tr>

@endforelse

</tbody>

</table>

{{ $payments->links() }}

@endsection