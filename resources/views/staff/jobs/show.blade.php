@extends('layouts.staff.app')

@section('title','Detail Pekerjaan')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="fw-bold">
            Detail Pekerjaan
        </h3>

        <a href="{{ route('staff.jobs.index') }}" class="btn btn-secondary">
            ← Kembali
        </a>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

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
                            <th width="220">Kode Booking</th>
                            <td>{{ $booking->booking_code }}</td>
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
                            <th>Layanan</th>
                            <td>{{ $booking->service->name }}</td>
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
                                {{ $booking->address }}<br>
                                {{ $booking->city }},
                                {{ $booking->province }}
                            </td>
                        </tr>

                        <tr>
                            <th>Total Harga</th>
                            <td>
                                <strong>
                                    Rp {{ number_format($booking->total_price,0,',','.') }}
                                </strong>
                            </td>
                        </tr>

                    </table>

                </div>

            </div>

            <div class="card shadow-sm">

                <div class="card-header bg-success text-white">

                    <strong>Update Status Pekerjaan</strong>

                </div>

                <div class="card-body">

                    <form method="POST"
                          action="{{ route('staff.jobs.status',$booking) }}"
                          enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">

                            <label class="form-label">

                                Status

                            </label>

                            <select name="status" class="form-select">

                                <option value="Staff Assigned"
                                    {{ $booking->status=='Staff Assigned' ? 'selected':'' }}>
                                    Staff Assigned
                                </option>

                                <option value="On The Way"
                                    {{ $booking->status=='On The Way' ? 'selected':'' }}>
                                    On The Way
                                </option>

                                <option value="Cleaning"
                                    {{ $booking->status=='Cleaning' ? 'selected':'' }}>
                                    Cleaning
                                </option>

                                <option value="Completed"
                                    {{ $booking->status=='Completed' ? 'selected':'' }}>
                                    Completed
                                </option>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Foto Sebelum Cleaning

                            </label>

                            <input type="file"
                                   name="before_photo"
                                   class="form-control">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Foto Sesudah Cleaning

                            </label>

                            <input type="file"
                                   name="after_photo"
                                   class="form-control">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Catatan Petugas

                            </label>

                            <textarea
                                name="staff_note"
                                rows="5"
                                class="form-control">{{ old('staff_note',$booking->staff_note) }}</textarea>

                        </div>

                        <button class="btn btn-success w-100">

                            Simpan Perubahan

                        </button>

                    </form>

                </div>

            </div>

        </div>

        {{-- KANAN --}}

        <div class="col-lg-4">

            <div class="card shadow-sm mb-4">

                <div class="card-header bg-info text-white">

                    <strong>Status Pekerjaan</strong>

                </div>

                <div class="card-body">

                    <p>

                        <strong>Status Booking</strong><br>

                        <span class="badge bg-primary">

                            {{ $booking->status }}

                        </span>

                    </p>

                    <hr>

                    <p>

                        <strong>Status Pembayaran</strong><br>

                        <span class="badge bg-success">

                            {{ $booking->payment_status }}

                        </span>

                    </p>

                    @if($booking->started_at)

                        <hr>

                        <p>

                            <strong>Mulai Cleaning</strong><br>

                            {{ $booking->started_at }}

                        </p>

                    @endif

                    @if($booking->finished_at)

                        <hr>

                        <p>

                            <strong>Selesai Cleaning</strong><br>

                            {{ $booking->finished_at }}

                        </p>

                    @endif

                </div>

            </div>

            @if($booking->before_photo)

            <div class="card shadow-sm mb-4">

                <div class="card-header bg-secondary text-white">

                    Foto Sebelum Cleaning

                </div>

                <div class="card-body text-center">

                    <img src="{{ asset('storage/'.$booking->before_photo) }}"
                         class="img-fluid rounded border">

                </div>

            </div>

            @endif

            @if($booking->after_photo)

            <div class="card shadow-sm">

                <div class="card-header bg-success text-white">

                    Foto Sesudah Cleaning

                </div>

                <div class="card-body text-center">

                    <img src="{{ asset('storage/'.$booking->after_photo) }}"
                         class="img-fluid rounded border">

                </div>

            </div>

            @endif

        </div>

    </div>

</div>

@endsection