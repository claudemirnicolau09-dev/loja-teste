<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $dados = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Informe o email.',
            'email.email' => 'Email invalido.',
            'password.required' => 'Informe a senha.',
        ]);

        if (Auth::attempt($dados)) {
            $request->session()->regenerate();
            return redirect('/produtos');
        }

        return back()->withErrors(['email' => 'Email ou senha incorretos.'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
