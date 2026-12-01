<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\Riwayat;
use App\Models\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ViewController extends Controller
{
    public function index()
    {
        $gejala = Gejala::all();
        $rule = Rule::all();
        $riwayat = Riwayat::orderBy('id', 'desc')->get();
        $riwayats = Riwayat::orderBy('id', 'desc')->limit(5)->get();
        return view('main.main', compact('gejala', 'rule', 'riwayat', 'riwayats'));
    }

    public function login()
    {
        return view('login.login');
    }

    public function dashboard()
    {
        $gejala = Gejala::all();
        $rule = Rule::all();
        $riwayat = Riwayat::orderBy('id', 'desc')->get();
        $riwayats = Riwayat::orderBy('id', 'desc')->limit(5)->get();
        return view('dashboard.dashboard', compact('gejala', 'rule', 'riwayat', 'riwayats'));
    }

    public function authenticate(Request $request)
    {
        $validasiData = $request->validate([
            'username' => ['required'],
            'password' => ['required']
        ]);

        if (Auth::attempt([
            'username' => $request->username,
            'password' => $request->password,
        ])) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return back()->with('error', 'Username atau Password salah!');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
