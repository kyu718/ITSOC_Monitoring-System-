<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // Step 1: show email & username form
    public function showStep1()
    {
        return view('signin'); // step 1 form
    }

    // Step 1: handle email & username submission
    public function registerStep1(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email',
            'username' => 'required|string|max:255',
        ]);

        // Save step 1 data in session
        session([
            'register_email' => $request->email,
            'register_username' => $request->username
        ]);

        return redirect()->route('register.step2');
    }

    // Step 2: show password form
    public function showStep2()
    {
        // Ensure step 1 data exists
        if (!session()->has('register_email') || !session()->has('register_username')) {
            return redirect()->route('register.step1');
        }

        return view('signinnext'); // step 2 form
    }

    // Step 2: handle password & create user
    public function registerStep2(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        // Create user using session data
        User::create([
            'email' => session('register_email'),
            'username' => session('register_username'),
            'password' => Hash::make($request->password),
        ]);

        // Clear session
        session()->forget(['register_email', 'register_username']);

        return redirect('/login')->with('success', 'Account created successfully!');
    }
}
