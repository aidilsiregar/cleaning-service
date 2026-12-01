@extends('layouts.customer.app')

@section('title','Booking Service')

@section('content')

<div class="container">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Booking Cleaning Service</h4>
        </div>

        <div class="card-body">

            @if ($errors->any())

                <div class="alert alert-danger">

                    <ul class="mb-0">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            <form action="{{ route('customer.booking.store') }}" method="POST">

                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Service</label>

                        <select name="service_id" class="form-control" required>

                            @foreach($services as $service)

                                <option value="{{ $service->id }}">

                                    {{ $service->name }}
                                    - Rp {{ number_format($service->price,0,',','.') }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-3 mb-3">

                        <label class="form-label">Tanggal</label>

                        <input
                            type="date"
                            name="booking_date"
                            class="form-control"
                            required>

                    </div>

                    <div class="col-md-3 mb-3">

                        <label class="form-label">Jam</label>

                        <input
                            type="time"
                            name="booking_time"
                            class="form-control"
                            required>

                    </div>

                </div>

                <div class="mb-3">

                    <label class="form-label">Alamat Lengkap</label>

                    <textarea
                        name="address"
                        class="form-control"
                        rows="3"
                        required></textarea>

                </div>

                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label class="form-label">Kota</label>

                        <input
                            type="text"
                            name="city"
                            class="form-control"
                            required>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">Provinsi</label>

                        <input
                            type="text"
                            name="province"
                            class="form-control"
                            required>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">Kode Pos</label>

                        <input
                            type="text"
                            name="postal_code"
                            class="form-control"
                            required>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Jumlah Ruangan</label>

                        <input
                            type="number"
                            name="total_room"
                            class="form-control"
                            value="1"
                            min="1"
                            required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Jumlah Kamar Mandi</label>

                        <input
                            type="number"
                            name="total_bathroom"
                            class="form-control"
                            value="1"
                            min="1"
                            required>

                    </div>

                </div>

                <div class="mb-3">

                    <label class="form-label">Catatan Tambahan</label>

                    <textarea
                        name="note"
                        class="form-control"
                        rows="3"
                        placeholder="Contoh: Rumah memiliki hewan peliharaan, mohon membawa alat tertentu."></textarea>

                </div>

                <div class="text-end">

                    <button class="btn btn-success">

                        Booking Sekarang

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection