@extends('layouts.admin.app')

@section('title','Edit Customer')

@section('content')

<h2 class="mb-4">

Edit Customer

</h2>

<form
    action="{{ route('admin.customers.update',$customer) }}"
    method="POST">

    @csrf
    @method('PUT')

    @include('admin.customers.form')

</form>

@endsection