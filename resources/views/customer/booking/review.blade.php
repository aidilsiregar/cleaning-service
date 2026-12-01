@extends('layouts.customer.app')

@section('content')

<h2>Berikan Review</h2>

<form
action="{{ route('customer.review.store',$booking) }}"
method="POST">

@csrf

<div class="mb-3">

<label>Rating</label>

<select
name="rating"
class="form-control">

@for($i=5;$i>=1;$i--)

<option value="{{ $i }}">

{{ $i }} Bintang

</option>

@endfor

</select>

</div>

<div class="mb-3">

<label>Review</label>

<textarea
name="review"
class="form-control"
rows="5"></textarea>

</div>

<button class="btn btn-success">

Kirim Review

</button>

</form>

@endsection