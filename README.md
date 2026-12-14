# Laravel DB — Resumen: cómo ejecutar el proyecto y particularidades

Plantilla corta para el `README.md` de tu proyecto. Los ejemplos usan una tabla `bebidas`; cámbiala por la de tu tema.

---

## Cómo ejecutar el proyecto

**Requisitos:** Laragon (Apache y MySQL en marcha), PHP 8.x, Composer y Git.

```powershell
# 1. Clonar (solo la primera vez en cada ordenador)
cd C:\laragon\www
git clone https://github.com/TU-USUARIO/TU-PROYECTO.git
cd TU-PROYECTO

# 2. Dependencias y configuración
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Edita el `.env` con tu base de datos:

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nombre_de_tu_bd
DB_USERNAME=root
DB_PASSWORD=
```

```powershell
# 3. Crear tablas y datos
php artisan migrate

# 4. Abrir el proyecto
#    Con Laragon:  http://TU-PROYECTO.test
#    O sin Laragon:
php artisan serve        # http://127.0.0.1:8000
```

| Quiero... | Comando |
|-----------|---------|
| Ver las rutas | `php artisan route:list` |
| Ver qué migraciones hay | `php artisan migrate:status` |
| Deshacer la última migración | `php artisan migrate:rollback --step=1` |
| Borrar todo y rehacer la BD | `php artisan migrate:fresh` |
| Probar código a mano | `php artisan tinker` |

`vendor/` y `.env` no se suben a GitHub: hay que recrearlos en cada ordenador (pasos 2 y siguientes).

---

## Particularidades, con ejemplos

### 1. El orden de las rutas importa

Laravel usa la **primera** ruta que encaja. Las fijas van **antes**, y la de `{id}` **al final**.

```php
Route::get('/nivel1/bebidas/stats', ...);                    // fija
Route::get('/nivel1/bebidas/baratos/{precio}', ...);         // con parámetro
Route::get('/nivel1/bebidas/{id}', ...)->whereNumber('id');  // la última
```

Si `{id}` va primero, `/stats` se interpreta como `id = "stats"` y las rutas fijas nunca se ejecutan.

### 2. Una URL mal escrita puede dar una lista vacía

`/nivel1/bebidas/baratos/stats` (mal) → Laravel entiende `precio = "stats"` → `[]`.
`/nivel1/bebidas/stats` (bien) → estadísticas.

### 3. SQL directo y Query Builder no rellenan las fechas

```php
DB::update('UPDATE bebidas SET precio = ?, updated_at = NOW() WHERE id = ?', [$precio, $id]);
DB::table('bebidas')->insert([..., 'created_at' => now(), 'updated_at' => now()]);
```

Eloquent sí las rellena solo.

### 4. Siempre parámetros `?`, nunca valores dentro del SQL

```php
DB::select('SELECT * FROM bebidas WHERE categoria = ?', [$categoria]);   // bien
DB::select("SELECT * FROM bebidas WHERE categoria = '$categoria'");      // mal: inyección SQL
```

### 5. Qué devuelve cada nivel

| Nivel | Un registro | Si no existe |
|-------|-------------|--------------|
| SQL directo | `DB::select(...)[0]` (array de objetos) | `$res[0] ?? 404` |
| Query Builder | `->first()` | `null` |
| Eloquent | `Bebida::find($id)` | `null` |
| Eloquent | `Bebida::findOrFail($id)` | error 404 |

### 6. Eloquent: `$fillable` escribe, `$hidden` y `select()` limitan la salida

```php
protected $fillable = ['nombre', 'categoria', 'precio'];       // qué se puede escribir
protected $hidden   = ['created_at', 'updated_at'];            // qué no sale en el JSON
Bebida::select('id', 'nombre')->get();                         // solo estas columnas
```

### 7. Eloquent: cuándo se guarda

```php
Bebida::create([...]);        // se guarda al momento
$b->update([...]);            // al momento
$b->delete();                 // al momento

$b->precio = 3;               // solo en memoria
$b->save();                   // ahora sí se escribe
```

No existe un `SaveChanges()` global.

### 8. Migraciones: escribe siempre `down()`

```php
public function down(): void
{
    Schema::dropIfExists('bebidas');
}
```

Sin `down()`, `migrate:rollback` no puede deshacer la tabla. Al deshacer o rehacer, se pierden los datos de esa tabla.

---

## Git: lo mínimo

```powershell
git pull                        # al empezar
git add .
git commit -m "mensaje"
git push                        # al terminar
```

| Mensaje | Qué hacer |
|---------|-----------|
| `Repository not found` | Crea el repositorio en GitHub o corrige la URL (`git remote -v`) |
| `rejected ... (fetch first)` | `git pull` y luego `git push` |
| `ahead of 'origin/main' by N commits` | `git push` |
| `Untracked files` | `git add archivo` y commit, si no, no se sube |
| `refusing to merge unrelated histories` | No crees el proyecto otra vez en casa: **clónalo** |

**No uses** `git push --force` ni `git reset --hard` si no sabes qué vas a perder.

---

## Antes de entregar

- [ ] Mi tema, mi tabla y mis 6 registros inventados
- [ ] Migración con `down()`
- [ ] Rutas de los 3 niveles; las fijas antes que `{id}`
- [ ] `.env` **no** está en el repositorio
- [ ] Varios commits en `git log --oneline` y todo subido con `git push`