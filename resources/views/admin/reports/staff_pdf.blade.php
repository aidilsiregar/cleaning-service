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

Laporan Staff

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

@foreach($staffs as $staff)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $staff->name }}</td>

<td>{{ $staff->email }}</td>

<td>{{ $staff->phone }}</td>

</tr>

@endforeach

</tbody>

</table>

</body>

</html>