@extends('layouts.admin.app')

@section('title','Tambah Booking')

@section('content')

<h2 class="mb-4">

Tambah Booking

</h2>

<form
action="{{ route('admin.bookings.store') }}"
method="POST">

@csrf

@include('admin.bookings.form')

</form>

@endsection