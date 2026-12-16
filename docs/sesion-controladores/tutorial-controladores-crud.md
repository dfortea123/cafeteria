# Sesión: controladores, vistas y CRUD en Laravel

## Objetivos y punto de partida

En esta sesión pasamos de rutas que devuelven JSON a una aplicación con **controlador, vistas HTML y formularios** sobre la misma tabla de los ejercicios. Al acabar, cada alumno puede listar, ver, crear, editar y borrar registros desde el navegador, con validación.

Los ejemplos usan la tabla `bebidas` y el modelo `Bebida` de la cafetería. Cada alumno lo hace con su propio tema, tabla y campos.

**Qué aprenderás**

- Mover la lógica de `routes/web.php` a un controlador.
- Declarar las siete rutas de un CRUD con una sola línea (`Route::resource`).
- Mostrar datos en páginas con plantillas Blade.
- Crear, editar y borrar con formularios y el token CSRF.
- Validar lo que escribe el usuario y mostrar los errores.

**Requisitos**

- Los ejercicios de los tres niveles funcionan y están subidos a GitHub.
- Trabaja en una rama nueva, para no tocar la entrega:

```bash
git switch -c sesion-controladores
```

### Repaso de la entrega: tres errores que se repiten

| Error visto | Por qué ocurre | Cómo evitarlo |
| --- | --- | --- |
| `/nivel1/bebidas/baratos/stats` devuelve `[]` | Laravel lo lee como `baratos/{precio}` con `precio = "stats"` | Escribir bien la URL y comprobar con `php artisan route:list` |
| Una ruta con `{id}` se come a `/stats` o `/insertar` | Gana la primera ruta que encaja; la de `{id}` encaja con todo | Rutas fijas primero, `{id}` al final y con `->whereNumber('id')` |
| `git push` rechazado al trabajar en casa | Se creó otro proyecto en vez de clonar el de GitHub | `git clone`, `composer install`, copiar `.env` y `php artisan key:generate` |

El segundo punto es la razón de que hoy usemos `Route::resource`: Laravel declara las rutas en el orden correcto por nosotros.

## 1. Del `routes/web.php` al controlador

Un **controlador** es una clase que agrupa la lógica de una entidad. Las rutas solo dicen «esta URL la atiende este método».

```bash
php artisan make:controller BebidaController --resource --model=Bebida
```

Crea `app/Http/Controllers/BebidaController.php` con siete métodos vacíos. En `routes/web.php` basta con una línea:

```php
use App\Http\Controllers\BebidaController;

Route::resource('bebidas', BebidaController::class);
```

Comprueba lo que ha creado:

```bash
php artisan route:list --name=bebidas
```

| Verbo | URL | Método del controlador | Para qué sirve |
| --- | --- | --- | --- |
| GET | `/bebidas` | `index` | Listado |
| GET | `/bebidas/create` | `create` | Formulario de alta |
| POST | `/bebidas` | `store` | Guarda una bebida nueva |
| GET | `/bebidas/{bebida}` | `show` | Detalle de una bebida |
| GET | `/bebidas/{bebida}/edit` | `edit` | Formulario de edición |
| PUT/PATCH | `/bebidas/{bebida}` | `update` | Guarda los cambios |
| DELETE | `/bebidas/{bebida}` | `destroy` | Borra la bebida |

Fíjate en el orden: `/bebidas/create` está declarada **antes** que `/bebidas/{bebida}`, justo lo que teníamos que hacer a mano.

### El controlador de ejemplo

```php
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

    // store, update y destroy se completan en los apartados 3 y 4
}
```

### Route model binding

En `show(Bebida $bebida)` no hay `find()`. Como el parámetro de la ruta se llama `{bebida}` y el tipo es `Bebida`, Laravel busca el registro por su `id` y se lo pasa al método. Si no existe, responde con un **404** automático, igual que `findOrFail()`.

### Diferencia con lo que ya sabíamos

| Antes (ejercicios) | Ahora |
| --- | --- |
| `GET /nivel3/bebidas/insertar` insertaba | `POST /bebidas` inserta |
| `GET /nivel3/bebidas/eliminar/3` borraba | `DELETE /bebidas/3` borra |
| Cada ruta con su función anónima | Un controlador con un método por acción |

Modificar datos con `GET` era un atajo para practicar: un enlace o un buscador podría ejecutarlo sin querer. Insertar, modificar y borrar se hacen con `POST`, `PUT` y `DELETE`.

## 2. Vistas con Blade

**Blade** es el sistema de plantillas de Laravel: HTML con unas pocas directivas que empiezan por `@`. Los archivos van en `resources/views/` y terminan en `.blade.php`.

```text
resources/views/
├── layouts/
│   └── app.blade.php        ← estructura común de todas las páginas
└── bebidas/
    ├── index.blade.php
    ├── show.blade.php
    ├── create.blade.php
    ├── edit.blade.php
    └── _form.blade.php      ← formulario compartido por create y edit
```

`view('bebidas.index', ...)` en el controlador significa «la carpeta `bebidas`, el archivo `index.blade.php`».

### Layout común

