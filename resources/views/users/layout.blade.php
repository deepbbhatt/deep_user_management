<!DOCTYPE html>
<html>
<head>
    <title>Laravel 12 CRUD Application - ItSolutionStuff.com</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<style>
        legend {
    font-size: 14px;
    font-weight: 600;
}
</style>
<body>

<div class="container">
    @yield('content')
</div>
<script>
let index = 1;

function addAddress() {
    let html = `
    <div class="address-block border p-3 mb-3">
<fieldset>
    <legend>Address ${index}</legend>
<select class="form-control mb-2"
    name="addresses[${index}][address_type]">
    <option value="">-- Select Address Type --</option>
    <option value="home">Home</option>
    <option value="office">Office</option>
</select>
@php
    $countries = \App\Models\Country::all();
@endphp

        <input class="form-control mb-2"
            name="addresses[${index}][door_street]"
            placeholder="Door / Street">

        <input class="form-control mb-2"
            name="addresses[${index}][landmark]"
            placeholder="Landmark">

        <select class="form-control country-dropdown mb-2"
            name="addresses[${index}][country_id]">
            <option value="">-- Select Country --</option>
            @foreach ($countries as $country)
                <option value="{{ $country->id }}">{{ $country->name }}</option>
            @endforeach
        </select>

        <select class="form-control state-dropdown mb-2"
            name="addresses[${index}][state_id]">
            <option value="">-- Select State --</option>
        </select>

        <select class="form-control city-dropdown mb-2"
            name="addresses[${index}][city_id]">
            <option value="">-- Select City --</option>
        </select>

        <label>
            <input type="checkbox"
                name="addresses[${index}][is_primary]"
                value="1">
            Primary Address
        </label>
</fieldset>
    </div>`;

    document.getElementById('addresses').insertAdjacentHTML('beforeend', html);
    index++;
}
</script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
 <script>
$(document).on('change', '.country-dropdown', function () {
    let countryId = $(this).val();
    let addressBlock = $(this).closest('.address-block');
    let stateDropdown = addressBlock.find('.state-dropdown');
    let cityDropdown = addressBlock.find('.city-dropdown');

    stateDropdown.html('');
    cityDropdown.html('');

    $.post("{{ url('api/fetch-states') }}", {
        country_id: countryId,
        _token: '{{ csrf_token() }}'
    }, function (data) {
        stateDropdown.append('<option value="">-- Select State --</option>');
        $.each(data.states, function (i, state) {
            stateDropdown.append(`<option value="${state.id}">${state.name}</option>`);
        });
    });
});

$(document).on('change', '.state-dropdown', function () {
    let stateId = $(this).val();
    let addressBlock = $(this).closest('.address-block');
    let cityDropdown = addressBlock.find('.city-dropdown');

    cityDropdown.html('');

    $.post("{{ url('api/fetch-cities') }}", {
        state_id: stateId,
        _token: '{{ csrf_token() }}'
    }, function (data) {
        cityDropdown.append('<option value="">-- Select City --</option>');
        $.each(data.cities, function (i, city) {
            cityDropdown.append(`<option value="${city.id}">${city.name}</option>`);
        });
    });
});
</script>
</body>
</html>