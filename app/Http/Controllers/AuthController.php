<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Hiển thị form login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Xử lý login
    public function login(Request $request)
    {

        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required'
        ]);

        $user = User::where('email',$request->email)
                    ->where('role',$request->role)
                    ->first();

        if(!$user || !Hash::check($request->password,$user->password)){
            return back()->with('error','Sai email, mật khẩu hoặc vai trò');
        }

        Auth::login($user);

     $request->session()->regenerate();

    // Điều hướng theo vai trò
        if($user->role == 'citizen'){
            return redirect('/dashboard');
        }

        if($user->role == 'rescuer'){
            return redirect('/rescuer/dashboard');
        }

        if($user->role == 'admin'){
            return redirect('/admin/dashboard');
    }

}

    // Hiển thị form đăng ký
    public function showRegister()
    {
        return view('auth.register');
    }

    // Xử lý đăng ký
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'required',
            'password' => 'required|min:6',
            'role' => 'required'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);

        return redirect('/login')->with('success', 'Đăng ký thành công');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}