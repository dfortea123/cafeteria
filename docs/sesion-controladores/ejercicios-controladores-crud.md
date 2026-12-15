# Ejercicios: controladores, vistas y CRUD en Laravel

## Enunciado

> **Trabajo individual.** Usas **tu mismo tema, proyecto y tabla** de los ejercicios anteriores. El código y los datos son tuyos; no se puede copiar.

En estos ejercicios conviertes tu proyecto en una aplicación web: un controlador, páginas HTML con Blade y formularios para crear, editar y borrar registros, con validación. Sigue el [tutorial de la sesión](tutorial-controladores-crud.md), que usa una tabla `bebidas` como ejemplo.

**Punto de partida**

- Tienes los ejercicios de los tres niveles funcionando y subidos a GitHub.
- `APP_TIMEZONE=Europe/Madrid` está en tu `.env`.
- Trabaja en una rama nueva y no toques la entrega anterior:

```
git switch -c sesion-vistas
```

**Convención de nombres**

Sustituye `bebidas` / `Bebida` por los de tu tema. Por ejemplo, con la tabla `libros` y el modelo `Libro`:

| En el ejemplo | En tu proyecto (ejemplo con libros) |
| --- | --- |
| `BebidaController` | `LibroController` |
| `Route::resource('bebidas', ...)` | `Route::resource('libros', ...)` |
| `resources/views/bebidas/` | `resources/views/libros/` |
| `route('bebidas.index')` | `route('libros.index')` |

**Normas de trabajo**

- Haz un commit al terminar cada ejercicio, con un mensaje que diga lo que has hecho.
- Haz `git push` al terminar cada parte.
- No subas `.env`.
- Las rutas de los niveles 1, 2 y 3 siguen en `routes/web.php`; no las borres.

## Parte 1 — Controlador y vistas de lectura

### Ejercicio 11 — Controlador y rutas

Crea el controlador de tu tema con su modelo asociado y registra todas sus rutas con **una sola línea** en `routes/web.php`. Comprueba con `php artisan route:list` que aparecen siete rutas.

Responde en tu README: ¿en qué orden aparecen `create` y `{id}`? ¿Por qué importa?

### Ejercicio 12 — Layout y listado

Crea un layout común con menú y zona de avisos, y úsalo en un listado de tu tabla. El listado muestra **al menos cuatro campos**, ordenados por tu campo principal, y un mensaje cuando no hay registros.

> **Pista:** los campos `boolean` se leen mejor como «Sí / No», y los precios con formato.

### Ejercicio 13 — Página de detalle

Crea la página de detalle de un registro, con **todos** sus campos y un enlace para volver al listado. Enlázala desde cada fila del listado.

Abre un `id` que no existe. ¿Qué error devuelve Laravel?

## Parte 2 — Alta, edición, borrado y validación

### Ejercicio 14 — Alta con validación

Crea el formulario de alta de tu tabla. Al guardar, vuelve al listado con un aviso de confirmación.

- Los campos del formulario se comparten con la edición y conservan lo escrito cuando hay errores.
- Cada campo tiene reglas de validación razonables: tipo, obligatorio, longitudes.
- Al menos **tres mensajes de error propios en español**.

### Ejercicio 15 — Edición

Añade la edición de registros desde el listado. Reutiliza el formulario y las reglas de validación del alta, sin repetirlas. Si algún campo debe ser único, un registro no puede chocar consigo mismo al editarlo.

### Ejercicio 16 — Borrado

Añade el borrado desde el listado, con un aviso al volver. Pide confirmación antes de borrar.

### Ejercicio 17 — Poner el CRUD a prueba

Rellena esta tabla con lo que veas al probar tu aplicación:

