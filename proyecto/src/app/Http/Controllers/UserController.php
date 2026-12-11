<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $usuarios = User::where('age', '>=', 18)
                ->where('zipCode', '=', 28080)
                ->get();

        return view('users.index', compact('usuarios'));
    }

    public function create()
    {
        // Creamos el usuario María utilizando el modelo
        $usuario = new User();
        $usuario->name = 'María García';
        $usuario->email = 'mgarcia@example.com';
        $usuario->password = Hash::make('123456');
        $usuario->age = 30;
        $usuario->address = 'Calle Mayor 1';
        $usuario->zipCode = 28080;
        $usuario->save();

        // Creamos el usuario Juan Pérez utilizando create()
        User::create([
            'name' => 'Juan Pérez',
            'email' => 'jperez@example.com',
            'password' => Hash::make('password'),
            'age' => 25,
            'address' => 'Calle Falsa 123',
            'zipCode' => 28080
        ]);

        // Creamos el usuario José Flores utilizando create()
        User::create([
            'name' => 'José Flores',
            'email' => 'jflores@example.com',
            'password' => Hash::make('flores'),
            'age' => 25,
            'address' => 'Calle Falsa 123',
            'zipCode' => 28080
        ]);

        // Redirigimos al listado de usuarios
        return redirect()->route('user.index');
    }
}


