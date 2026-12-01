@extends('layouts.staff.app')

@section('content')

<h2 class="mb-4">Dashboard Staff</h2>

<div class="row">

<div class="col-md-3">

<div class="card">

<div class="card-body">

<h3>{{ $totalJob }}</h3>

Total Job

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<h3>{{ $pendingJob }}</h3>

Menunggu

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<h3>{{ $cleaningJob }}</h3>

Cleaning

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<h3>{{ $completedJob }}</h3>

Selesai

</div>

</div>

</div>

</div>

@endsection