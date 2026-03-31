<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    // Register All Role
    public function register(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:users|max:100',
            'password' => 'required|min:6',
            'username' => 'required|unique:users|max:100',
            'nik' => 'required|unique:users|max:16',
            'phone' => 'required|max:15',
            'address' => 'nullable|string',
            'rt' => 'nullable|string|max:3',
            'rw' => 'nullable|string|max:3',
            'subdistrict_id' => 'required|integer',
            'village_id' => 'required|integer',
            'latlong' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:6480',
        ]);

        // Determine role and default status based on route or other conditions
        $role = $request->routeIs('register.admin') ? 'admin' : ($request->routeIs('register.tim') ? 'tim' : 'user');
        $status = $role === 'admin' ? 'leader' : 'people';

        // Handle file upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('images/users', $filename, 'public');
            $validated['image'] = $filePath;
        } else {
            $validated['image'] = '';
        }

        // Encrypt password
        $validated['password'] = Hash::make($validated['password']);

        // Set default values
        $validated['roles'] = $role;
        $validated['status'] = $status;
        $validated['fcm_id'] = ''; // Optional

        // Create user
        $user = User::create($validated);

        // Generate token
        $token = $user->createToken('auth_token')->plainTextToken;

        // Return response
        return response()->json([
            'message' => 'Register success',
            'access_token' => $token,
            'user' => $user,
        ], 201);
    }

    // Register User
    public function userRegister(Request $request)
    {
        return $this->register($request);
    }

    // Register Admin
    public function adminRegister(Request $request)
    {
        $request->request->add(['route' => 'register.admin']); // Set route parameter
        return $this->register($request);
    }

    // Register Tim
    public function timRegister(Request $request)
    {
        $request->request->add(['route' => 'register.tim']); // Set route parameter
        return $this->register($request);
    }

    // Login
    public function login(Request $request)
    {
        // Validate the request
        $credentials = $request->validate([
            'username' => 'required_without:email',
            'email' => 'required_without:username|email',
            'password' => 'required',
        ]);

        // Try to find user by username or email
        // $user = User::where('email', $request->email)
        //     ->orWhere('username', $request->username)
        //     ->first();
        $user = User::where(function ($query) use ($credentials) {
            if (isset($credentials['email'])) {
                $query->where('email', $credentials['email']);
            }

            if (isset($credentials['username'])) {
                $query->orWhere('username', $credentials['username']);
            }
        })->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        // Generate token
        $token = $user->createToken('auth_token')->plainTextToken;

        // Return response
        return response()->json([
            'message' => 'Login success',
            'access_token' => $token,
            'user' => $user,
        ], 200);
    }

    // Logout
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout success'], 200);
    }

    // Update User
    public function updateUser(Request $request)
    {
        // Mendapatkan pengguna yang terautentikasi
        $user = $request->user();

        // Cek jika user tidak ditemukan
        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        // Validasi input
        $validated = $request->validate([
            'name' => 'sometimes|required|max:100',
            'email' => 'sometimes|required|email|unique:users,email,' . $user->id,
            'password' => 'sometimes|nullable|min:6',
            'username' => 'sometimes|required|unique:users,username,' . $user->id,
            'nik' => 'sometimes|required|unique:users,nik,' . $user->id,
            'phone' => 'sometimes|nullable|unique:users,phone,' . $user->id,
            'address' => 'sometimes|nullable|string',
            'rt' => 'sometimes|nullable|string',
            'rw' => 'sometimes|nullable|string',
            'subdistrict_id' => 'sometimes|nullable|exists:subdistricts,id',
            'village_id' => 'sometimes|nullable|exists:villages,id',
            'status' => 'sometimes|nullable|string',
            'latlong' => 'sometimes|nullable|string',
            'roles' => 'sometimes|nullable',
            'image' => 'sometimes|nullable|image|mimes:jpeg,png,jpg,gif,svg|max:6480',
            'fcm_id' => 'sometimes|nullable|string'
        ]);

        // Meng-hash password jika disediakan
        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        // Mengunggah gambar jika ada
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('images/users', $filename, 'public');
            $validated['image'] = $filePath;
        }

        // Memperbarui data user
        $user->update($validated);

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $user,
        ], 200);
    }

    // Update Latlong User
    public function updateLatlong(Request $request)
    {
        // Mendapatkan pengguna yang terautentikasi
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        // Validasi request
        $validated = $request->validate([
            'latlong' => 'required|string',
            'disaster_location' => 'sometimes|nullable|string',
        ]);

        // Perbarui latlong dan atribut terkait lainnya jika disediakan
        $user->latlong = $validated['latlong'];

        if (isset($validated['disaster_location'])) {
            $user->disaster_location = $validated['disaster_location'];
        }

        // Simpan data user
        $user->save();

        return response()->json([
            'message' => 'Koordinat dan alamat berhasil diperbarui',
            'user' => $user
        ], 200);
    }



    //Update FCM ID
    public function updateFcmId(Request $request)
    {
        $validated = $request->validate([
            'fcm_id' => 'required',
        ]);

        $user = $request->user();
        $user->fcm_id = $validated['fcm_id'];
        $user->save();

        return response()->json([
            'message' => 'FCM ID Updated',
        ], 200);
    }

    public function getUserByLeader()
    {
        // Ambil semua pengguna yang memiliki status 'leader'
        $leaders = User::where('status', 'leader')
        ->whereNotIn('roles', ['admin', 'super_admin'])
        ->get();

        // Return data dalam bentuk JSON
        return response()->json([
            'message' => 'Users with status leader retrieved successfully',
            'data' => $leaders,
        ], 200);
    }

    public function getUserByMember()
    {
        // Ambil semua pengguna yang memiliki status 'member'
        $members = User::where('status', 'member')
        ->whereNotIn('roles', ['admin', 'super_admin'])
        ->get();

        // Return data dalam bentuk JSON
        return response()->json([
            'message' => 'Users with status member retrieved successfully',
            'data' => $members,
        ], 200);
    }

    // Delete User
    public function deleteUser(Request $request)
    {

        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        if ($user->image) {
            Storage::disk('public')->delete($user->image);
        }

        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully'
        ], 200);
    }
}
