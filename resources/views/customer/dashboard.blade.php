@extends('layouts.customer.app')

@section('title','Dashboard')

@section('content')

<div class="container-fluid">

    <h2 class="mb-4">
        Dashboard Customer
    </h2>

    <div class="row">

        <div class="col-lg-3 col-md-6 mb-4">

            <div class="card shadow border-0">

                <div class="card-body">

                    <h6 class="text-muted">
                        Total Booking
                    </h6>

                    <h2 class="fw-bold text-primary">
                        {{ $totalBooking }}
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6 mb-4">

            <div class="card shadow border-0">

                <div class="card-body">

                    <h6 class="text-muted">
                        Booking Pending
                    </h6>

                    <h2 class="fw-bold text-warning">
                        {{ $pendingBooking }}
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6 mb-4">

            <div class="card shadow border-0">

                <div class="card-body">

                    <h6 class="text-muted">
                        Sedang Diproses
                    </h6>

                    <h2 class="fw-bold text-info">
                        {{ $processBooking }}
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6 mb-4">

            <div class="card shadow border-0">

                <div class="card-body">

                    <h6 class="text-muted">
                        Booking Selesai
                    </h6>

                    <h2 class="fw-bold text-success">
                        {{ $completedBooking }}
                    </h2>

                </div>

            </div>

        </div>

    </div>

    <div class="row">

        <div class="col-lg-8">

            <div class="card shadow border-0">

                <div class="card-header bg-primary text-white">

                    Booking Terbaru

                </div>

                <div class="card-body">

                    <table class="table table-hover">

                        <thead>

                        <tr>

                            <th>Kode</th>

                            <th>Layanan</th>

                            <th>Tanggal</th>

                            <th>Status</th>

                            <th></th>

                        </tr>

                        </thead>

                        <tbody>

                        @forelse($latestBooking as $booking)

                        <tr>

                            <td>{{ $booking->booking_code }}</td>

                            <td>{{ $booking->service->name }}</td>

                            <td>{{ $booking->booking_date }}</td>

                            <td>

                                <span class="badge bg-success">

                                    {{ $booking->status }}

                                </span>

                            </td>

                            <td>

                                <a href="{{ route('customer.booking.show',$booking) }}"
                                   class="btn btn-sm btn-primary">

                                    Detail

                                </a>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="5" class="text-center">

                                Belum ada booking.

                            </td>

                        </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card shadow border-0">

                <div class="card-header bg-success text-white">

                    Menu Cepat

                </div>

                <div class="card-body d-grid gap-2">

                    <a href="{{ route('customer.booking.create') }}"
                       class="btn btn-success">

                        Booking Baru

                    </a>

                    <a href="{{ route('customer.booking.index') }}"
                       class="btn btn-primary">

                        Riwayat Booking

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection