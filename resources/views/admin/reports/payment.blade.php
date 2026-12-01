@extends('layouts.admin.app')

@section('title','Laporan Pembayaran')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

    <h3>Laporan Pembayaran</h3>

    <a href="{{ route('admin.reports.payment.pdf') }}"
       class="btn btn-danger">

        📄 Export PDF

    </a>

</div>

<table class="table table-bordered table-striped">

    <thead class="table-dark">

    <tr>

        <th>No</th>
        <th>Invoice</th>
        <th>Booking</th>
        <th>Customer</th>
        <th>Service</th>
        <th>Metode</th>
        <th>Status</th>
        <th>Jumlah</th>
        <th>Tanggal Bayar</th>

    </tr>

    </thead>

    <tbody>

    @forelse($payments as $payment)

    <tr>

        <td>{{ $loop->iteration }}</td>

        <td>{{ $payment->invoice_number }}</td>

        <td>{{ $payment->booking->booking_code ?? '-' }}</td>

        <td>{{ $payment->booking->customer->name ?? '-' }}</td>

        <td>{{ $payment->booking->service->name ?? '-' }}</td>

        <td>{{ $payment->payment_method }}</td>

        <td>{{ $payment->status }}</td>

        <td>

            Rp {{ number_format($payment->amount,0,',','.') }}

        </td>

        <td>

            {{ optional($payment->paid_at)->format('d-m-Y H:i') }}

        </td>

    </tr>

    @empty

    <tr>

        <td colspan="9" class="text-center">

            Tidak ada data pembayaran.

        </td>

    </tr>

    @endforelse

    </tbody>

</table>

@endsection