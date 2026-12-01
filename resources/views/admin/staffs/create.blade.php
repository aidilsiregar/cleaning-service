@extends('layouts.admin.app')

@section('title','Tambah Staff')

@section('content')

<h2 class="mb-4">Tambah Staff</h2>

<form action="{{ route('admin.staffs.store') }}"
      method="POST">

@csrf

@include('admin.staffs.form')

</form>

@endsection