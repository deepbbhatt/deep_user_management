@extends('users.layout')

@section('content')
@if ($errors->has('addresses'))
    <div class="alert alert-danger">
        {{ $errors->first('addresses') }}
    </div>
@endif

@if ($errors->has('addresses.0.*'))
    <div class="alert alert-danger">
        Please fill all required address fields.
    </div>
@endif
<style>


</style>
<div class="card mt-5">
  <h2 class="card-header">Add New User</h2>
  <div class="card-body">

    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
        <a class="btn btn-primary btn-sm" href="{{ route('users.index') }}"><i class="fa fa-arrow-left"></i> Back</a>
    </div>

    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="inputName" class="form-label"><strong>User Name:</strong></label>
            <input
                type="text"
                name="user_name"
                class="form-control @error('user_name') is-invalid @enderror"
                id="inputName"
                value="{{ old('user_name') }}"
                placeholder="User Name">
            @error('user_name')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="inputEmail" class="form-label"><strong>Email:</strong></label>
            <input
                type="email"
                name="email"
                class="form-control @error('email') is-invalid @enderror"
                id="inputEmail"
                value="{{ old('email') }}"
                placeholder="Enter Email">
            @error('email')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="inputPassword" class="form-label"><strong>Password:</strong></label>
            <input
                type="password"
                name="password"
                class="form-control @error('password') is-invalid @enderror"
                id="inputPassword"
                placeholder="Enter Password">
            @error('password')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>

          <div class="mb-3">
            <label for="inputMobile" class="form-label"><strong>Mobile Number:</strong></label>
            <input
                type="text"
                name="mobile"
                class="form-control @error('mobile') is-invalid @enderror"
                id="inputMobile"
                placeholder="Enter Mobile"
                value="{{ old('mobile') }}">
            @error('mobile')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>

          <div class="mb-3">
            <label for="inputDob" class="form-label"><strong>DOB:</strong></label>
            <input
                type="date"
                name="dob"
                class="form-control @error('dob') is-invalid @enderror"
                id="inputDob"
                placeholder="Enter dob"
                value="{{ old('dob') }}">
            @error('dob')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>

          <div class="mb-3">
            <label for="inputDob" class="form-label"><strong>Gender:</strong></label>
                <select name="gender" class="form-control @error('gender') is-invalid @enderror">
                    <option value="">Select Gender</option>
                    <option value="Male" {{ old('gender')=='Male'?'selected':'' }}>Male</option>
                    <option value="Female" {{ old('gender')=='Female'?'selected':'' }}>Female</option>
                    <option value="Other" {{ old('gender')=='Other'?'selected':'' }}>Other</option>
                </select>

            @error('gender')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>
<div id="addresses">

<div class="address-block mb-3">
<fieldset class="border p-3 rounded">
    <legend class="float-none w-auto px-2">Address</legend>

    {{-- Address Type --}}
    <select class="form-control mb-2 @error('addresses.0.address_type') is-invalid @enderror"
        name="addresses[0][address_type]">
        <option value="">-- Select Address Type --</option>
        <option value="home" {{ old('addresses.0.address_type') == 'home' ? 'selected' : '' }}>Home</option>
        <option value="office" {{ old('addresses.0.address_type') == 'office' ? 'selected' : '' }}>Office</option>
    </select>
    @error('addresses.0.address_type')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    {{-- Door / Street --}}
    <input class="form-control mb-2 @error('addresses.0.door_street') is-invalid @enderror"
        name="addresses[0][door_street]"
        value="{{ old('addresses.0.door_street') }}"
        placeholder="Door / Street">
    @error('addresses.0.door_street')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    {{-- Landmark --}}
    <input class="form-control mb-2"
        name="addresses[0][landmark]"
        value="{{ old('addresses.0.landmark') }}"
        placeholder="Landmark">

    {{-- Country --}}
    <select class="form-control country-dropdown mb-2 @error('addresses.0.country_id') is-invalid @enderror"
        name="addresses[0][country_id]">
        <option value="">-- Select Country --</option>
        @foreach ($countries as $country)
            <option value="{{ $country->id }}"
                {{ old('addresses.0.country_id') == $country->id ? 'selected' : '' }}>
                {{ $country->name }}
            </option>
        @endforeach
    </select>
    @error('addresses.0.country_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    {{-- State --}}
    <select class="form-control state-dropdown mb-2 @error('addresses.0.state_id') is-invalid @enderror"
        name="addresses[0][state_id]">
        <option value="">-- Select State --</option>
    </select>
    @error('addresses.0.state_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    {{-- City --}}
    <select class="form-control city-dropdown mb-2 @error('addresses.0.city_id') is-invalid @enderror"
        name="addresses[0][city_id]">
        <option value="">-- Select City --</option>
    </select>
    @error('addresses.0.city_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    {{-- Primary --}}
    <div class="form-check mt-2">
        <input class="form-check-input"
            type="checkbox"
            name="addresses[0][is_primary]"
            value="1"
            {{ old('addresses.0.is_primary') ? 'checked' : '' }}>
        <label class="form-check-label">Primary Address</label>
    </div>

</fieldset>
</div>

</div>

<button type="button" class="btn btn-secondary" onclick="addAddress()">Add Address</button>

    <button type="submit" class="btn btn-success"><i class="fa-solid fa-floppy-disk"></i> Submit</button>
    </form>

  </div>
</div>

<script>
    </script>
@endsection
