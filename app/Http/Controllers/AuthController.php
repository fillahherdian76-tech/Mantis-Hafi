<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\User;
use App\Models\Role;


class AuthController extends Controller
{
    public function index (){
        return view ('login');
    }
    public function login (Request $request) : RedirectResponse{
        // validasi email dan password
        $crenditials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required','string']
        
        ]);

        // deklarasi input jika checkbox remember me di centang
        $remember = $request->boolean('remember');
        //mencoba apakah auth sesuai untuk login
        if(Auth::attempt($crenditials, $remember)){
            //untuk penetapan session login
            $request->session()->regenerate();
            //jika berhasil login mengalihkan ke dashboard dengan pesan berhasil
            return redirect()->intended(route('dashboard'))
            -> with('status', 'Welcome Back With me' . Auth::user()->name . '!'); 
        }
        //jika gagal kembali ke halaman login dengan pesan error
        return back()
        -> withInput($request->only('email', 'remember'))
        -> withErrors([
            'email' => 'Email atau Password Yang Ada Masukkan Salah woii'
        ]);
    }

}
