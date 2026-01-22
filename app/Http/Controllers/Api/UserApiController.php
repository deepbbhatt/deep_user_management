<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserApiController extends Controller
{
   public function show(User $user)
    {
        $user->load([
            'addresses.city.state.country'
        ]);

        $addresses = [];
        $count = 1;

        foreach ($user->addresses as $address) {

            $addresses[] = [
                'address_type' => $address->address_type,
                'address' . $count => [
                    'door/street' => $address->door_street,
                    'landmark' => $address->landmark,
                    'city' => $address->city->name,
                    'state' => $address->state->name,
                    'country' => $address->country->name,
                ],
                'primary' => $address->primary
            ];
            $count++;
        }

        return response()->json([
            'status_code' => 200,
            'message' => 'User details',
            'data' => [
                'user_name' => $user->user_name,
                'mobile' => $user->mobile,
                'dob' => $user->dob->format('d/m/Y'),
                'gender' => $user->gender,
                'Address' => $addresses
            ]
        ]);
    }
}
