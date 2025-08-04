<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;



class LoginController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function register()
    {
        return view('register');
    }

    public function authanticate(Request $request)
    {
        $login = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt($login)) {
            if (Auth::user()->level == 'Admin') {
                return redirect()->intended('/Dashboard')->with('success', 'Login Berhasil')
                    ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
            } elseif(Auth::user()->level == 'Petugas') {
                return redirect()->intended('/Dashboard')->with('success', 'Login Berhasil')
                    ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
            } elseif (Auth::user()->level == 'Peminjam') {
                return redirect()->intended('/Peminjam')->with('success', 'Login Berhasil')
                    ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
            }

            // Default redirect if the user does not have any specific role
            return redirect()->intended('/')->with('success', 'Login Berhasil')
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        }

        return back()->with('loginError', 'Login gagal! Silahkan coba lagi');

    }

    public function store(Request $request)
{
    $validatedData = $request->validate([
        'name' => 'required|max:225',
        'email' => 'required|max:225|unique:users',
        'username' => 'required|max:225|unique:users',
        'password' => 'required|min:2|max:225',
        'level' => 'required|in:Peminjam', // Add this line to ensure the user is assigned the role 'Peminjam'
    ]);

    $validatedData['password'] = Hash::make($validatedData['password']);

    User::create($validatedData);

    return redirect()->route('welcome')->with('RegistSuccess', 'Akun Berhasil Ditambahkan');
}


    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->intended('/')->with('logout', 'berhasil logout');
    }
}