@extends('layouts.customer.app')

@section('title','Profil Saya')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="fw-bold">
            Profil Saya
        </h3>

        <a href="{{ route('customer.dashboard') }}"
           class="btn btn-secondary">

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

        <div class="col-lg-7">

            <div class="card shadow-sm mb-4">

                <div class="card-header bg-primary text-white">

                    <strong>Informasi Profil</strong>

                </div>

                <div class="card-body">

                    <form
                        method="POST"
                        action="{{ route('customer.profile.update') }}">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">

                            <label class="form-label">

                                Nama Lengkap

                            </label>

                            <input
                                type="text"
                                name="name"
                                value="{{ old('name',$user->name) }}"
                                class="form-control">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Email

                            </label>

                            <input
                                type="email"
                                name="email"
                                value="{{ old('email',$user->email) }}"
                                class="form-control">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Nomor HP

                            </label>

                            <input
                                type="text"
                                name="phone"
                                value="{{ old('phone',$user->phone) }}"
                                class="form-control">

                        </div>

                        <button
                            class="btn btn-success">

                            Simpan Profil

                        </button>

                    </form>

                </div>

            </div>

        </div>

        <div class="col-lg-5">

            <div class="card shadow-sm">

                <div class="card-header bg-dark text-white">

                    <strong>Ubah Password</strong>

                </div>

                <div class="card-body">

                    <form
                        method="POST"
                        action="{{ route('customer.profile.password') }}">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">

                            <label>

                                Password Lama

                            </label>

                            <input
                                type="password"
                                name="current_password"
                                class="form-control">

                        </div>

                        <div class="mb-3">

                            <label>

                                Password Baru

                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control">

                        </div>

                        <div class="mb-3">

                            <label>

                                Konfirmasi Password

                            </label>

                            <input
                                type="password"
                                name="password_confirmation"
                                class="form-control">

                        </div>

                        <button
                            class="btn btn-primary w-100">

                            Ganti Password

                        </button>

                    </form>

                </div>

            </div>

            <div class="card shadow-sm mt-4">

                <div class="card-header bg-info text-white">

                    <strong>Informasi Akun</strong>

                </div>

                <div class="card-body">

                    <table class="table table-borderless">

                        <tr>

                            <th width="120">

                                Nama

                            </th>

                            <td>

                                {{ $user->name }}

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Email

                            </th>

                            <td>

                                {{ $user->email }}

                            </td>

                        </tr>

                        <tr>

                            <th>

                                No HP

                            </th>

                            <td>

                                {{ $user->phone ?: '-' }}

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Role

                            </th>

                            <td>

                                Customer

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Bergabung

                            </th>

                            <td>

                                {{ $user->created_at->format('d M Y') }}

                            </td>

                        </tr>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection