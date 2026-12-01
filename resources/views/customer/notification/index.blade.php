@extends('layouts.customer.app')

@section('title','Notifikasi')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="fw-bold">

            Notifikasi

        </h3>

        <form method="POST"
              action="{{ route('customer.notifications.readall') }}">

            @csrf
            @method('PUT')

            <button class="btn btn-primary">

                Tandai Semua Dibaca

            </button>

        </form>

    </div>

    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif

    @forelse($notifications as $notification)

        <div class="card shadow-sm mb-3">

            <div class="card-body">

                <div class="d-flex justify-content-between">

                    <div>

                        <h5>

                            {{ $notification->title }}

                        </h5>

                        <p class="mb-2">

                            {{ $notification->message }}

                        </p>

                        <small class="text-muted">

                            {{ $notification->created_at->diffForHumans() }}

                        </small>

                    </div>

                    <div>

                        @if(!$notification->is_read)

                        <form method="POST"
                              action="{{ route('customer.notifications.read',$notification->id) }}">

                            @csrf
                            @method('PUT')

                            <button class="btn btn-success btn-sm">

                                Tandai Dibaca

                            </button>

                        </form>

                        @else

                        <span class="badge bg-secondary">

                            Sudah Dibaca

                        </span>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    @empty

        <div class="alert alert-info">

            Belum ada notifikasi.

        </div>

    @endforelse

    <div class="mt-3">

        {{ $notifications->links() }}

    </div>

</div>

@endsection