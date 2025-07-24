<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AuthRequest;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function handle(AuthRequest $request)
    {
        $credentials = $request->only(['email', 'password']);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            // Vérification du rôle de l'utilisateur
            if ($user->role == 'admin') {
                return redirect()->route('dashboard');  // Rediriger l'admin vers le tableau de bord
            } elseif ($user->role == 'parrain') {
                return redirect()->route('parrains.index');  // Rediriger le parrain vers son tableau de bord
            } else {
                Auth::logout();
                return redirect()->back()->with('error_msg', 'Le rôle de l\'utilisateur n\'est pas valide.');
            }
        }

        return redirect()->back()->with('error_msg', 'Impossible de se connecter! Merci de réessayer.');
    }

    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
