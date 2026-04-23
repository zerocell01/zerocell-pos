<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;

class AuthController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function proses(Request $request)
    {
        $admin = Admin::where('username',$request->login)
        ->where('password',$request->password)
        ->first();

        if($admin){
            session(['admin' => true]);
            return redirect('/dashboard');
        }

        return back()->with('error','Username / Password salah');
    }

    public function logout()
    {
        session()->forget('admin');
        return redirect('/login');
    }
}