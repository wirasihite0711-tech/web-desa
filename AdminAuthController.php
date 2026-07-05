<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    public function login()
    {
        return view('admin.login');
    }

    public function prosesLogin(Request $request)
    {
        if(
            $request->username == 'admin' &&
            $request->password == 'admin123'
        ){
            session([
                'admin' => true
            ]);

            return redirect('/dashboard');
        }

        return back()->with('error','Username atau Password Salah');
    }

    public function dashboard()
    {
        if(!session('admin')){
            return redirect('/');
        }

        return view('admin.dashboard');
    }

    public function logout()
    {
        session()->flush();

        return redirect('/');
    }
}