@extends('layouts.admin.app')

@section('title','Laporan Customer')

@section('content')

<div class="d-flex justify-content-between mb-3">

<h3>Laporan Customer</h3>

<a href="{{ route('admin.reports.customer.pdf') }}"
class="btn btn-danger">

📄 Export PDF

</a>

</div>

<table class="table table-bordered">

<thead class="table-dark">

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

@endsection