| Prueba | Resultado esperado | Resultado obtenido |
| --- | --- | --- |
| Enviar el alta vacío | Errores de validación, nada se guarda |  |
| Alta con un número negativo en un campo que no lo admite | Error con tu mensaje |  |
| Alta válida | Aparece en el listado con aviso |  |
| Editar y cambiar un valor | El listado muestra el valor nuevo |  |
| Borrar un registro | Desaparece del listado con aviso |  |
| Abrir un `id` que no existe | Error 404 |  |
| Quitar `@csrf` de un formulario | Error 419 (vuelve a ponerlo) |  |

## Parte 3 — README y entrega

### Ejercicio 18 — Amplía el README

Amplía el `README.md` que ya tienes: añade al final una sección nueva, «Sesión: controladores, vistas y CRUD», y no borres lo anterior. Debe permitir que un compañero ponga en marcha la aplicación web desde cero, sin preguntarte nada. Si algo ya está explicado más arriba, no lo repitas.

**Contenido mínimo**

1. **Título y tema** del proyecto, y qué tabla y campos tiene.
2. **Cómo ejecutarlo**, con los comandos en orden: `git clone`, `composer install`, copiar `.env.example` a `.env`, `php artisan key:generate`, configurar la base de datos, `php artisan migrate` y cómo abrir la web.
3. **Rutas disponibles**: una tabla con las rutas de los niveles 1, 2 y 3 y las del CRUD (verbo, URL, qué hace). Puedes sacarla de `php artisan route:list`.
4. **Particularidades que has encontrado**, con ejemplo: al menos **tres**, como el orden de las rutas, los timestamps o `$fillable`.
5. **Pruebas realizadas**: la tabla del ejercicio 17 rellenada.
6. **Respuesta a la pregunta del ejercicio 11d** (orden de `create` y `{id}`).

> **Pista:** tienes un modelo de README corto en el material de clase. Adáptalo a tu proyecto, no lo copies tal cual.

```powershell
git add README.md
git commit -m "README: sección de la sesión de controladores"
git push
```

### Qué entregar

- El enlace a tu repositorio de GitHub, con la rama `sesion-controladores` subida.
- Un historial de commits que muestre el trabajo en varios días o sesiones, con un commit por cada reto de la Parte 4 que hagas.

### Qué se comprobará

| Criterio | Qué se mira |
| --- | --- |
| Controlador | Existe, usa `Route::resource` y no quedan rutas del CRUD escritas a mano |
| Listado y detalle | Se ven en el navegador con Blade y el layout común |
| Formularios | Alta y edición con `@csrf`, `@method` y el fragmento compartido |
| Validación | Reglas adecuadas a cada campo, mensajes propios y `old()` en los campos |
| Borrado | Con `DELETE`, formulario y aviso |
| Datos y modelo | `$fillable` correcto, sin campos de más |
| README | Se puede poner en marcha siguiendo solo el README |
| Git | Varios commits progresivos, sin `.env` en el repositorio |
| Trabajo propio | El tema, los nombres y los datos son los tuyos |

### Errores frecuentes

Si algo no funciona, mira primero la tabla de errores del final del tutorial de la sesión. Los más habituales son:

- `419 Page Expired`: falta `@csrf`.
- `405 Method Not Allowed`: falta `@method('PUT')` o `@method('DELETE')`.
- `Add [campo] to fillable property`: falta el campo en `$fillable`.
- Los errores no se ven: falta el bloque `$errors` en el formulario.

## Parte 4 — Retos de investigación

