<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
class AuthController {
    public function showLogin() { return view('auth.login'); }
    public function showRegister() { return view('auth.register'); }
    public function register(Request $request) { $data=$request->validate(['name'=>'required|string|max:120','email'=>'required|email|unique:users','password'=>'required|string|min:10|confirmed']); $user=User::create($data); Auth::login($user); return redirect()->route('dashboard'); }
    public function login(Request $request) { $data=$request->validate(['email'=>'required|email','password'=>'required']); if (!Auth::attempt($data,$request->boolean('remember'))) return back()->withErrors(['email'=>'Those details did not match.'])->onlyInput('email'); $request->session()->regenerate(); return redirect()->intended(route('dashboard')); }
    public function logout(Request $request) { Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect('/'); }
}
