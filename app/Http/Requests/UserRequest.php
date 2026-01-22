<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id;

        return [
            // USER TABLE
            'user_name' => [
                'required',
                'string',
                Rule::unique('users', 'name')->ignore($userId),
            ],

            'mobile' => [
                'required',
                'regex:/^\+?\d{10,12}$/',
            ],

            'dob' => 'required|date',
            'gender' => 'required|in:Male,Female,Other',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            // Password only required on CREATE
            'password' => $this->isMethod('post')
                ? 'required|min:6'
                : 'nullable|min:6',

            // ADDRESSES
            'addresses' => 'required|array|min:1',
            'addresses.*.address_type' => 'required|in:home,office',
            'addresses.*.door_street' => 'required|string',
            'addresses.*.landmark' => 'nullable|string',
            'addresses.*.country_id' => 'required|exists:countries,id',
            'addresses.*.state_id' => 'required|exists:states,id',
            'addresses.*.city_id' => 'required|exists:cities,id',
            'addresses.*.is_primary' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'addresses.required' => 'At least one address is required',
            'addresses.*.address_type.in' => 'Address type must be Home or Office',
            'mobile.regex' => 'Mobile number must be 10 to 12 digits, optionally starting with +',
        ];
    }
}
