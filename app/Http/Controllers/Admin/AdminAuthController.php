<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    // Kredensial Admin (bisa diganti dengan database nantinya)
    private $adminCredentials = [
        'email' => 'admin@kkn.com',
        'password' => 'admin123456'
    ];

    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($request->email === $this->adminCredentials['email'] && 
            $request->password === $this->adminCredentials['password']) {
            session(['admin_logged_in' => true, 'admin_email' => $request->email]);
            return redirect()->route('admin.dashboard')->with('success', 'Login berhasil!');
        }

        return back()->withErrors(['credentials' => 'Email atau password salah.'])->withInput();
    }

    public function logout()
    {
        session()->forget('admin_logged_in');
        session()->forget('admin_email');
        return redirect()->route('admin.login')->with('success', 'Logout berhasil!');
    }
}
