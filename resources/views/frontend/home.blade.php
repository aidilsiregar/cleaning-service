@extends('layouts.app')

@section('title','Cleaning Service')

@section('content')

@include('components.navbar')

@include('components.hero')

@include('components.services')

@include('components.why')

<div class="container py-5">

    <div class="text-center mb-5">
        <h2>Testimoni Pelanggan</h2>
        <p class="text-muted">
            Kepuasan pelanggan adalah prioritas utama kami.
        </p>
    </div>

    <div class="row">

        @forelse($reviews as $review)

            <div class="col-md-4 mb-4">

                <div class="card shadow-sm border-0 h-100">

                    <div class="card-body">

                        <div class="d-flex align-items-center mb-3">

                            @if($review->customer && $review->customer->avatar)
                                <img src="{{ asset('storage/'.$review->customer->avatar) }}"
                                     width="60"
                                     height="60"
                                     class="rounded-circle me-3"
                                     style="object-fit:cover;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($review->customer->name ?? 'Customer') }}&background=0D6EFD&color=fff"
                                     width="60"
                                     height="60"
                                     class="rounded-circle me-3">
                            @endif

                            <div>

                                <h5 class="mb-0">
                                    {{ $review->customer->name ?? 'Customer' }}
                                </h5>

                                <small class="text-muted">
                                    {{ optional($review->booking)->booking_code }}
                                </small>

                            </div>

                        </div>

                        <div class="mb-3">

                            @for($i=1;$i<=5;$i++)

                                @if($i <= $review->rating)
                                    ⭐
                                @else
                                    ☆
                                @endif

                            @endfor

                        </div>

                        @if($review->title)
                            <h6 class="fw-bold">
                                {{ $review->title }}
                            </h6>
                        @endif

                        <p class="text-muted">
                            {{ $review->review }}
                        </p>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="alert alert-info text-center">

                    Belum ada testimoni pelanggan.

                </div>

            </div>

        @endforelse

    </div>

</div>

@endsection