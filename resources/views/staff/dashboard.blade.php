@extends('layouts.staff.app')

@section('title', 'Dashboard Staff')

@section('content')

<div class="container-fluid">

    {{-- ============================= --}}
    {{-- HEADER DASHBOARD --}}
    {{-- ============================= --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">
                Dashboard Staff
            </h2>

            <p class="text-muted mb-0">
                Selamat datang kembali,
                <strong>{{ auth()->user()->name }}</strong>.
                Kelola pekerjaan cleaning Anda di sini.
            </p>
        </div>

        <div class="text-end d-none d-md-block">

            <small class="text-muted">
                Hari ini
            </small>

            <div class="fw-semibold">
                {{ now()->translatedFormat('d F Y') }}
            </div>

        </div>

    </div>


    {{-- ============================= --}}
    {{-- STATISTIK UTAMA --}}
    {{-- ============================= --}}

    <div class="row g-4 mb-4">

        {{-- Total Job --}}
        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <p class="text-muted mb-2">
                                Total Job
                            </p>

                            <h2 class="fw-bold mb-0">
                                {{ $totalJob }}
                            </h2>

                            <small class="text-muted">
                                Seluruh pekerjaan Anda
                            </small>

                        </div>

                        <div class="bg-primary bg-opacity-10 rounded-circle p-3">

                            <i class="bi bi-briefcase-fill text-primary fs-3"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- Job Hari Ini --}}
        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <p class="text-muted mb-2">
                                Job Hari Ini
                            </p>

                            <h2 class="fw-bold mb-0">
                                {{ $todayJob }}
                            </h2>

                            <small class="text-muted">
                                Jadwal pekerjaan hari ini
                            </small>

                        </div>

                        <div class="bg-warning bg-opacity-10 rounded-circle p-3">

                            <i class="bi bi-calendar-check-fill text-warning fs-3"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- Staff Assigned --}}
        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <p class="text-muted mb-2">
                                Staff Assigned
                            </p>

                            <h2 class="fw-bold mb-0">
                                {{ $assignedJob }}
                            </h2>

                            <small class="text-muted">
                                Menunggu dikerjakan
                            </small>

                        </div>

                        <div class="bg-info bg-opacity-10 rounded-circle p-3">

                            <i class="bi bi-person-check-fill text-info fs-3"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- Cleaning --}}
        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <p class="text-muted mb-2">
                                Sedang Cleaning
                            </p>

                            <h2 class="fw-bold mb-0">
                                {{ $cleaningJob }}
                            </h2>

                            <small class="text-muted">
                                Pekerjaan sedang berlangsung
                            </small>

                        </div>

                        <div class="bg-success bg-opacity-10 rounded-circle p-3">

                            <i class="bi bi-stars text-success fs-3"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ============================= --}}
    {{-- STATUS PEKERJAAN --}}
    {{-- ============================= --}}

    <div class="row g-4 mb-4">

        {{-- On The Way --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">

                            <i class="bi bi-car-front-fill text-primary fs-4"></i>

                        </div>

                        <div>

                            <small class="text-muted">
                                Dalam Perjalanan
                            </small>

                            <h4 class="fw-bold mb-0">
                                {{ $onTheWayJob }}
                            </h4>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- Cleaning --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="bg-info bg-opacity-10 rounded-circle p-3 me-3">

                            <i class="bi bi-brush-fill text-info fs-4"></i>

                        </div>

                        <div>

                            <small class="text-muted">
                                Sedang Cleaning
                            </small>

                            <h4 class="fw-bold mb-0">
                                {{ $cleaningJob }}
                            </h4>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- Completed --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3">

                            <i class="bi bi-check-circle-fill text-success fs-4"></i>

                        </div>

                        <div>

                            <small class="text-muted">
                                Pekerjaan Selesai
                            </small>

                            <h4 class="fw-bold mb-0">
                                {{ $completedJob }}
                            </h4>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

        {{-- ============================= --}}
    {{-- JOB SAYA HARI INI --}}
    {{-- ============================= --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white border-0 py-3">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h5 class="fw-bold mb-1">
                        Job Saya Hari Ini
                    </h5>

                    <small class="text-muted">
                        Daftar pekerjaan yang harus Anda kerjakan hari ini
                    </small>

                </div>

                <span class="badge bg-primary rounded-pill px-3 py-2">

                    {{ $todayJob }} Job

                </span>

            </div>

        </div>


        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th class="px-4">
                                #
                            </th>

                            <th>
                                Kode Booking
                            </th>

                            <th>
                                Customer
                            </th>

                            <th>
                                Layanan
                            </th>

                            <th>
                                Jam
                            </th>

                            <th>
                                Status
                            </th>

                            <th class="text-center">
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($todayBookings as $index => $booking)

                            <tr>

                                {{-- Nomor --}}
                                <td class="px-4">

                                    {{ $index + 1 }}

                                </td>


                                {{-- Kode Booking --}}
                                <td>

                                    <span class="fw-semibold">

                                        {{ $booking->booking_code }}

                                    </span>

                                </td>


                                {{-- Customer --}}
                                <td>

                                    <div class="d-flex align-items-center">

                                        <div
                                            class="bg-primary bg-opacity-10 rounded-circle
                                                   d-flex align-items-center justify-content-center
                                                   me-2"
                                            style="width:40px;height:40px;"
                                        >

                                            <i class="bi bi-person-fill text-primary"></i>

                                        </div>

                                        <div>

                                            <div class="fw-semibold">

                                                {{ $booking->customer_name
                                                    ?? $booking->customer->name
                                                    ?? '-' }}

                                            </div>

                                            @if($booking->customer_phone)

                                                <small class="text-muted">

                                                    {{ $booking->customer_phone }}

                                                </small>

                                            @endif

                                        </div>

                                    </div>

                                </td>


                                {{-- Layanan --}}
                                <td>

                                    {{ $booking->service->name ?? '-' }}

                                </td>


                                {{-- Jam --}}
                                <td>

                                    <span class="fw-semibold">

                                        {{ \Carbon\Carbon::parse($booking->booking_time)->format('H:i') }}

                                    </span>

                                </td>


                                {{-- Status --}}
                                <td>

                                    @switch($booking->status)

                                        @case('Staff Assigned')

                                            <span class="badge bg-primary">

                                                <i class="bi bi-person-check me-1"></i>

                                                Staff Assigned

                                            </span>

                                        @break


                                        @case('On The Way')

                                            <span class="badge bg-info">

                                                <i class="bi bi-car-front me-1"></i>

                                                On The Way

                                            </span>

                                        @break


                                        @case('Cleaning')

                                            <span class="badge bg-warning text-dark">

                                                <i class="bi bi-brush me-1"></i>

                                                Cleaning

                                            </span>

                                        @break


                                        @case('Completed')

                                            <span class="badge bg-success">

                                                <i class="bi bi-check-circle me-1"></i>

                                                Completed

                                            </span>

                                        @break


                                        @default

                                            <span class="badge bg-secondary">

                                                {{ $booking->status }}

                                            </span>

                                    @endswitch

                                </td>


                                {{-- Aksi --}}
                                <td class="text-center">

                                    <a
                                        href="{{ route('staff.jobs.show', $booking) }}"
                                        class="btn btn-sm btn-primary"
                                    >

                                        <i class="bi bi-eye me-1"></i>

                                        Detail

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="text-center py-5">

                                    <div class="mb-3">

                                        <i class="bi bi-calendar-x fs-1 text-muted"></i>

                                    </div>

                                    <h6 class="fw-semibold">
                                        Tidak ada pekerjaan hari ini
                                    </h6>

                                    <p class="text-muted mb-0">

                                        Anda belum memiliki jadwal pekerjaan untuk hari ini.

                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    {{-- ============================= --}}
    {{-- RINGKASAN PEKERJAAN --}}
    {{-- ============================= --}}

    <div class="row g-4 mb-4">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white border-0 py-3">

                    <h5 class="fw-bold mb-1">
                        Ringkasan Pekerjaan
                    </h5>

                    <small class="text-muted">
                        Perkembangan pekerjaan Anda
                    </small>

                </div>

                <div class="card-body">

                    @php

                        $totalProgress =
                            $assignedJob +
                            $onTheWayJob +
                            $cleaningJob +
                            $completedJob;

                    @endphp


                    {{-- Staff Assigned --}}
                    <div class="mb-4">

                        <div class="d-flex justify-content-between mb-2">

                            <span class="fw-semibold">

                                Staff Assigned

                            </span>

                            <span class="text-muted">

                                {{ $assignedJob }}

                            </span>

                        </div>

                        <div class="progress" style="height:8px;">

                            <div
                                class="progress-bar bg-primary"
                                style="width:
                                {{ $totalProgress > 0
                                    ? ($assignedJob / $totalProgress) * 100
                                    : 0
                                }}%"
                            ></div>

                        </div>

                    </div>


                    {{-- On The Way --}}
                    <div class="mb-4">

                        <div class="d-flex justify-content-between mb-2">

                            <span class="fw-semibold">

                                On The Way

                            </span>

                            <span class="text-muted">

                                {{ $onTheWayJob }}

                            </span>

                        </div>

                        <div class="progress" style="height:8px;">

                            <div
                                class="progress-bar bg-info"
                                style="width:
                                {{ $totalProgress > 0
                                    ? ($onTheWayJob / $totalProgress) * 100
                                    : 0
                                }}%"
                            ></div>

                        </div>

                    </div>


                    {{-- Cleaning --}}
                    <div class="mb-4">

                        <div class="d-flex justify-content-between mb-2">

                            <span class="fw-semibold">

                                Cleaning

                            </span>

                            <span class="text-muted">

                                {{ $cleaningJob }}

                            </span>

                        </div>

                        <div class="progress" style="height:8px;">

                            <div
                                class="progress-bar bg-warning"
                                style="width:
                                {{ $totalProgress > 0
                                    ? ($cleaningJob / $totalProgress) * 100
                                    : 0
                                }}%"
                            ></div>

                        </div>

                    </div>


                    {{-- Completed --}}
                    <div>

                        <div class="d-flex justify-content-between mb-2">

                            <span class="fw-semibold">

                                Completed

                            </span>

                            <span class="text-muted">

                                {{ $completedJob }}

                            </span>

                        </div>

                        <div class="progress" style="height:8px;">

                            <div
                                class="progress-bar bg-success"
                                style="width:
                                {{ $totalProgress > 0
                                    ? ($completedJob / $totalProgress) * 100
                                    : 0
                                }}%"
                            ></div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- QUICK ACTION --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white border-0 py-3">

                    <h5 class="fw-bold mb-1">
                        Menu Cepat
                    </h5>

                    <small class="text-muted">
                        Akses fitur staff
                    </small>

                </div>

                <div class="card-body d-grid gap-3">

                    <a
                        href="{{ route('staff.jobs.index') }}"
                        class="btn btn-primary"
                    >

                        <i class="bi bi-briefcase me-2"></i>

                        Lihat Semua Pekerjaan

                    </a>


                    <a
                        href="{{ route('staff.jobs.index') }}"
                        class="btn btn-outline-primary"
                    >

                        <i class="bi bi-calendar-check me-2"></i>

                        Jadwal Pekerjaan

                    </a>

                </div>

            </div>

        </div>

    </div>

        {{-- ============================= --}}
    {{-- PEKERJAAN TERBARU --}}
    {{-- ============================= --}}

    <div class="row g-4 mb-4">

        {{-- TABEL PEKERJAAN TERBARU --}}
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white border-0 py-3">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <h5 class="fw-bold mb-1">
                                Pekerjaan Terbaru
                            </h5>

                            <small class="text-muted">
                                Riwayat pekerjaan terbaru yang ditugaskan kepada Anda
                            </small>

                        </div>

                        <a
                            href="{{ route('staff.jobs.index') }}"
                            class="btn btn-sm btn-outline-primary"
                        >

                            Lihat Semua

                            <i class="bi bi-arrow-right ms-1"></i>

                        </a>

                    </div>

                </div>


                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-hover align-middle mb-0">

                            <thead class="table-light">

                                <tr>

                                    <th class="px-4">
                                        Booking
                                    </th>

                                    <th>
                                        Customer
                                    </th>

                                    <th>
                                        Layanan
                                    </th>

                                    <th>
                                        Tanggal
                                    </th>

                                    <th>
                                        Status
                                    </th>

                                    <th>
                                        Aksi
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @forelse($latestBookings as $booking)

                                    <tr>

                                        {{-- KODE --}}
                                        <td class="px-4">

                                            <span class="fw-semibold">

                                                {{ $booking->booking_code }}

                                            </span>

                                        </td>


                                        {{-- CUSTOMER --}}
                                        <td>

                                            {{ $booking->customer_name
                                                ?? $booking->customer->name
                                                ?? '-'
                                            }}

                                        </td>


                                        {{-- SERVICE --}}
                                        <td>

                                            {{ $booking->service->name ?? '-' }}

                                        </td>


                                        {{-- TANGGAL --}}
                                        <td>

                                            <div>

                                                {{ \Carbon\Carbon::parse(
                                                    $booking->booking_date
                                                )->format('d/m/Y') }}

                                            </div>

                                            @if($booking->booking_time)

                                                <small class="text-muted">

                                                    {{ \Carbon\Carbon::parse(
                                                        $booking->booking_time
                                                    )->format('H:i') }}

                                                </small>

                                            @endif

                                        </td>


                                        {{-- STATUS --}}
                                        <td>

                                            @switch($booking->status)

                                                @case('Staff Assigned')

                                                    <span class="badge bg-primary">

                                                        Staff Assigned

                                                    </span>

                                                @break


                                                @case('On The Way')

                                                    <span class="badge bg-info">

                                                        On The Way

                                                    </span>

                                                @break


                                                @case('Cleaning')

                                                    <span class="badge bg-warning text-dark">

                                                        Cleaning

                                                    </span>

                                                @break


                                                @case('Completed')

                                                    <span class="badge bg-success">

                                                        Completed

                                                    </span>

                                                @break


                                                @case('Confirmed')

                                                    <span class="badge bg-primary">

                                                        Confirmed

                                                    </span>

                                                @break


                                                @default

                                                    <span class="badge bg-secondary">

                                                        {{ $booking->status }}

                                                    </span>

                                            @endswitch

                                        </td>


                                        {{-- AKSI --}}
                                        <td>

                                            <a
                                                href="{{ route(
                                                    'staff.jobs.show',
                                                    $booking
                                                ) }}"
                                                class="btn btn-sm btn-light border"
                                                title="Lihat Detail"
                                            >

                                                <i class="bi bi-eye"></i>

                                            </a>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td
                                            colspan="6"
                                            class="text-center py-5"
                                        >

                                            <i
                                                class="bi bi-inbox fs-1 text-muted"
                                            ></i>

                                            <p class="fw-semibold mt-3 mb-1">

                                                Belum Ada Pekerjaan

                                            </p>

                                            <small class="text-muted">

                                                Belum ada pekerjaan yang ditugaskan kepada Anda.

                                            </small>

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>


        {{-- ============================= --}}
        {{-- INFORMASI STAFF --}}
        {{-- ============================= --}}

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white border-0 py-3">

                    <h5 class="fw-bold mb-1">

                        Informasi Staff

                    </h5>

                    <small class="text-muted">

                        Informasi akun Anda

                    </small>

                </div>


                <div class="card-body">

                    <div class="text-center mb-4">

                        <div
                            class="bg-primary bg-opacity-10 rounded-circle
                                   d-inline-flex align-items-center
                                   justify-content-center"
                            style="width:80px;height:80px;"
                        >

                            <i
                                class="bi bi-person-fill text-primary"
                                style="font-size:40px;"
                            ></i>

                        </div>

                        <h5 class="fw-bold mt-3 mb-1">

                            {{ auth()->user()->name }}

                        </h5>

                        <span class="badge bg-primary">

                            Staff

                        </span>

                    </div>


                    <div class="border-top pt-3">

                        <div class="d-flex justify-content-between mb-3">

                            <span class="text-muted">

                                Email

                            </span>

                            <span class="fw-semibold text-end">

                                {{ auth()->user()->email }}

                            </span>

                        </div>


                        <div class="d-flex justify-content-between mb-3">

                            <span class="text-muted">

                                Telepon

                            </span>

                            <span class="fw-semibold">

                                {{ auth()->user()->phone ?? '-' }}

                            </span>

                        </div>


                        <div class="d-flex justify-content-between">

                            <span class="text-muted">

                                Status

                            </span>

                            @if(auth()->user()->status)

                                <span class="badge bg-success">

                                    Aktif

                                </span>

                            @else

                                <span class="badge bg-danger">

                                    Tidak Aktif

                                </span>

                            @endif

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ============================= --}}
    {{-- PANDUAN STATUS PEKERJAAN --}}
    {{-- ============================= --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white border-0 py-3">

            <h5 class="fw-bold mb-1">

                Alur Status Pekerjaan

            </h5>

            <small class="text-muted">

                Ikuti tahapan pekerjaan sesuai proses cleaning service

            </small>

        </div>


        <div class="card-body">

            <div class="row g-3">

                {{-- STEP 1 --}}
                <div class="col-md-3">

                    <div class="text-center p-3 h-100 border rounded">

                        <div
                            class="bg-primary bg-opacity-10 rounded-circle
                                   d-inline-flex align-items-center
                                   justify-content-center mb-3"
                            style="width:55px;height:55px;"
                        >

                            <i class="bi bi-person-check text-primary fs-4"></i>

                        </div>

                        <h6 class="fw-bold">

                            1. Staff Assigned

                        </h6>

                        <small class="text-muted">

                            Anda telah menerima tugas dari admin.

                        </small>

                    </div>

                </div>


                {{-- STEP 2 --}}
                <div class="col-md-3">

                    <div class="text-center p-3 h-100 border rounded">

                        <div
                            class="bg-info bg-opacity-10 rounded-circle
                                   d-inline-flex align-items-center
                                   justify-content-center mb-3"
                            style="width:55px;height:55px;"
                        >

                            <i class="bi bi-car-front text-info fs-4"></i>

                        </div>

                        <h6 class="fw-bold">

                            2. On The Way

                        </h6>

                        <small class="text-muted">

                            Anda sedang menuju lokasi customer.

                        </small>

                    </div>

                </div>


                {{-- STEP 3 --}}
                <div class="col-md-3">

                    <div class="text-center p-3 h-100 border rounded">

                        <div
                            class="bg-warning bg-opacity-10 rounded-circle
                                   d-inline-flex align-items-center
                                   justify-content-center mb-3"
                            style="width:55px;height:55px;"
                        >

                            <i class="bi bi-brush text-warning fs-4"></i>

                        </div>

                        <h6 class="fw-bold">

                            3. Cleaning

                        </h6>

                        <small class="text-muted">

                            Proses pembersihan sedang berlangsung.

                        </small>

                    </div>

                </div>


                {{-- STEP 4 --}}
                <div class="col-md-3">

                    <div class="text-center p-3 h-100 border rounded">

                        <div
                            class="bg-success bg-opacity-10 rounded-circle
                                   d-inline-flex align-items-center
                                   justify-content-center mb-3"
                            style="width:55px;height:55px;"
                        >

                            <i class="bi bi-check-circle text-success fs-4"></i>

                        </div>

                        <h6 class="fw-bold">

                            4. Completed

                        </h6>

                        <small class="text-muted">

                            Pekerjaan telah selesai dilakukan.

                        </small>

                    </div>

                </div>

            </div>

        </div>

    </div>

        {{-- ============================= --}}
    {{-- INFORMASI SISTEM --}}
    {{-- ============================= --}}

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <div class="row align-items-center">

                <div class="col-md-8">

                    <div class="d-flex align-items-center">

                        <div
                            class="bg-success bg-opacity-10 rounded-circle
                                   d-flex align-items-center justify-content-center me-3"
                            style="width:55px;height:55px;"
                        >

                            <i class="bi bi-shield-check text-success fs-4"></i>

                        </div>

                        <div>

                            <h6 class="fw-bold mb-1">

                                Sistem Cleaning Service

                            </h6>

                            <p class="text-muted mb-0">

                                Kelola pekerjaan cleaning Anda dengan mudah,
                                cepat, dan terorganisir.

                            </p>

                        </div>

                    </div>

                </div>


                <div class="col-md-4 text-md-end mt-3 mt-md-0">

                    <small class="text-muted d-block">

                        Login sebagai

                    </small>

                    <span class="fw-bold">

                        {{ auth()->user()->name }}

                    </span>

                </div>

            </div>

        </div>

    </div>


</div>

@endsection