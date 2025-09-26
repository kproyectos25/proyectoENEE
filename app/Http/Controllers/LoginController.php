<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    // Método para mostrar la vista login
    public function index()
    {
        return view('login'); // Asegúrate de que tu vista se llame login.blade.php
    }

    // Método POST para validar login
    public function login(Request $request)
    {
        $id = $request->input('cuadrilla_id');

        // Buscar usuario en la base de datos
        $usuario = DB::table('usuarios')->where('id', $id)->first();

        if (!$usuario) {
            return back()->with('error', 'ID no válido');
        }

        // Retornar nombre y tipo para usar en la vista o modal
     
        // Redirige a la sección principal (por ahora usamos la misma vista)
        return view('login', [
            'usuario_nombre' => $usuario->nombre,
            'cuadrilla_id' => $usuario->id,
            'tipo' => $usuario->tipo
        ]);
    }

    // Método GET para devolver info del usuario (para el modal con AJAX)
public function info(Request $request)
{
    $usuario = DB::table('usuarios')->where('id', $request->id)->first();
    return response()->json([
        'nombre' => $usuario->nombre ?? null
    ]);
}
}