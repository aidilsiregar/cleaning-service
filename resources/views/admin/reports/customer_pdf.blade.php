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

Laporan Customer

</h2>

<table>

<thead>

<tr>

<th>No</th>
<th>Nama</th>
<th>Email</th>
<th>No HP</th>

</tr>

</thead>

<tbody>

@foreach($customers as $customer)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $customer->name }}</td>

<td>{{ $customer->email }}</td>

<td>{{ $customer->phone }}</td>

</tr>

@endforeach

</tbody>

</table>

</body>

</html>