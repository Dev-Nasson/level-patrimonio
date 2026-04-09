<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Support\AccessLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'O campo email é obrigatório.',
            'email.email' => 'Digite um email válido.',
            'password.required' => 'O campo senha é obrigatório.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'validation_error',
                'errors' => $validator->errors(),
            ], 422);
        }

        if (!Auth::attempt($validator->validated(), $request->boolean('remember'))) {
            return response()->json([
                'status' => 'error',
                'message' => 'Email ou senha incorretos.',
            ], 401);
        }

        if (Auth::user()?->status === 'inactivo') {
            Auth::logout();
            return response()->json([
                'status' => 'error',
                'message' => 'Sua conta está inactiva. Contacte o administrador.',
            ], 403);
        }

        $request->session()->regenerate();
        AccessLogger::log($request, 'login', 'Entrada no sistema');

        return response()->json([
            'status' => 'success',
            'redirect' => route('dashboard'),
        ], 200);
    }

    public function logout(Request $request)
    {
        AccessLogger::log($request, 'logout', 'Saída do sistema');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
