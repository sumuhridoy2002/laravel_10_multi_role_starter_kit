<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StaffController extends Controller
{
    public function index()
    {
        $staffs = User::where('role', 'staff')->latest()->get();
        return view('backend.staff.index', compact('staffs'));
    }

    public function create()
    {
        return view('backend.staff.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', 'unique:users,email'],
            'phone'       => ['nullable', 'string', 'unique:users,phone', 'regex:/^(?:\+88|88)?(01[3-9]\d{8})$/'], # Bangladeshi Phone Number Regex
            'password'    => ['required', 'min:8'],
            'permissions' => ['required', 'array']
        ], [
            'phone.regex' => 'Please provide a valid Bangladeshi phone number.'
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->role = 'staff';
        $user->password = bcrypt($request->password);
        $user->permissions = $request->permissions;

        if ($request->hasFile('avatar')) {
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        $user->save();
        return redirect()->route('staff.index')->with('success', 'Staff created successfully!');
    }

    public function edit(User $staff)
    {
        return view('backend.staff.edit', compact('staff'));
    }

    public function update(Request $request, User $staff)
    {
        $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'email', 'unique:users,email,' . $staff->id],
            'phone'       => ['nullable', 'string', 'unique:users,phone,' . $staff->id, 'regex:/^(?:\+88|88)?(01[3-9]\d{8})$/'], # Bangladeshi Phone Number Regex
            'password'    => ['nullable', 'min:8'],
            'permissions' => ['required', 'array']
        ], [
            'phone.regex' => 'Please provide a valid Bangladeshi phone number.'
        ]);

        $staff->name = $request->name;
        $staff->email = $request->email;
        $staff->phone = $request->phone;
        $staff->permissions = $request->permissions;

        if ($request->filled('password')) {
            $staff->password = bcrypt($request->password);
        }

        if ($request->hasFile('avatar')) {
            if ($staff->avatar) Storage::disk('public')->delete($staff->avatar);
            $staff->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        $staff->save();
        return redirect()->route('staff.index')->with('success', 'Staff updated successfully!');
    }

    public function destroy(User $staff)
    {
        if ($staff->avatar) Storage::disk('public')->delete($staff->avatar);
        $staff->delete();
        return back()->with('success', 'Staff deleted successfully!');
    }
}