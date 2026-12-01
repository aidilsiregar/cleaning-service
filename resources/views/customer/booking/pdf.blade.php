<!DOCTYPE html>
<html>

<head>
<meta charset="utf-8">

<style>

body{
    font-family: DejaVu Sans,sans-serif;
    font-size:12px;
    color:#333;
    position:relative;
}

.watermark{
    position:fixed;
    top:250px;
    left:120px;
    font-size:90px;
    color:#dcdcdc;
    transform:rotate(-30deg);
    opacity:.25;
}

table{
    width:100%;
    border-collapse:collapse;
}

td{
    padding:6px;
}

.info td{
    border:none;
}

.detail{
    margin-top:20px;
}

.detail th{
    background:#0d6efd;
    color:white;
    border:1px solid #ccc;
    padding:8px;
}

.detail td{
    border:1px solid #ccc;
    padding:8px;
}

.total{
    margin-top:20px;
}

.total td{
    border:1px solid #ccc;
    padding:8px;
}

.footer{
    margin-top:50px;
    font-size:11px;
    color:#666;
    text-align:center;
}

</style>

</head>

<body>

<div class="watermark">

@if($booking->payment_status=='Paid')

PAID

@else

UNPAID

@endif

</div>

<table>

<tr>

<td width="70">

<h1 style="color:#0d6efd;margin:0;">
🧹
</h1>

</td>

<td>

<h2 style="margin:0;color:#0d6efd;">

CLEANING SERVICE

</h2>

Jl. Pajajaran No.123 Bogor

<br>

0812-3456-7890

<br>

support@cleaningservice.com

</td>

<td align="right">

<h1 style="color:#198754">

INVOICE

</h1>

</td>

</tr>

</table>

<hr>

<table class="info">

<tr>

<td width="180"><strong>Nomor Invoice</strong></td>

<td>: {{ $payment->invoice_number }}</td>

</tr>

<tr>

<td><strong>Kode Booking</strong></td>

<td>: {{ $booking->booking_code }}</td>

</tr>

<tr>

<td><strong>Tanggal Invoice</strong></td>

<td>: {{ date('d F Y') }}</td>

</tr>

<tr>

<td><strong>Status Pembayaran</strong></td>

<td>: {{ $booking->payment_status }}</td>

</tr>

</table>

<hr>

<h3>Data Customer</h3>

<table class="info">

<tr>

<td width="180">Nama</td>

<td>: {{ $booking->customer_name }}</td>

</tr>

<tr>

<td>Telepon</td>

<td>: {{ $booking->customer_phone }}</td>

</tr>

<tr>

<td>Alamat</td>

<td>

: {{ $booking->address }}

<br>

{{ $booking->city }}, {{ $booking->province }}

</td>

</tr>

</table>

<br>

<h3>Data Staff</h3>

<table class="info">

<tr>

<td width="180">Petugas</td>

<td>

: {{ $booking->staff->name ?? 'Belum Ditentukan' }}

</td>

</tr>

</table>

<table class="detail">

<thead>

<tr>

<th>Layanan</th>

<th>Tanggal</th>

<th>Jam</th>

<th>Harga</th>

</tr>

</thead>

<tbody>

<tr>

<td>

{{ $booking->service->name }}

</td>

<td>

{{ \Carbon\Carbon::parse($booking->booking_date)->format('d-m-Y') }}

</td>

<td>

{{ $booking->booking_time }}

</td>

<td>

Rp {{ number_format($booking->service_price,0,',','.') }}

</td>

</tr>

</tbody>

</table>

<br>

<table class="total">

<tr>

<td width="70%">

Harga Layanan

</td>

<td align="right">

Rp {{ number_format($booking->service_price,0,',','.') }}

</td>

</tr>

<tr>

<td>

Biaya Tambahan

</td>

<td align="right">

Rp {{ number_format($booking->additional_price,0,',','.') }}

</td>

</tr>

<tr>

<td>

Diskon

</td>

<td align="right">

Rp {{ number_format($booking->discount,0,',','.') }}

</td>

</tr>

<tr style="font-weight:bold;background:#f2f2f2;">

<td>

TOTAL

</td>

<td align="right">

Rp {{ number_format($booking->total_price,0,',','.') }}

</td>

</tr>

</table>

<br><br>

<table>

<tr>

<td>

Terima kasih telah menggunakan layanan Cleaning Service.

</td>

<td align="right">

</td>

</tr>

</table>

<br><br><br>

<div class="footer">

Dokumen ini dibuat secara otomatis oleh Sistem Cleaning Service.

</div>

</body>

</html>