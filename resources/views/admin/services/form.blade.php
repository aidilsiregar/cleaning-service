<div class="mb-3">

    <label>Nama Service</label>

    <input
        type="text"
        name="name"
        class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $service->name ?? '') }}">

    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="mb-3">

    <label>Kategori</label>

    <select
        name="category"
        class="form-control @error('category') is-invalid @enderror">

        @foreach (['Rumah','Apartemen','Kantor','Kos','Ruko','Gudang'] as $kategori)

            <option
                value="{{ $kategori }}"
                {{ old('category', $service->category ?? '') == $kategori ? 'selected' : '' }}>

                {{ $kategori }}

            </option>

        @endforeach

    </select>

    @error('category')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="mb-3">

    <label>Harga</label>

    <input
        type="number"
        name="price"
        class="form-control @error('price') is-invalid @enderror"
        value="{{ old('price', $service->price ?? '') }}">

    @error('price')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="mb-3">

    <label>Durasi (Menit)</label>

    <input
        type="number"
        name="duration"
        class="form-control @error('duration') is-invalid @enderror"
        value="{{ old('duration', $service->duration ?? '') }}">

    @error('duration')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="mb-3">

    <label>Deskripsi</label>

    <textarea
        name="description"
        rows="5"
        class="form-control @error('description') is-invalid @enderror">{{ old('description', $service->description ?? '') }}</textarea>

    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="mb-3">

    <label>Gambar Service</label>

    <input
        type="file"
        name="image"
        class="form-control @error('image') is-invalid @enderror">

    @error('image')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @isset($service)

        @if($service->image)

            <div class="mt-3">

                <img
                    src="{{ asset('storage/'.$service->image) }}"
                    width="180"
                    class="img-thumbnail">

            </div>

        @endif

    @endisset

</div>

<button class="btn btn-success">

    Simpan

</button>