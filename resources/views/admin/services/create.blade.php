@extends('layouts.admin.app')

@section('title','Tambah Service')

@section('content')

<h2>Tambah Service</h2>

<form action="{{ route('admin.services.store') }}"
      method="POST"
      enctype="multipart/form-data">
    @csrf

    @include('admin.services.form')

</form>

@endsection