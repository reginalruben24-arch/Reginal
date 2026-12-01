<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    private function messages(): array
    {
        return [
            'required'     => 'Le champ :attribute est obligatoire.',
            'string'       => 'Le champ :attribute doit être un texte.',
            'email'        => 'Le champ :attribute doit être une adresse email valide.',
            'max'          => 'Le champ :attribute ne doit pas dépasser :max caractères.',
            'min'          => 'Le champ :attribute doit contenir au moins :min caractères.',
            'confirmed'    => 'La confirmation du mot de passe ne correspond pas.',
            'email.unique' => 'Cet email est déjà utilisé.',
        ];
    }

    private function attributes(): array
    {
        return [
            'name'     => 'nom',
            'prenom'   => 'prénom',
            'email'    => 'email',
            'password' => 'mot de passe',
        ];
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'prenom'   => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], $this->messages(), $this->attributes());

        User::create($data);

        return redirect()->route('login')
            ->with('success', 'Bravo, vous êtes inscrit !');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], $this->messages(), $this->attributes());

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('bienvenue');
        }

        return back()
            ->withErrors(['email' => 'Email ou mot de passe incorrect.'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}