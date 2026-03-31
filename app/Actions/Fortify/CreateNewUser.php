<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            'password' => $this->passwordRules(),
            'username' => ['required', 'string', 'max:255', 'unique:users'],
            'nik' => ['required', 'string', 'max:16'],
            'phone' => ['required', 'string', 'max:15'],
            'address' => ['required', 'string'],
            // 'rt' => ['required', 'string', 'max:3'],
            // 'rw' => ['required', 'string', 'max:3'],
            // 'subdistrict_id' => ['required', 'exists:subdistricts,id'],
            // 'village_id' => ['required', 'exists:villages,id'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'status' => ['nullable', 'in:people,member,leader'],
            'roles' => ['nullable', 'in:user,admin,super_admin,tim'],
            // 'image' => ['nullable', 'string'],
            // 'latlong' => ['nullable', 'string'],
        ])->validate();

        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'username' => $input['username'],
            'nik' => $input['nik'],
            'phone' => $input['phone'],
            'address' => $input['address'],
            // 'rt' => $input['rt'],
            // 'rw' => $input['rw'],
            // 'subdistrict_id' => $input['subdistrict_id'],
            // 'village_id' => $input['village_id'],
            // 'latlong' => $input['latlong'],
            'status' => $input['status'] ?? 'people',
            'roles' => $input['roles'] ?? 'user',
            'password' => Hash::make($input['password']),
            //'image' => $input['image'] ?? null,
        ]);
    }
}
