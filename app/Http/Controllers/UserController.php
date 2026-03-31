<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //get users with pagination
        $users = DB::table('users')
            ->when($request->input('name'), function ($query, $name) {
                return $query->where('name', 'like', '%' . $name . '%');
            })
            ->orderByDesc('created_at')
            ->paginate(20);
        return view('pages.user.index', compact('users'));
    }

    //create
    public function create()
    {
        $subdistricts = DB::table('subdistricts')->get();
        return view('pages.user.create', compact('subdistricts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

       $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'nik' => 'required|string|max:16',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'rt' => 'nullable|string|max:10',
            'rw' => 'nullable|string|max:10',
            'subdistrict_id' => 'nullable|exists:subdistricts,id',
            'village_id' => 'nullable|exists:villages,id',
            'status' => 'nullable|in:people,member,leader',
            'roles' => 'nullable|in:user,admin,super_admin,tim',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:6480',
        ]);

        $data = $request->all();
        $data['password'] = Hash::make($request->input('password'));


        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('images/users', $filename, 'public');
            $data['image'] = $filePath;
        }

        User::create($data);
        return redirect()->route('user.index')->with('success', 'User created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return view('pages.user.show', [
            'user' => User::findOrFail($id),
        ]);
    }

    //edit
    public function edit($id)
    {
        $user = User::findOrFail($id);
        $subdistricts = DB::table('subdistricts')->get();
        return view('pages.user.edit', compact('user', 'subdistricts'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:6',
            'nik' => 'required|string|max:16',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'rt' => 'nullable|string|max:10',
            'rw' => 'nullable|string|max:10',
            'subdistrict_id' => 'nullable|exists:subdistricts,id',
            'village_id' => 'nullable|exists:villages,id',
            'status' => 'nullable|in:people,member,leader',
            'roles' => 'nullable|in:user,admin,super_admin,tim',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:6480',
        ]);

        $data = $request->all();
        $user = User::findOrFail($id);


        if ($request->input('password')) {
            $data['password'] = Hash::make($request->input('password'));
        } else {
            $data['password'] = $user->password;
        }


        if ($request->hasFile('image')) {

            if ($user->image) {
                Storage::disk('public')->delete($user->image);
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('images/users', $filename, 'public');
            $data['image'] = $filePath;
        }

        $user->update($data);
        return redirect()->route('user.index')->with('success', 'User updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->image) {
            Storage::disk('public')->delete($user->image);
        }

        $user->delete();
        return redirect()->route('user.index')->with('success', 'User deleted successfully');
    }
}
