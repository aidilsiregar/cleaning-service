@extends('layouts.admin.app')

@section('title','Data Service')

@section('content')

<h2 class="mb-3">Data Service</h2>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<a href="{{ route('admin.services.create') }}"
   class="btn btn-primary mb-3">
    Tambah Service
</a>

<table class="table table-bordered table-hover">

    <thead class="table-dark">

        <tr>

            <th width="60">No</th>

            <th>Nama</th>

            <th>Gambar</th>

            <th>Kategori</th>

            <th>Harga</th>

            <th>Durasi</th>

            <th width="180">Aksi</th>

        </tr>

    </thead>

    <tbody>

    @forelse($services as $service)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $service->name }}</td>

            <td>
                @if($service->image)

                    <img src="{{ asset('storage/'.$service->image) }}"
                        width="80"
                        class="img-thumbnail">

                @else

                    -

                @endif
            </td>

            <td>{{ $service->category }}</td>

            <td>Rp {{ number_format($service->price,0,',','.') }}</td>

            <td>{{ $service->duration }} Menit</td>

            <td>

                <a href="{{ route('admin.services.edit', $service) }}"
                class="btn btn-warning btn-sm">

                    Edit

                </a>

                <form
                    action="{{ route('admin.services.destroy', $service) }}"
                    method="POST"
                    style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin ingin menghapus service ini?')">

                        Hapus

                    </button>

                </form>

            </td>

        </tr>

    @empty

        <tr>

            <td colspan="7" class="text-center">

                Tidak ada data.

            </td>

        </tr>

    @endforelse

    </tbody>

</table>

{{ $services->links() }}

@endsection