<?php

namespace App\Http\Controllers\Maintenance;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function index()
    {
        $users = User::paginate(10);
        return view('maintenance.users.index', compact('users'));
    }

    public function create()
    {
        return view('maintenance.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'lastname' => 'required|string|max:50',
            'firstname' => 'required|string|max:50',
            'middle_initial' => 'nullable|string|max:1',
            'prefix' => 'nullable|string|max:5',
            'address' => 'required|string|max:255',
            'sex' => 'required|in:Male,Female',
            'role' => 'in:staff', // frozen
            'email' => 'required|email|unique:users,email',
            'password' => [
                'required',
                'confirmed',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*?&]/'
            ],
        ]);

        User::create([
            'lastname' => $request->lastname,
            'firstname' => $request->firstname,
            'middle_initial' => $request->middle_initial,
            'prefix' => $request->prefix,
            'address' => $request->address,
            'sex' => $request->sex,
            'role' => 'staff',
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('maintenance.users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        return view('maintenance.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'lastname' => 'required|string|max:50',
            'firstname' => 'required|string|max:50',
            'middle_initial' => 'nullable|string|max:1',
            'prefix' => 'nullable|string|max:5',
            'address' => 'required|string|max:255',
            'sex' => 'required|in:Male,Female',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update($request->only([
            'lastname', 'firstname', 'middle_initial', 'prefix',
            'address', 'sex', 'email'
        ]));

        return redirect()->route('maintenance.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('maintenance.users.index')->with('success', 'User deleted successfully.');
    }
}