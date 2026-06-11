<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{

    public function loginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {

        $user = DB::table('users')
            ->where('email', $request->email)
            ->where('status', 'activo')
            ->first();

        if ($user && Hash::check($request->password, $user->password)) {

            Session::put('user', $user);

            return redirect('/dashboard');
        }

        return back()->with('error','Credenciales incorrectas');
    }

    public function logout()
    {
        Session::forget('user');
        return redirect('/');
    }

}
