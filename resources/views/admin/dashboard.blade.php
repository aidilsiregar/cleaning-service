@extends('layouts.admin.app')

@section('title','Dashboard Admin')

@section('content')

<h2 class="mb-4">
    Dashboard Admin
</h2>

<div class="row">

    <div class="col-md-3 mb-3">
        <div class="card shadow border-0 bg-primary text-white">
            <div class="card-body text-center">
                <h2>{{ $totalCustomer }}</h2>
                <p class="mb-0">Customer</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card shadow border-0 bg-success text-white">
            <div class="card-body text-center">
                <h2>{{ $totalStaff }}</h2>
                <p class="mb-0">Staff</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card shadow border-0 bg-warning">
            <div class="card-body text-center">
                <h2>{{ $totalService }}</h2>
                <p class="mb-0">Service</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card shadow border-0 bg-info text-white">
            <div class="card-body text-center">
                <h2>{{ $totalBooking }}</h2>
                <p class="mb-0">Booking</p>
            </div>
        </div>
    </div>

</div>

<div class="row">

    <div class="col-md-3 mb-3">
        <div class="card border-start border-warning border-4 shadow-sm">
            <div class="card-body text-center">
                <h3>{{ $pendingBooking }}</h3>
                <small>Pending</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card border-start border-primary border-4 shadow-sm">
            <div class="card-body text-center">
                <h3>{{ $assignedBooking }}</h3>
                <small>Staff Assigned</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card border-start border-info border-4 shadow-sm">
            <div class="card-body text-center">
                <h3>{{ $cleaningBooking }}</h3>
                <small>Cleaning</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card border-start border-success border-4 shadow-sm">
            <div class="card-body text-center">
                <h3>{{ $completedBooking }}</h3>
                <small>Completed</small>
            </div>
        </div>
    </div>

</div>

<div class="row">

    <div class="col-md-6 mb-4">

        <div class="card shadow border-0">

            <div class="card-body text-center">

                <h5>Menunggu Verifikasi</h5>

                <h2 class="text-warning">

                    {{ $waitingPayment }}

                </h2>

                <small>Pembayaran</small>

            </div>

        </div>

    </div>

    <div class="col-md-6 mb-4">

        <div class="card shadow border-0">

            <div class="card-body text-center">

                <h5>Total Pendapatan</h5>

                <h2 class="text-success">

                    Rp {{ number_format($paidPayment,0,',','.') }}

                </h2>

            </div>

        </div>

    </div>

</div>

<div class="row">

    <div class="col-lg-6 mb-4">

        <div class="card shadow">

            <div class="card-header">

                Booking per Bulan

            </div>

            <div class="card-body">

                <canvas id="bookingChart"></canvas>

            </div>

        </div>

    </div>

    <div class="col-lg-6 mb-4">

        <div class="card shadow">

            <div class="card-header">

                Pendapatan per Bulan

            </div>

            <div class="card-body">

                <canvas id="incomeChart"></canvas>

            </div>

        </div>

    </div>

</div>

<div class="card shadow">

    <div class="card-header">

        Booking Terbaru

    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <thead class="table-dark">

            <tr>

                <th>Kode</th>

                <th>Customer</th>

                <th>Service</th>

                <th>Staff</th>

                <th>Status</th>

            </tr>

            </thead>

            <tbody>

            @foreach($latestBooking as $booking)

            <tr>

                <td>{{ $booking->booking_code }}</td>

                <td>{{ $booking->customer->name ?? '-' }}</td>

                <td>{{ $booking->service->name ?? '-' }}</td>

                <td>{{ $booking->staff->name ?? 'Belum Assigned' }}</td>

                <td>

                    <span class="badge bg-primary">

                        {{ $booking->status }}

                    </span>

                </td>

            </tr>

            @endforeach

            </tbody>

        </table>

    </div>

</div>

<div class="card shadow mt-4">

    <div class="card-header">

        Aktivitas Terbaru

    </div>

    <div class="card-body">

        <table class="table table-hover">

            <thead class="table-light">

            <tr>

                <th>Booking</th>

                <th>Status</th>

                <th>Keterangan</th>

                <th>Oleh</th>

                <th>Waktu</th>

            </tr>

            </thead>

            <tbody>

            @forelse($latestActivity as $history)

            <tr>

                <td>{{ $history->booking->booking_code }}</td>

                <td>{{ $history->status }}</td>

                <td>{{ $history->description }}</td>

                <td>{{ $history->user->name ?? '-' }}</td>

                <td>{{ $history->created_at->diffForHumans() }}</td>

            </tr>

            @empty

            <tr>

                <td colspan="5" class="text-center">

                    Belum ada aktivitas.

                </td>

            </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection

@push('scripts')

<script>

const bookingData = Array(12).fill(0);

@foreach($monthlyBooking as $item)
bookingData[{{ $item->month }}-1] = {{ $item->total }};
@endforeach

new Chart(document.getElementById('bookingChart'),{

    type:'bar',

    data:{

        labels:[
            'Jan','Feb','Mar','Apr','Mei','Jun',
            'Jul','Ags','Sep','Okt','Nov','Des'
        ],

        datasets:[{

            label:'Booking',

            data:bookingData

        }]

    }

});

const incomeData = Array(12).fill(0);

@foreach($monthlyIncome as $item)
incomeData[{{ $item->month }}-1] = {{ $item->total }};
@endforeach

new Chart(document.getElementById('incomeChart'),{

    type:'line',

    data:{

        labels:[
            'Jan','Feb','Mar','Apr','Mei','Jun',
            'Jul','Ags','Sep','Okt','Nov','Des'
        ],

        datasets:[{

            label:'Pendapatan',

            data:incomeData

        }]

    }

});

</script>

@endpush