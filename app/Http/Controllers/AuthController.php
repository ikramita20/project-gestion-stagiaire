<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('name', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'name' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
        ])->onlyInput('name');
    }

    public function generateAdmin()
    {
        $name = 'hanane';
        $password = 'bcs2025';

        $user = User::where('name', $name)->first();
        
        if (!$user) {
            User::create([
                'name' => $name,
                'password' => Hash::make($password),
            ]);
            return "Administrateur créé : Nom d'utilisateur : $name | Mot de passe : $password";
        }
        
        return "L'administrateur existe déjà";
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}