`resources/views/layouts/app.blade.php`:

```blade
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>@yield('titulo', 'Cafetería')</title>
</head>
<body>
    <nav><a href="{{ route('bebidas.index') }}">Bebidas</a></nav>

    @if (session('mensaje'))
        <p><strong>{{ session('mensaje') }}</strong></p>
    @endif

    @yield('contenido')
</body>
</html>
```

- `@yield('contenido')` es el hueco que rellena cada página.
- `session('mensaje')` muestra el aviso que enviemos tras guardar o borrar.

### Listado

`resources/views/bebidas/index.blade.php`:

```blade
@extends('layouts.app')

@section('titulo', 'Bebidas')

@section('contenido')
    <h1>Bebidas</h1>
    <a href="{{ route('bebidas.create') }}">Nueva bebida</a>

    <table border="1" cellpadding="6">
        <tr>
            <th>Nombre</th><th>Categoría</th><th>Precio</th><th>Disponible</th><th></th>
        </tr>

        @forelse ($bebidas as $bebida)
            <tr>
                <td>{{ $bebida->nombre }}</td>
                <td>{{ $bebida->categoria }}</td>
                <td>{{ number_format($bebida->precio, 2, ',', '.') }} €</td>
                <td>{{ $bebida->disponible ? 'Sí' : 'No' }}</td>
                <td>
                    <a href="{{ route('bebidas.show', $bebida) }}">Ver</a>
                    <a href="{{ route('bebidas.edit', $bebida) }}">Editar</a>
                    <form action="{{ route('bebidas.destroy', $bebida) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Borrar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">No hay bebidas.</td></tr>
        @endforelse
    </table>
@endsection
```

### Detalle

`resources/views/bebidas/show.blade.php`:

```blade
@extends('layouts.app')

@section('titulo', $bebida->nombre)

@section('contenido')
    <h1>{{ $bebida->nombre }}</h1>
    <p>Categoría: {{ $bebida->categoria }}</p>
    <p>Precio: {{ number_format($bebida->precio, 2, ',', '.') }} €</p>
    <p>Tamaño: {{ $bebida->tamano_ml }} ml</p>
    <p>Disponible: {{ $bebida->disponible ? 'Sí' : 'No' }}</p>
    <a href="{{ route('bebidas.index') }}">Volver</a>
@endsection
```

### Directivas que usaremos

| Directiva | Para qué sirve |
| --- | --- |
| `{{ $x }}` | Imprime un valor **escapado** (protege contra XSS) |
| `{!! $x !!}` | Imprime sin escapar: evitarlo con datos de usuarios |
| `@extends`, `@section`, `@yield` | Herencia de plantillas |
| `@foreach`, `@forelse`, `@if` | Bucles y condiciones |
| `route('bebidas.show', $bebida)` | Genera la URL a partir del nombre de la ruta |

Prueba `http://cafeteria.test/bebidas` (o `php artisan serve` y `http://127.0.0.1:8000/bebidas`). El listado ya se ve; los botones de borrar aún no funcionan porque falta `destroy()`.

## 3. Formularios: crear, editar y borrar

Un formulario HTML solo sabe enviar `GET` y `POST`. Para `PUT` y `DELETE`, Blade añade un campo oculto con `@method`. Y todo formulario que modifique datos necesita `@csrf`.

| Directiva | Qué hace |
| --- | --- |
| `@csrf` | Añade un token oculto que demuestra que el formulario sale de tu propia página. **Sin él, Laravel responde 419 Page Expired** |
| `@method('PUT')` | Indica que la petición es `PUT` aunque el navegador envíe `POST` |
| `@method('DELETE')` | Ídem para borrar |

### Formulario compartido

Alta y edición usan los mismos campos, así que van en un fragmento: `resources/views/bebidas/_form.blade.php`.

```blade
@if ($errors->any())
    <ul style="color:red">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<p>
    <label>Nombre<br>
        <input type="text" name="nombre" value="{{ old('nombre', $bebida->nombre ?? '') }}">
    </label>
</p>
<p>
    <label>Categoría<br>
        <input type="text" name="categoria" value="{{ old('categoria', $bebida->categoria ?? '') }}">
    </label>
</p>
<p>
    <label>Precio (€)<br>
        <input type="number" step="0.01" name="precio" value="{{ old('precio', $bebida->precio ?? '') }}">
    </label>
</p>
<p>
    <label>Tamaño (ml)<br>
        <input type="number" name="tamano_ml" value="{{ old('tamano_ml', $bebida->tamano_ml ?? '') }}">
    </label>
</p>
<p>
    <label>
        <input type="checkbox" name="disponible" value="1" @checked(old('disponible', $bebida->disponible ?? true))>
        Disponible
    </label>
</p>
```

`old('campo', valor)` devuelve lo que el usuario escribió si el formulario falló, y si no, el valor de la base de datos. Gracias a esto no pierde lo que ya había escrito.

### Alta

`resources/views/bebidas/create.blade.php`:

