@extends('users.layout')

@section('content')
<div class="container">

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">User Details</h4>
        </div>

        <div class="card-body">

            {{-- User Info --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">User Name</label>
                    <p class="form-control-plaintext">{{ $user->name }}</p>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Mobile</label>
                    <p class="form-control-plaintext">{{ $user->mobile }}</p>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Date of Birth</label>
                    <p class="form-control-plaintext">
                        {{ $user->dob?->format('d/m/Y') }}
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Gender</label>
                    <p class="form-control-plaintext">{{ $user->gender }}</p>
                </div>
            </div>

            <hr>

            {{-- Address Section --}}
            <h5 class="mb-3">Addresses</h5>

            @forelse($user->addresses as $address)
                <div class="card mb-3 border">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <strong>{{ ucfirst($address->address_type) }} Address</strong>

                        @if($address->is_primary)
                            <span class="badge bg-success">Primary</span>
                        @endif
                    </div>

                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-md-6">
                                <label class="fw-bold">Door / Street</label>
                                <p class="form-control-plaintext">
                                    {{ $address->door_street }}
                                </p>
                            </div>

                            <div class="col-md-6">
                                <label class="fw-bold">Landmark</label>
                                <p class="form-control-plaintext">
                                    {{ $address->landmark }}
                                </p>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-md-4">
                                <label class="fw-bold">City</label>
                                <p class="form-control-plaintext">
                                    {{ $address->city->name }}
                                </p>
                            </div>

                            <div class="col-md-4">
                                <label class="fw-bold">State</label>
                                <p class="form-control-plaintext">
                                    {{ $address->city->state->name }}
                                </p>
                            </div>

                            <div class="col-md-4">
                                <label class="fw-bold">Country</label>
                                <p class="form-control-plaintext">
                                    {{ $address->city->state->country->name }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">No addresses added.</p>
            @endforelse

        </div>

        {{-- Footer --}}
        <div class="card-footer text-end">
            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                Back
            </a>
            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-primary">
                Edit
            </a>
        </div>
    </div>

</div>
@endsection
