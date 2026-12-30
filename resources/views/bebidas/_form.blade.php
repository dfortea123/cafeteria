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