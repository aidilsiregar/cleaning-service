@extends('layouts.admin.app')

@section('title','Edit Booking')

@section('content')

<h2 class="mb-4">

Edit Booking

</h2>

<form
action="{{ route('admin.bookings.update',$booking) }}"
method="POST">

@csrf
@method('PUT')

@include('admin.bookings.form')

</form>

@endsection