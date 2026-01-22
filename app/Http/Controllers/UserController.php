<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Http\Requests\UserStoreRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Models\Address;
use App\Models\Country;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
            $query = User::query();

    // Filter by user_name
    if ($request->filled('user_name')) {
        $query->where('name', 'like', '%' . $request->user_name . '%');
    }

    // Filter by gender
    if ($request->filled('gender')) {
        $query->where('gender', $request->gender);
    }

        $users = $query->paginate(10)->withQueryString();

        return view('users.index', compact('users'))
                    ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['countries'] = Country::get(["name", "id"]);
        return view('users.create',$data);
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(UserStoreRequest $request)
    // {
    //     User::create($request->validated());

    //     return redirect()->route('users.index')
    //                      ->with('success', 'User created successfully.');
    // }

// public function store(Request $request)
// {
//     $request->validate([
//         'user_name' => 'required|string',
//         'mobile' => 'required|regex:/^[6-9]\d{9}$/',
//         'dob' => 'required|date',
//         'gender' => 'required|in:Male,Female,Other',
//         'email' => 'required|email|unique:users,email',
//         'password' => 'required|min:6',

//         'addresses' => 'required|array',
//         'addresses.*.address_type' => 'required|string',
//         'addresses.*.door_street' => 'required|string',
//         'addresses.*.country_id' => 'required|exists:countries,id',
//         'addresses.*.state_id' => 'required|exists:states,id',
//         'addresses.*.city_id' => 'required|exists:cities,id',
//         'addresses.*.is_primary' => 'boolean'
//     ]);

//     DB::transaction(function () use ($request) {

//         $user = User::create([
//             'user_name' => $request->user_name,
//             'mobile' => $request->mobile,
//             'dob' => $request->dob,
//             'gender' => $request->gender,
//             'email' => $request->email,
//             'password' => Hash::make($request->password),
//         ]);

//         foreach ($request->addresses as $address) {
//             $user->addresses()->create($address);
//         }
//     });

//     return redirect()->route('users.index')
//         ->with('success', 'User created successfully');
// }
public function store(UserRequest $request)
{
    DB::transaction(function () use ($request) {

        $user = User::create([
            'name' => $request->user_name,
            'mobile' => $request->mobile,
            'dob' => $request->dob,
            'gender' => $request->gender,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        foreach ($request->addresses as $address) {
            $user->addresses()->create([
                'address_type' => $address['address_type'],
                'door_street' => $address['door_street'],
                'landmark' => $address['landmark'] ?? null,
                'country_id' => $address['country_id'],
                'state_id' => $address['state_id'],
                'city_id' => $address['city_id'],
                'primary' => isset($address['is_primary']) && $address['is_primary'] == 1 ? 'Yes' : 'No',

            ]);
        }
    });

    return redirect()->route('users.index')
        ->with('success', 'User created successfully');
}

    /**
     * Display the specified resource.
     */
    public function show($id, UserService $userService)
    {
        $user = $userService->getUserProfileById($id);
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        // $user = User::with('addresses')->find($user->id);
            $user->load(['addresses.country', 'addresses.state', 'addresses.city']);
    $countries = Country::all();

        
        return view('users.edit',compact('user','countries'));
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(UserUpdateRequest $request, string $id, User $user)
    // {
    //     $user->update($request->validated());

    //     return redirect()->route('users.index')
    //                     ->with('success','User updated successfully');
    // }
public function update(Request $request, User $user)
{
    DB::transaction(function () use ($request, $user) {

        $user->update([
            'name' => $request->user_name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'dob' => $request->dob,
            'gender' => $request->gender,
        ]);

        foreach ($request->addresses as $address) {

            $data = [
                'address_type' => $address['address_type'],
                'door_street' => $address['door_street'],
                'landmark' => $address['landmark'] ?? null,
                'country_id' => $address['country_id'],
                'state_id' => $address['state_id'],
                'city_id' => $address['city_id'],
                // 'is_primary' => isset($address['is_primary']) ? 'Yes' : 'No',
                'primary' => isset($address['is_primary']) && $address['is_primary'] == 1 ? 'Yes' : 'No',

            ];

            if (isset($address['id'])) {
                // Update existing
                Address::where('id', $address['id'])->update($data);
            } else {
                // Create new
                $user->addresses()->create($data);
            }
        }
    });

    return redirect()->route('users.index')
        ->with('success', 'User updated successfully');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( User $user)
    {
        $user->delete();

        return redirect()->route('users.index')
                        ->with('success','User deleted successfully');
    }
}
