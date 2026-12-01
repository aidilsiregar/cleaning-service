@extends('layouts.admin.app')

@section('title','Tambah Customer')

@section('content')

<h2 class="mb-4">

Tambah Customer

</h2>

<form
    action="{{ route('admin.customers.store') }}"
    method="POST">

    @csrf

    @include('admin.customers.form')

</form>

@endsection