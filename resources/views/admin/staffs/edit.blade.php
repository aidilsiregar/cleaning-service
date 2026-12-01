@extends('layouts.admin.app')

@section('title','Edit Staff')

@section('content')

<h2 class="mb-4">Edit Staff</h2>

<form action="{{ route('admin.staffs.update',$staff) }}"
      method="POST">

@csrf
@method('PUT')

@include('admin.staffs.form')

</form>

@endsection