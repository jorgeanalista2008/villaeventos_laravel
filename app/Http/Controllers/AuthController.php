<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Show login form.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->intended('/dashboard');
        }
        return view('auth.login');
    }

    /**
     * Handle login request.
     */
    public function login(Request $request)
    {
        $request->validate([
            'nombreUsuario' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where(function($query) use ($request) {
            $query->where('nombreUsuario', $request->nombreUsuario)
                  ->orWhere('email', $request->nombreUsuario);
        })->where('estatus', 1)->first();

        if ($user) {
            $passwordInput = $request->password;
            $legacyHash = sha1(md5($passwordInput));

            // Check modern Bcrypt OR legacy SHA1(MD5) password
            if (Hash::check($passwordInput, $user->password) || $user->password === $legacyHash) {
                
                // If it was legacy, upgrade it to bcrypt silently
                if ($user->password === $legacyHash) {
                    $user->password = Hash::make($passwordInput);
                }

                $user->ultimoLogin = now();
                $user->save();

                Auth::login($user, $request->has('remember'));

                $request->session()->regenerate();

                // Redirect based on role
                if ($user->isAdmin() || $user->isCajero()) {
                    return redirect()->intended('/dashboard');
                } elseif ($user->isMesero()) {
                    return redirect()->intended('/pos');
                } elseif ($user->isCocinero()) {
                    return redirect()->intended('/kds');
                }

                return redirect()->intended('/pos');
            }
        }

        return back()->withErrors([
            'nombreUsuario' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
        ])->onlyInput('nombreUsuario');
    }

    /**
     * Logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
