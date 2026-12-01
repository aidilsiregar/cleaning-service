@extends('layouts.customer.app')

@section('title', 'Detail Booking')

@section('content')

    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold">
                Detail Booking
            </h3>

            <a href="{{ route('customer.booking.index') }}" class="btn btn-secondary">
                ← Kembali
            </a>
        </div>

        <div class="row">

            {{-- ================= LEFT ================= --}}
            <div class="col-lg-8">

                {{-- INFORMASI BOOKING --}}
                <div class="card shadow-sm mb-4">

                    <div class="card-header bg-primary text-white">
                        <strong>Informasi Booking</strong>
                    </div>

                    <div class="card-body">

                        <table class="table table-borderless">

                            <tr>
                                <th width="220">Kode Booking</th>
                                <td>{{ $booking->booking_code }}</td>
                            </tr>

                            <tr>
                                <th>Layanan</th>
                                <td>{{ $booking->service->name }}</td>
                            </tr>

                            <tr>
                                <th>Nama Customer</th>
                                <td>{{ $booking->customer_name }}</td>
                            </tr>

                            <tr>
                                <th>No HP</th>
                                <td>{{ $booking->customer_phone }}</td>
                            </tr>

                            <tr>
                                <th>Tanggal Booking</th>
                                <td>{{ \Carbon\Carbon::parse($booking->booking_date)->format('d F Y') }}</td>
                            </tr>

                            <tr>
                                <th>Jam Booking</th>
                                <td>{{ $booking->booking_time }}</td>
                            </tr>

                            <tr>
                                <th>Alamat</th>
                                <td>
                                    {{ $booking->address }} <br>
                                    {{ $booking->city }},
                                    {{ $booking->province }}
                                    {{ $booking->postal_code }}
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
                                <th>Catatan Customer</th>
                                <td>{{ $booking->note ?: '-' }}</td>
                            </tr>

                        </table>

                    </div>

                </div>

                {{-- STATUS BOOKING --}}
                <div class="card shadow-sm mb-4">

                    <div class="card-header bg-success text-white">
                        <strong>Status Booking</strong>
                    </div>

                    <div class="card-body">

                        <table class="table table-borderless">

                            <tr>
                                <th width="220">Status Booking</th>

                                <td>
                                    <span class="badge bg-primary">
                                        {{ $booking->status }}
                                    </span>
                                </td>

                            </tr>

                            <tr>

                                <th>Status Pembayaran</th>

                                <td>

                                    @switch($booking->payment_status)
                                        @case('Pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @break

                                        @case('Waiting Verification')
                                            <span class="badge bg-info">
                                                Waiting Verification
                                            </span>
                                        @break

                                        @case('Paid')
                                            <span class="badge bg-success">Paid</span>
                                        @break

                                        @case('Rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                        @break

                                        @default
                                            <span class="badge bg-secondary">
                                                {{ $booking->payment_status }}
                                            </span>
                                    @endswitch

                                </td>

                            </tr>

                            <tr>
                                <th>Total Pembayaran</th>

                                <td>
                                    <strong>
                                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                    </strong>
                                </td>

                            </tr>

                            <tr>
                                <th>Nama Staff</th>
                                <td>{{ $booking->staff->name ?? 'Belum Ditentukan' }}</td>
                            </tr>

                            <tr>
                                <th>No HP Staff</th>
                                <td>{{ $booking->staff->phone ?? '-' }}</td>
                            </tr>

                        </table>

                    </div>

                </div>

                {{-- FOTO SEBELUM --}}
                @if ($booking->before_photo)
                    <div class="card shadow-sm mb-4">

                        <div class="card-header bg-dark text-white">
                            Foto Sebelum Cleaning
                        </div>

                        <div class="card-body text-center">

                            <img src="{{ asset('storage/' . $booking->before_photo) }}" class="img-fluid rounded shadow"
                                style="max-height:450px;">

                        </div>

                    </div>
                @endif

                {{-- FOTO SESUDAH --}}
                @if ($booking->after_photo)
                    <div class="card shadow-sm mb-4">

                        <div class="card-header bg-success text-white">
                            Foto Setelah Cleaning
                        </div>

                        <div class="card-body text-center">

                            <img src="{{ asset('storage/' . $booking->after_photo) }}" class="img-fluid rounded shadow"
                                style="max-height:450px;">

                        </div>

                    </div>
                @endif

                {{-- CATATAN STAFF --}}
                @if ($booking->staff_note)
                    <div class="card shadow-sm mb-4">

                        <div class="card-header bg-info text-white">
                            Catatan Petugas
                        </div>

                        <div class="card-body">

                            {{ $booking->staff_note }}

                        </div>

                    </div>
                @endif

                {{-- BUKTI PEMBAYARAN --}}
                @if ($booking->payment && $booking->payment->payment_proof)
                    <div class="card shadow-sm mb-4">

                        <div class="card-header bg-secondary text-white">
                            Bukti Pembayaran
                        </div>

                        <div class="card-body text-center">

                            <img src="{{ asset('storage/' . $booking->payment->payment_proof) }}"
                                class="img-fluid rounded shadow" style="max-height:450px;">

                        </div>

                    </div>
                @endif

                {{-- REVIEW --}}
                @if ($booking->review)

                    <div class="card shadow-sm">

                        <div class="card-header bg-warning">
                            Review Anda
                        </div>

                        <div class="card-body">

                            <h5>

                                @for ($i = 1; $i <= $booking->review->rating; $i++)
                                    ⭐
                                @endfor

                            </h5>

                            <p class="mb-0">
                                {{ $booking->review->review }}
                            </p>

                        </div>

                    </div>

                @endif

            </div>

            {{-- ================= RIGHT ================= --}}
            <div class="col-lg-4">

                {{-- MENU AKSI --}}
                <div class="card shadow-sm mb-4">

                    <div class="card-header bg-warning">
                        <strong>Menu Aksi</strong>
                    </div>

                    <div class="card-body">

                        @if ($booking->payment_status == 'Pending')
                            <a href="{{ route('customer.payment', $booking) }}" class="btn btn-success w-100 mb-2">

                                Upload Pembayaran

                            </a>
                        @endif

                        @if ($booking->payment)
                            <a href="{{ route('customer.booking.invoice', $booking) }}" class="btn btn-primary w-100 mb-2">

                                Download Invoice

                            </a>
                        @endif

                        @if ($booking->status == 'Completed' && !$booking->review)
                            <a href="{{ route('customer.review', $booking) }}" class="btn btn-dark w-100">

                                Berikan Review

                            </a>
                        @endif

                    </div>

                </div>

                {{-- PROGRESS --}}
                @php

                    $steps = [
                        'Pending' => 'Booking dibuat',

                        'Confirmed' => 'Booking dikonfirmasi Admin',

                        'Staff Assigned' => 'Petugas ditugaskan',

                        'On The Way' => 'Petugas menuju lokasi',

                        'Cleaning' => 'Sedang membersihkan',

                        'Completed' => 'Pekerjaan selesai',
                    ];

                @endphp

                <div class="card shadow-sm">

                    <div class="card-header bg-info text-white">

                        <strong>Progress Booking</strong>

                    </div>

                    <div class="card-body">

                        @foreach ($steps as $status => $text)
                            @if ($booking->status == $status)
                                <div class="alert alert-primary">

                                    <strong>{{ $text }}</strong><br>

                                    Status saat ini

                                </div>
                            @elseif(array_search($booking->status, array_keys($steps)) > array_search($status, array_keys($steps)))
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

                <div class="card shadow-sm mt-4">

                    <div class="card-header bg-dark text-white">

                        <strong>Riwayat Booking</strong>

                    </div>

                    <div class="card-body">

                        @forelse($booking->histories as $history)
                            <div class="border-start border-4 border-primary ps-3 mb-3">

                                <strong>{{ $history->status }}</strong>

                                <br>

                                {{ $history->description }}

                                <br>

                                <small class="text-muted">

                                    {{ $history->created_at->format('d M Y H:i') }}

                                    @if ($history->user)
                                        - {{ $history->user->name }}
                                    @endif

                                </small>

                            </div>

                        @empty

                            <p>Belum ada riwayat.</p>
                        @endforelse

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
