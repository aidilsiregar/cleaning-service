<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<style>

body{

    font-family: DejaVu Sans;

    font-size:11px;

}

h2{

    text-align:center;

}

table{

    width:100%;

    border-collapse:collapse;

}

th{

    background:#eeeeee;

}

table,th,td{

    border:1px solid black;

}

th,td{

    padding:6px;

    text-align:left;

}

</style>

</head>

<body>

<h2>

Laporan Booking Cleaning Service

</h2>

<table>

<thead>

<tr>

<th>No</th>

<th>Kode Booking</th>

<th>Customer</th>

<th>Service</th>

<th>Staff</th>

<th>Tanggal</th>

<th>Status</th>

<th>Total</th>

</tr>

</thead>

<tbody>

@foreach($bookings as $booking)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $booking->booking_code }}</td>

<td>{{ $booking->customer->name ?? '-' }}</td>

<td>{{ $booking->service->name ?? '-' }}</td>

<td>{{ $booking->staff->name ?? 'Belum Diassign' }}</td>

<td>{{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('d F Y') }}</td>

<td>{{ $booking->status }}</td>

<td>

Rp {{ number_format($booking->total_price,0,',','.') }}

</td>

</tr>

@endforeach

</tbody>

</table>

</body>

</html>