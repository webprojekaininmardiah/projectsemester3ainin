<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    //
    
    public function showLogin()
    {
        if (Session::has('admin_id')) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Session::put('admin_id', $user->id);
            Session::put('admin_name', $user->name);
            Session::put('admin_email', $user->email);
            return redirect()->route('admin.dashboard');
        }


        return back()->with('error', 'Email atau password salah!');
    }

    public function logout()
    {
        Session::flush();
        return redirect()->route('login');
    }
}
