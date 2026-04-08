<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(){
        return view('auth.login');
    }

    public function prosesLogin(Request $request){
        // LOGIN SEDERHANA (hardcode dulu)
        if($request->username == 'admin' && $request->password == '123'){
            session(['login' => true, 'role' => 'admin']);
            return redirect('/');
        }

        if($request->username == 'siswa' && $request->password == '123'){
            session(['login' => true, 'role' => 'siswa']);
            return redirect('/siswa');
        }

        return back()->with('error','Login gagal!');
    }

    public function logout(){
        session()->flush();
        return redirect('/login');
    }
}