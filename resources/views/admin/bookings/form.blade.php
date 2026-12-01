<div class="mb-3">

<label>Customer</label>

<select name="user_id" class="form-control">

@foreach($customers as $customer)

<option
value="{{ $customer->id }}"
{{ old('user_id',$booking->user_id ?? '')==$customer->id ? 'selected':'' }}>

{{ $customer->name }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Service</label>

<select name="service_id" class="form-control">

@foreach($services as $service)

<option
value="{{ $service->id }}"
{{ old('service_id',$booking->service_id ?? '')==$service->id ? 'selected':'' }}>

{{ $service->name }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Staff</label>

<select name="staff_id" class="form-control">

<option value="">Belum Ditentukan</option>

@foreach($staffs as $staff)

<option
value="{{ $staff->id }}"
{{ old('staff_id',$booking->staff_id ?? '')==$staff->id ? 'selected':'' }}>

{{ $staff->name }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Tanggal Booking</label>

<input
type="date"
name="booking_date"
class="form-control"
value="{{ old('booking_date',$booking->booking_date ?? '') }}">

</div>

<div class="mb-3">

<label>Jam Booking</label>

<input
type="time"
name="booking_time"
class="form-control"
value="{{ old('booking_time',$booking->booking_time ?? '') }}">

</div>

<div class="mb-3">

<label>Alamat</label>

<textarea
name="address"
class="form-control">{{ old('address',$booking->address ?? '') }}</textarea>

</div>

<button class="btn btn-success">

Simpan

</button>