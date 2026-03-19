<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Show Admin Login Page
    public function showAdminLogin()
    {
        return view('auth.admin-login');
    }

    // Admin Login Logic
    public function adminLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            if (Auth::user()->role == 'admin') {
                return redirect('/admin/dashboard');
            } else {
                Auth::logout();
                return back()->with('error', 'Not an admin');
            }
        }

        return back()->with('error', 'Invalid credentials');
    }

    // Show Student Login Page
    public function showStudentLogin()
    {
        return view('auth.student-login');
    }

    // Student Login Logic
    public function studentLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            if (Auth::user()->role == 'student') {
                return redirect('/student/dashboard');
            } else {
                Auth::logout();
                return back()->with('error', 'Not a student');
            }
        }

        return back()->with('error', 'Invalid credentials');
    }
}