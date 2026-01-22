@extends('users.layout')

@section('content')

<div class="card mt-5">
  <h2 class="card-header">Edit User</h2>
  <div class="card-body">

    <a class="btn btn-primary btn-sm mb-3" href="{{ route('users.index') }}">Back</a>

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- User Name -->
        <div class="mb-3">
            <label><strong>User Name:</strong></label>
            <input type="text" name="user_name"
                class="form-control"
                value="{{ old('user_name', $user->name) }}">
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label><strong>Email:</strong></label>
            <input type="email" name="email"
                class="form-control"
                value="{{ old('email', $user->email) }}">
        </div>

        <!-- Mobile -->
        <div class="mb-3">
            <label><strong>Mobile:</strong></label>
            <input type="number" name="mobile"
                class="form-control"
                value="{{ old('mobile', $user->mobile) }}">
        </div>

        <!-- DOB -->
        <div class="mb-3">
            <label><strong>DOB:</strong></label>
            <input type="date" name="dob"
                class="form-control"
                value="{{ old('dob', $user->dob ? $user->dob->format('Y-m-d') : '') }}">
        </div>

        <!-- Gender -->
        <div class="mb-3">
            <label><strong>Gender:</strong></label>
            <select name="gender" class="form-control">
                <option value="Male" {{ $user->gender == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ $user->gender == 'Female' ? 'selected' : '' }}>Female</option>
                <option value="Other" {{ $user->gender == 'Other' ? 'selected' : '' }}>Other</option>
            </select>
        </div>
        <div id="addresses">

@foreach ($user->addresses as $index => $address)

<div class="address-block border p-3 mb-3">
<fieldset class="border p-3 rounded">
    <legend class="float-none w-auto px-2">Address</legend>
<input type="hidden" name="addresses[{{ $index }}][id]" value="{{ $address->id }}">

<!-- Address Type -->
<select class="form-control mb-2"
    name="addresses[{{ $index }}][address_type]">
    <option value="home" {{ $address->address_type == 'home' ? 'selected' : '' }}>Home</option>
    <option value="office" {{ $address->address_type == 'office' ? 'selected' : '' }}>Office</option>
</select>

<!-- Door Street -->
<input class="form-control mb-2"
    name="addresses[{{ $index }}][door_street]"
    value="{{ $address->door_street }}">

<!-- Landmark -->
<input class="form-control mb-2"
    name="addresses[{{ $index }}][landmark]"
    value="{{ $address->landmark }}">

<!-- Country -->
<select class="form-control country-dropdown mb-2"
    name="addresses[{{ $index }}][country_id]">
    @foreach ($countries as $country)
        <option value="{{ $country->id }}"
            {{ $address->country_id == $country->id ? 'selected' : '' }}>
            {{ $country->name }}
        </option>
    @endforeach
</select>

<!-- State -->
<select class="form-control state-dropdown mb-2"
    name="addresses[{{ $index }}][state_id]">
    <option value="{{ $address->state_id }}">
        {{ $address->state->name }}
    </option>
</select>

<!-- City -->
<select class="form-control city-dropdown mb-2"
    name="addresses[{{ $index }}][city_id]">
    <option value="{{ $address->city_id }}">
        {{ $address->city->name }}
    </option>
</select>

<!-- Primary -->
<label>
    <input type="checkbox"
        name="addresses[{{ $index }}][is_primary]"
        value="1"
        {{ $address->primary == 'Yes' ? 'checked' : '' }}>
    Primary Address
</label>
</fieldset>
</div>

@endforeach
</div>
<button type="button" class="btn btn-secondary" onclick="addAddress()">Add Address</button>

<button type="submit" class="btn btn-success">Update</button>
</form>

</div>
</div>


@endsection
