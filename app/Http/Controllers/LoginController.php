<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class LoginController extends Controller
{
    //menampilkan view
    public function index()
    {

        return view('login');
    }
    //proses input validasi
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);
        //proses login
        $user = User::where('username', $request->username)->first();
        if ($user && md5($request->password == $user->password)) {
            // Simpan sesi manual 
            Auth::login($user);
            session([
                'last_activity' => time()
            ]);

            return redirect('home');
        }
        // login salah username / password
        return back()->with(['error' => 'The credentials do not match our records.'])->withInput();
    }
    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect('/login')->with(true);
    }
}
