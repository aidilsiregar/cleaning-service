<div class="mb-3">

<label>Nama</label>

<input type="text"
       name="name"
       class="form-control"
       value="{{ old('name',$staff->name ?? '') }}">

</div>

<div class="mb-3">

<label>Email</label>

<input type="email"
       name="email"
       class="form-control"
       value="{{ old('email',$staff->email ?? '') }}">

</div>

<div class="mb-3">

<label>No HP</label>

<input type="text"
       name="phone"
       class="form-control"
       value="{{ old('phone',$staff->phone ?? '') }}">

</div>

@if(!isset($staff))

<div class="mb-3">

<label>Password</label>

<input type="password"
       name="password"
       class="form-control">

</div>

@endif

<button class="btn btn-success">

Simpan

</button>