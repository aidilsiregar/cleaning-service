@extends('layouts.admin.app')

@section('title','Data Staff')

@section('content')

<h2 class="mb-3">Data Staff</h2>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<a href="{{ route('admin.staffs.create') }}" class="btn btn-primary mb-3">
    Tambah Staff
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

    @forelse($staffs as $staff)

    <tr>

        <td>{{ $loop->iteration }}</td>

        <td>{{ $staff->name }}</td>

        <td>{{ $staff->email }}</td>

        <td>{{ $staff->phone }}</td>

        <td>

            @if($staff->status)
                <span class="badge bg-success">Aktif</span>
            @else
                <span class="badge bg-danger">Nonaktif</span>
            @endif

        </td>

        <td>

            <a href="{{ route('admin.staffs.edit',$staff) }}"
               class="btn btn-warning btn-sm">

                Edit

            </a>

            <form action="{{ route('admin.staffs.destroy',$staff) }}"
                  method="POST"
                  style="display:inline">

                @csrf
                @method('DELETE')

                <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Hapus staff?')">

                    Hapus

                </button>

            </form>

        </td>

    </tr>

    @empty

    <tr>

        <td colspan="6" class="text-center">

            Belum ada staff.

        </td>

    </tr>

    @endforelse

    </tbody>

</table>

{{ $staffs->links() }}

@endsection