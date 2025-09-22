<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
  public function showLoginForm(Request $request)
{
    
    $isAdmin = $request->is('admin/*');

    return view('auth.login', [
        'type' => $isAdmin ? 'admin' : 'client'
    ]);
}


    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

    if (Auth::guard('client')->attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->route('client.dashboard'); 
    }

    if (Auth::guard('web')->attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->route('events.index'); 
    }

    return back()->with('error', 'Email ou mot de passe incorrect.');
    }

    public function logout(Request $request)
    {
        Auth::guard('client')->logout();
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    return redirect()->route('clients.accueil')->with('success', 'Déconnexion réussie.');
    }
}