Estos retos **no están en el tutorial**: tendrás que buscar cómo se hacen en la [documentación oficial de Laravel](https://laravel.com/docs/12.x) y probar. Hay que hacer **los retos 19, 20 y 21**, cada uno en tu proyecto y con tu tema. El Reto 22 es opcional: si lo haces bien, sube nota.

**Reglas**

- No hay solución en el material. Se espera que leas, pruebes y falles antes de acertar.
- Si usas ayuda (documentación, compañeros, una IA), indícalo en el README. Lo que no puedes hacer es entregar código que no sepas explicar.
- Un commit por reto, con un mensaje claro: `Reto 19: buscador por nombre`.

### Reto 19 — Buscador y filtro

Añade al listado un campo de búsqueda por nombre y un desplegable para filtrar por categoría. Los dos deben poder combinarse, y si están vacíos se muestra todo.

**Tendrás que averiguar**

- Cómo lee el controlador los parámetros que vienen en la URL.
- Cómo se hace una búsqueda parcial (`LIKE`) con Eloquent.
- Qué hace `when()` en una consulta y por qué evita varios `if`.
- Por qué este formulario usa `GET` y no `POST`.
- Cómo construir el desplegable con las categorías que hay de verdad en la tabla, sin escribirlas a mano.

**Cómo sé que funciona:** `/bebidas?q=cafe` y `/bebidas?categoria=frio&q=cafe` devuelven lo esperado, y copiar esa URL en otra pestaña da el mismo resultado.

**Para buscar:** `Laravel conditional clauses`, `Laravel request query`.

### Reto 20 — Paginación

Muestra los registros de 5 en 5, con enlaces para cambiar de página. Los enlaces deben conservar la búsqueda y el filtro.

**Tendrás que averiguar**

- La diferencia entre `get()` y `paginate()`.
- Cómo se pintan los enlaces en la vista.
- Por qué los enlaces pueden salir enormes o descolocados con tus estilos, y cómo cambiar el estilo de la paginación.
- Cómo evitar que al pasar de página se pierda el filtro.

**Cómo sé que funciona:** con 12 registros hay 3 páginas, y la página 2 con un filtro activo sigue filtrada.

**Para buscar:** `Laravel pagination`, `paginator bootstrap`, `withQueryString`.

### Reto 21 — Form Request

Saca la validación del controlador a una clase propia. Los métodos `store` y `update` ya no deben llevar `validate()`.

**Tendrás que averiguar**

- Qué comando de artisan crea una Form Request y dónde deja el archivo.
- Para qué sirven `authorize()` y `rules()`, y dónde van los mensajes en español.
- Cómo reutilizar la misma clase para alta y edición, teniendo en cuenta que `unique` debe ignorar el propio registro al editar.
- Qué recibe ahora el método del controlador y qué ocurre cuando la validación falla.

**Cómo sé que funciona:** las pruebas de la tabla del ejercicio 17 dan exactamente el mismo resultado que antes.

**Para buscar:** `Laravel form request validation`, `make:request`.

### Reto 22 (opcional, sube nota) — Subir una imagen

Permite subir una foto al crear y al editar. Se muestra en el detalle y como miniatura en el listado.

**Tendrás que averiguar**

- Qué necesita el `<form>` para poder enviar archivos.
- Dónde guarda Laravel los archivos subidos y qué hace `php artisan storage:link`.
- Cómo validar que el archivo es una imagen y limitar su tamaño.
- Qué columna nueva necesita la tabla, y por qué va en una **migración nueva** y no editando la anterior.
- Qué pasa con el archivo antiguo cuando se cambia la foto o se borra el registro.

**Cómo sé que funciona:** un PDF da error de validación, un JPG se ve en el listado y en el detalle, y borrar el registro no deja la foto huérfana.

**Para buscar:** `Laravel file storage`, `Laravel validation image`.

> **Importante:** las imágenes subidas no se suben a GitHub. Comprueba con `git status` que no aparecen.

### Qué entregar de los retos

Añade al README un apartado **Lo que he investigado**. Por cada reto, de tres a cinco líneas:

1. Qué buscaste y qué fuente te sirvió (con el enlace).
2. Qué te falló al principio y cómo lo resolviste.
3. La parte clave del código, explicada con tus palabras.

El profesor puede pedirte que expliques o cambies una línea de tu reto en directo.

| Criterio | Qué se valora |
| --- | --- |
| Funciona | Cumple lo que se pide y pasa la prueba indicada |
| Lo entiendes | Sabes explicar cada parte y modificarla |
| Fuentes | Has consultado la documentación y la citas |
| Proceso | Commits separados por reto, con mensajes claros |
| README | Apartado «Lo que he investigado» completo y con tus palabras |
