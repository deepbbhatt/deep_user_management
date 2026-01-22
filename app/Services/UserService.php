<?php
namespace App\Services;

use App\Models\User;

class UserService
{
    public function getUserProfileById($id)
    {
        return User::with([
            'addresses.city.state.country'
        ])->findOrFail($id);
    }
}
