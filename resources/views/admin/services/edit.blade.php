@extends('layouts.admin.app')

@section('title','Edit Service')

@section('content')

<h2>Edit Service</h2>

<form action="{{ route('admin.services.update', $service) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    @include('admin.services.form')

</form>

@endsection