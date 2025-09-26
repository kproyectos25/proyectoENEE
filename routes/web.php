<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//    return view('welcome');
//});

use App\Http\Controllers\LoginController;

Route::get('/', function () {
    return view('login');
})->name('login');

Route::post('/login', [LoginController::class, 'login'])->name('login.post');

Route::get('/cuadrilla', function () {
    return view('cuadrilla');
})->name('cuadrilla');

Route::get('/supervisor', function () {
    return view('supervisor');
})->name('supervisor');


use App\Models\Usuario;
use Illuminate\Http\Request;

Route::get('/usuario-info', function(Request $request){
    $id = $request->query('id');
    $usuario = Usuario::find($id); // Busca por ID usando el modelo

    if($usuario){
        return response()->json([
            'nombre' => $usuario->nombre,
            'id' => $usuario->id
        ]);
    }

    return response()->json([
        'nombre' => 'Desconocido',
        'id' => $id
    ]);
})->name('usuario.info');


// Ruta para que el js obtenga el nombre desde la base de datos
Route::get('/usuario-info', [LoginController::class, 'usuarioInfo'])->name('usuario.info');

Route::get('/usuario-info', function(Request $request){
    $usuario = DB::table('usuarios')->where('id', $request->id)->first();
    return response()->json($usuario);
});