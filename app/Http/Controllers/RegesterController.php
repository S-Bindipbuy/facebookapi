<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class RegesterController extends Controller
{
    public function register(Request $request)
{
    $validator = Validator::make($request->all(), [
        'fullname' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:6|confirmed',
    ], [
        'fullname.required' => 'Full name is required.',
        'email.required' => 'Email is required.',
        'email.email' => 'Please enter a valid email address.',
        'email.unique' => 'This email is already taken.',
        'password.required' => 'Password is required.',
        'password.min' => 'Password must be at least 6 characters.',
        'password.confirmed' => 'Password confirmation does not match.',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    User::create([
        'name' => $request->fullname,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    return redirect()->route('login')->with('success', 'Registered! Please verify your email before logging in.');
}


    public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    // Validate inputs
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    // Attempt login
    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect("allpost");
    }

    // If login fails, redirect back with error message
    return back()->withErrors([
        'email' => 'Invalid email or password.',
    ])->withInput($request->only('email'));
}


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

public function updateProfile(Request $request)
{
    $user = Auth::user();
    $action = $request->input('action');

    if ($action === 'save_password') {
        // Validate password inputs
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        // Check if old password is correct
        if (!Hash::check($request->old_password, $user->password)) {
            return back()->withErrors(['old_password' => 'Old password is incorrect'])->withInput();
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return back()->with('success', 'Password updated successfully.');
    }

    // Handle name update
    $request->validate([
        'fullName' => 'required|string|max:255',
    ]);

    $user->update([
        'name' => $request->fullName,
    ]);

    return back()->with('success', 'Full name updated successfully.');
}


}
