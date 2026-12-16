<?php

namespace App\Http\Controllers;

use App\Models\Bebida;
use Illuminate\Http\Request;

class BebidaController extends Controller
{
    public function index()
    {
        $bebidas = Bebida::orderBy('nombre')->get();
        return view('bebidas.index', compact('bebidas'));
    }

    public function create()
    {
        return view('bebidas.create');
    }

    public function show(Bebida $bebida)
    {
        return view('bebidas.show', compact('bebida'));
    }

    public function edit(Bebida $bebida)
    {
        return view('bebidas.edit', compact('bebida'));
    }

   public function store(Request $request)
{
    $datos = $request->validate($this->reglas());
    $datos['disponible'] = $request->boolean('disponible');

    Bebida::create($datos);

    return redirect()->route('bebidas.index')->with('mensaje', 'Bebida creada');
}

public function update(Request $request, Bebida $bebida)
{
    $datos = $request->validate($this->reglas());
    $datos['disponible'] = $request->boolean('disponible');

    $bebida->update($datos);

    return redirect()->route('bebidas.index')->with('mensaje', 'Bebida actualizada');
}

public function destroy(Bebida $bebida)
{
    $bebida->delete();

    return redirect()->route('bebidas.index')->with('mensaje', 'Bebida eliminada');
}

private function reglas(): array
{
    return [
        'nombre'    => ['required', 'string', 'max:255'],
        'categoria' => ['required', 'string', 'max:100'],
        'precio'    => ['required', 'numeric', 'min:0'],
        'tamano_ml' => ['required', 'integer', 'min:1'],
    ];
}
}