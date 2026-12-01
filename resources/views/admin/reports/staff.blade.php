@extends('layouts.admin.app')

@section('title','Laporan Staff')

@section('content')

<div class="d-flex justify-content-between mb-3">

<h3>Laporan Staff</h3>

<a href="{{ route('admin.reports.staff.pdf') }}"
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

@endsection