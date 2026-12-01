@extends('layouts.admin.app')

@section('title','Detail Booking')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="fw-bold">
            Detail Booking
        </h3>

        <a href="{{ route('admin.bookings.index') }}"
           class="btn btn-secondary">

            ← Kembali

        </a>

    </div>

    <div class="row">

        {{-- KIRI --}}

        <div class="col-lg-8">

            <div class="card shadow-sm mb-4">

                <div class="card-header bg-primary text-white">

                    <strong>Informasi Booking</strong>

                </div>

                <div class="card-body">

                    <table class="table table-borderless">

                        <tr>
                            <th width="230">Kode Booking</th>
                            <td>{{ $booking->booking_code }}</td>
                        </tr>

                        <tr>
                            <th>Customer</th>
                            <td>{{ $booking->customer_name }}</td>
                        </tr>

                        <tr>
                            <th>No HP</th>
                            <td>{{ $booking->customer_phone }}</td>
                        </tr>

                        <tr>
                            <th>Layanan</th>
                            <td>{{ $booking->service->name }}</td>
                        </tr>

                        <tr>
                            <th>Staff</th>
                            <td>{{ $booking->staff->name ?? 'Belum Ditentukan' }}</td>
                        </tr>

                        <tr>
                            <th>No HP Staff</th>
                            <td>{{ $booking->staff->phone ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Tanggal</th>
                            <td>{{ $booking->booking_date }}</td>
                        </tr>

                        <tr>
                            <th>Jam</th>
                            <td>{{ $booking->booking_time }}</td>
                        </tr>

                        <tr>
                            <th>Alamat</th>
                            <td>

                                {{ $booking->address }}

                                <br>

                                {{ $booking->city }},
                                {{ $booking->province }}

                            </td>

                        </tr>

                        <tr>
                            <th>Total Ruangan</th>
                            <td>{{ $booking->total_room }}</td>
                        </tr>

                        <tr>
                            <th>Total Kamar Mandi</th>
                            <td>{{ $booking->total_bathroom }}</td>
                        </tr>

                        <tr>
                            <th>Estimasi</th>
                            <td>{{ $booking->estimated_duration }} Menit</td>
                        </tr>

                        <tr>
                            <th>Total Pembayaran</th>
                            <td>

                                <strong>

                                    Rp {{ number_format($booking->total_price,0,',','.') }}

                                </strong>

                            </td>

                        </tr>

                        <tr>
                            <th>Status Booking</th>
                            <td>

                                <span class="badge bg-primary">

                                    {{ $booking->status }}

                                </span>

                            </td>

                        </tr>

                        <tr>
                            <th>Status Pembayaran</th>
                            <td>

                                @if($booking->payment_status=='Pending')

                                    <span class="badge bg-warning">

                                        Pending

                                    </span>

                                @elseif($booking->payment_status=='Waiting Verification')

                                    <span class="badge bg-info">

                                        Waiting Verification

                                    </span>

                                @elseif($booking->payment_status=='Paid')

                                    <span class="badge bg-success">

                                        Paid

                                    </span>

                                @else

                                    <span class="badge bg-danger">

                                        {{ $booking->payment_status }}

                                    </span>

                                @endif

                            </td>

                        </tr>

                    </table>

                </div>

            </div>

            @if($booking->payment && $booking->payment->payment_proof)

            <div class="card shadow-sm mb-4">

                <div class="card-header bg-success text-white">

                    Bukti Pembayaran

                </div>

                <div class="card-body text-center">

                    <img
                        src="{{ asset('storage/'.$booking->payment->payment_proof) }}"
                        class="img-fluid rounded border"
                        style="max-height:450px;">

                </div>

            </div>

            @endif

            @if($booking->before_photo)

            <div class="card shadow-sm mb-4">

                <div class="card-header bg-secondary text-white">

                    Foto Sebelum Cleaning

                </div>

                <div class="card-body text-center">

                    <img
                        src="{{ asset('storage/'.$booking->before_photo) }}"
                        class="img-fluid rounded border">

                </div>

            </div>

            @endif

            @if($booking->after_photo)

            <div class="card shadow-sm mb-4">

                <div class="card-header bg-success text-white">

                    Foto Sesudah Cleaning

                </div>

                <div class="card-body text-center">

                    <img
                        src="{{ asset('storage/'.$booking->after_photo) }}"
                        class="img-fluid rounded border">

                </div>

            </div>

            @endif

        </div>

        {{-- KANAN --}}

        <div class="col-lg-4">

            <div class="card shadow-sm mb-4">

                <div class="card-header bg-dark text-white">

                    Progress Booking

                </div>

                <div class="card-body">

                    @php

                        $steps = [

                            'Pending'=>'Booking dibuat',

                            'Confirmed'=>'Booking dikonfirmasi',

                            'Staff Assigned'=>'Petugas ditugaskan',

                            'On The Way'=>'Petugas menuju lokasi',

                            'Cleaning'=>'Sedang membersihkan',

                            'Completed'=>'Pekerjaan selesai'

                        ];

                    @endphp

                    @foreach($steps as $status=>$text)

                        @if($booking->status==$status)

                            <div class="alert alert-primary">

                                <strong>{{ $text }}</strong>

                                <br>

                                Status Saat Ini

                            </div>

                        @elseif(array_search($booking->status,array_keys($steps))
                            >
                            array_search($status,array_keys($steps)))

                            <div class="alert alert-success">

                                ✔ {{ $text }}

                            </div>

                        @else

                            <div class="alert alert-light">

                                ○ {{ $text }}

                            </div>

                        @endif

                    @endforeach

                </div>

            </div>

            @if($booking->started_at)

            <div class="card shadow-sm mb-4">

                <div class="card-header bg-info text-white">

                    Waktu Pengerjaan

                </div>

                <div class="card-body">

                    <p>

                        <strong>Mulai :</strong>

                        <br>

                        {{ $booking->started_at }}

                    </p>

                    <hr>

                    <p>

                        <strong>Selesai :</strong>

                        <br>

                        {{ $booking->finished_at ?? '-' }}

                    </p>

                </div>

            </div>

            @endif

            @if($booking->staff_note)

            <div class="card shadow-sm mb-4">

                <div class="card-header bg-warning">

                    Catatan Petugas

                </div>

                <div class="card-body">

                    {{ $booking->staff_note }}

                </div>

            </div>

            @endif

            @if($booking->review)

            <div class="card shadow-sm">

                <div class="card-header bg-success text-white">

                    Review Customer

                </div>

                <div class="card-body">

                    <h5>

                        {{ $booking->review->customer->name }}

                    </h5>

                    <p class="text-warning">

                        @for($i=1;$i<=$booking->review->rating;$i++)
                            ⭐
                        @endfor

                    </p>

                    <p>

                        {{ $booking->review->review }}

                    </p>

                </div>

            </div>

            @endif

        </div>

    </div>

</div>

@endsection