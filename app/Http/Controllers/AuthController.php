<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('welcome');
    }

    public function login(Request $request)
    {
        // Datos de usuario de prueba (esto normalmente vendría de una base de datos)
        $validUser = [
            'user' => 'admin',
            'password' => 'password'
        ];

        // Verificar credenciales
        if ($request->user === $validUser['user'] && 
            $request->password === $validUser['password']) {
            
            // Crear sesión básica
            session(['user' => $request->user]);
            return redirect('/dashboard');
        }

        return back()->with('error', 'Usuario o contraseña incorrectos');
    }
}