```blade
@extends('layouts.app')

@section('titulo', 'Nueva bebida')

@section('contenido')
    <h1>Nueva bebida</h1>
    <form action="{{ route('bebidas.store') }}" method="POST">
        @csrf
        @include('bebidas._form')
        <button type="submit">Guardar</button>
    </form>
@endsection
```

### Edición

`resources/views/bebidas/edit.blade.php`:

```blade
@extends('layouts.app')

@section('titulo', 'Editar bebida')

@section('contenido')
    <h1>Editar {{ $bebida->nombre }}</h1>
    <form action="{{ route('bebidas.update', $bebida) }}" method="POST">
        @csrf
        @method('PUT')
        @include('bebidas._form')
        <button type="submit">Actualizar</button>
    </form>
@endsection
```

### Los tres métodos que faltan en el controlador

```php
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
```

- `$request->boolean('disponible')` devuelve `true` si la casilla está marcada y `false` si no. Un checkbox desmarcado **no envía nada**, por eso no basta con leer el campo.
- `redirect()->...->with('mensaje', ...)` redirige y deja un aviso para la página siguiente. Se redirige tras guardar para que recargar la página no repita el envío.
- `Bebida::create($datos)` funciona porque los campos están en `$fillable`. Como `$datos` solo contiene lo validado, el usuario no puede colar otros campos.

## 4. Validación

Nunca te fíes de lo que llega de un formulario: puede venir vacío, con texto donde va un número o manipulado. `$request->validate([...])` comprueba las reglas **antes** de guardar nada.

**Qué pasa cuando falla**

1. Laravel no ejecuta el resto del método.
2. Redirige al formulario anterior.
3. Guarda los errores (`$errors`) y lo que el usuario escribió (`old()`), que el formulario ya sabe mostrar.

No hace falta escribir ningún `if` para esto.

### Reglas más usadas

| Regla | Significado |
| --- | --- |
| `required` | No puede estar vacío |
| `string`, `integer`, `numeric`, `boolean` | Tipo del valor |
| `max:255` | Longitud máxima de un texto (o valor máximo de un número) |
| `min:0` | Valor mínimo de un número |
| `email` | Formato de correo |
| `nullable` | Puede venir vacío (opcional) |
| `in:activo,agotado` | Solo uno de esos valores |
| `unique:bebidas,nombre` | No puede repetirse en la tabla `bebidas`, columna `nombre` |
| `exists:categorias,id` | Debe existir en esa tabla (para claves foráneas) |

### Mensajes en español

Por defecto los mensajes salen en inglés. Puedes darle los tuyos como segundo parámetro:

```php
$request->validate($this->reglas(), [
    'nombre.required'    => 'El nombre es obligatorio.',
    'precio.required'    => 'El precio es obligatorio.',
    'precio.numeric'     => 'El precio debe ser un número.',
    'precio.min'         => 'El precio no puede ser negativo.',
    'tamano_ml.integer'  => 'El tamaño debe ser un número entero.',
]);
```

### Valores únicos al editar

Si `nombre` debe ser único, al editar una bebida hay que **ignorar su propio registro**, o Laravel dirá que el nombre ya existe (es el suyo):

```php
use Illuminate\Validation\Rule;

'nombre' => ['required', 'string', 'max:255', Rule::unique('bebidas', 'nombre')->ignore($bebida)],
```

### Validación y base de datos: las dos

La validación del controlador da un mensaje claro al usuario. Las restricciones de la migración (`unique()`, `nullable()`, claves foráneas) son la **última barrera** si algo se salta el formulario. Un buen proyecto tiene las dos.

| Capa | Dónde | Qué aporta |
| --- | --- | --- |
| Validación | Controlador (`validate`) | Mensajes de error al usuario |
| Integridad | Migración (`unique`, claves foráneas) | Datos coherentes aunque alguien se salte el formulario |
| Asignación masiva | Modelo (`$fillable`) | Solo se escriben los campos permitidos |

### Pruébalo

1. Entra en `/bebidas/create` y envía el formulario vacío: deben salir los errores y no crearse nada.
2. Escribe un precio negativo: debe fallar con tu mensaje.
3. Crea una bebida válida: vuelve al listado con el aviso.
4. Edita esa bebida y cámbiale el precio.
5. Bórrala desde el listado.

## Resumen&#32;

| Pieza | Qué hace | Comando o ejemplo |
| --- | --- | --- |
| Controlador | Agrupa la lógica de una entidad | `php artisan make:controller BebidaController --resource --model=Bebida` |
| `Route::resource` | Declara las siete rutas del CRUD en el orden correcto | `Route::resource('bebidas', BebidaController::class);` |
| Route model binding | Busca el registro por el `id` de la URL | `show(Bebida $bebida)` |
| Blade | Plantillas HTML con `@extends`, `@foreach`, `{{ }}` | `resources/views/bebidas/index.blade.php` |
| `@csrf` y `@method` | Token de seguridad y verbo `PUT` o `DELETE` | Dentro de cada `<form>` |
| `validate()` | Comprueba el formulario antes de guardar | `$request->validate([...])` |
| `redirect()->with()` | Redirige con un aviso tras guardar | `->with('mensaje', 'Bebida creada')` |

### 
