@extends('layouts.admin.app')

@section('title', 'Data Customer')

@section('content')

    <h2 class="mb-3">Data Customer</h2>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('admin.customers.create') }}" class="btn btn-primary mb-3">

        Tambah Customer

    </a>

    <table class="table table-bordered table-hover">

        <thead class="table-dark">

            <tr>

                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Status</th>
                <th width="180">Aksi</th>

            </tr>

        </thead>

        <tbody>

            @forelse($customers as $customer)
                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $customer->name }}</td>

                    <td>{{ $customer->email }}</td>

                    <td>{{ $customer->phone }}</td>

                    <td>

                        @if ($customer->status)
                            <span class="badge bg-success">
                                Aktif
                            </span>
                        @else
                            <span class="badge bg-danger">
                                Nonaktif
                            </span>
                        @endif

                    </td>

                    <td>

                        <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST"
                            style="display:inline">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus customer?')">

                                Hapus

                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6" class="text-center">

                        Belum ada customer.

                    </td>

                </tr>
            @endforelse

        </tbody>

    </table>

    {{ $customers->links() }}

@endsection
