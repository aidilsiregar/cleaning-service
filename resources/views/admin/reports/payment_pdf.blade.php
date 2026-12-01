<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<style>

body{

font-family: DejaVu Sans;
font-size:11px;

}

table{

width:100%;
border-collapse:collapse;

}

table,th,td{

border:1px solid black;

}

th{

background:#eeeeee;

}

th,td{

padding:6px;

}

h2{

text-align:center;

}

</style>

</head>

<body>

<h2>

Laporan Pembayaran Cleaning Service

</h2>

<table>

<thead>

<tr>

<th>No</th>
<th>Invoice</th>
<th>Booking</th>
<th>Customer</th>
<th>Service</th>
<th>Metode</th>
<th>Status</th>
<th>Jumlah</th>
<th>Tanggal Bayar</th>

</tr>

</thead>

<tbody>

@foreach($payments as $payment)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $payment->invoice_number }}</td>

<td>{{ $payment->booking->booking_code ?? '-' }}</td>

<td>{{ $payment->booking->customer->name ?? '-' }}</td>

<td>{{ $payment->booking->service->name ?? '-' }}</td>

<td>{{ $payment->payment_method }}</td>

<td>{{ $payment->status }}</td>

<td>

Rp {{ number_format($payment->amount,0,',','.') }}

</td>

<td>

{{ optional($payment->paid_at)->format('d-m-Y H:i') }}

</td>

</tr>

@endforeach

</tbody>

</table>

</body>

</html>