<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Models\Bebida;
use App\Http\Controllers\BebidaController;

Route::resource('bebidas', BebidaController::class);

Route::prefix('nivel1/bebidas')->group(function () {
      // Ejercicio 2a: todos
    Route::get('/', fn () => DB::select('SELECT * FROM bebidas'));

    // Ejercicio 3b: estadísticas
    Route::get('/stats', function () {
        $total = DB::select('SELECT COUNT(*) AS total FROM bebidas')[0]->total;
        $media = DB::select('SELECT AVG(precio) AS media FROM bebidas')[0]->media;
        return ['total' => $total, 'precio_medio' => round($media, 2)];
    });

    // Ejercicio 4a: insertar
    Route::get('/insertar', function () {
        DB::insert(
            'INSERT INTO bebidas (nombre, categoria, precio, tamano_ml, disponible, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, NOW(), NOW())',
            ['Capuchino', 'café', 2.10, 180, 1]
        );
        return ['mensaje' => 'Capuchino insertado'];
    });

    // Ejercicio 3a: baratos
    Route::get('/baratos/{precio}', fn ($precio) => DB::select(
        'SELECT * FROM bebidas WHERE precio <= ? ORDER BY precio ASC', [$precio]
    ));

    // Ejercicio 2c: filtro por categoría
    Route::get('/filtro/{categoria}', fn ($categoria) => DB::select(
        'SELECT * FROM bebidas WHERE categoria = ?', [$categoria]
    ));

    // Ejercicio 4b: actualizar precio
    Route::get('/actualizar/{id}/{precio}', function ($id, $precio) {
        $filas = DB::update('UPDATE bebidas SET precio = ?, updated_at = NOW() WHERE id = ?', [$precio, $id]);
        return ['mensaje' => "$filas fila(s) actualizada(s)"];
    });

    // Ejercicio 4c: eliminar
    Route::get('/eliminar/{id}', function ($id) {
        $filas = DB::delete('DELETE FROM bebidas WHERE id = ?', [$id]);
        return ['mensaje' => "$filas fila(s) eliminada(s)"];
    });

    // Ejercicio 2b: uno por id (al final)
    Route::get('/{id}', function ($id) {
        $res = DB::select('SELECT * FROM bebidas WHERE id = ?', [$id]);
        return $res[0] ?? response()->json(['error' => 'No existe'], 404);
    })->whereNumber('id');
});

Route::prefix('nivel2/bebidas')->group(function () {

    // Ejercicio 5a
    Route::get('/', fn () => DB::table('bebidas')->get());

    // Ejercicio 6a: estadísticas
    Route::get('/stats', fn () => [
        'total'  => DB::table('bebidas')->count(),
        'media'  => round(DB::table('bebidas')->avg('precio'), 2),
        'maximo' => DB::table('bebidas')->max('precio'),
        'minimo' => DB::table('bebidas')->min('precio'),
    ]);

    // Ejercicio 7a: insertar
    Route::get('/insertar', function () {
        DB::table('bebidas')->insert([
            'nombre' => 'Latte',
            'categoria' => 'café',
            'precio' => 2.40,
            'tamano_ml' => 250,
            'disponible' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return ['mensaje' => 'Latte insertado'];
    });

    // Ejercicio 6b: buscar por texto
    Route::get('/buscar/{texto}', fn ($texto) => DB::table('bebidas')
        ->where('nombre', 'LIKE', "%{$texto}%")
        ->get());

    // Ejercicio 5c: filtro por categoría
    Route::get('/filtro/{categoria}', fn ($categoria) => DB::table('bebidas')
        ->where('categoria', $categoria)
        ->get());

    // Ejercicio 7b: actualizar
    Route::get('/actualizar/{id}/{precio}', function ($id, $precio) {
        $filas = DB::table('bebidas')->where('id', $id)
            ->update(['precio' => $precio, 'updated_at' => now()]);
        return ['mensaje' => "$filas fila(s) actualizada(s)"];
    });

    // Ejercicio 7c: eliminar
    Route::get('/eliminar/{id}', function ($id) {
        $filas = DB::table('bebidas')->where('id', $id)->delete();
        return ['mensaje' => "$filas fila(s) eliminada(s)"];
    });

    // Ejercicio 5b: uno por id (al final)
    Route::get('/{id}', function ($id) {
        $bebida = DB::table('bebidas')->where('id', $id)->first();
        return $bebida ?? response()->json(['error' => 'No existe'], 404);
    })->whereNumber('id');
});

Route::prefix('nivel3/bebidas')->group(function () {

    // 9a: todos
    Route::get('/', fn () => Bebida::all());

    // Insertar
    Route::get('/insertar', function () {
        $bebida = Bebida::create([
            'nombre' => 'Moka',
            'categoria' => 'café',
            'precio' => 2.60,
            'tamano_ml' => 250,
            'disponible' => true,
        ]);
        return $bebida;
    });

    // 9c: filtro por categoría
    Route::get('/filtro/{categoria}', fn ($categoria) => Bebida::where('categoria', $categoria)->get());

    // 9e: actualizar (find + modificar + save)
    Route::get('/actualizar/{id}/{precio}', function ($id, $precio) {
        $bebida = Bebida::findOrFail($id);
        $bebida->precio = $precio;
        $bebida->save();
        return $bebida;
    });

    // 9f: eliminar
    Route::get('/eliminar/{id}', function ($id) {
        $bebida = Bebida::findOrFail($id);
        $bebida->delete();
        return ['mensaje' => "Bebida {$id} eliminada"];
    });

    // 9b: uno por id. find() devuelve null si no existe; findOrFail() lanza un 404.
    Route::get('/{id}', fn ($id) => Bebida::findOrFail($id))->whereNumber('id');
});
