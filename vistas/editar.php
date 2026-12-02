
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar producto</title>
</head>
<body>

    <header>
        <h1>Tienda CRUD</h1>

        <nav>
            <a href="../index.php">Inicio</a>
        </nav>
    </header>

    <hr>

    <main>
        <h2>Editar producto</h2>
        <p>Modifique los datos del producto.</p>

<form action="../productos/editar.php" method="POST">

    <input type="hidden" id="id" name="id">

    <label for="nombre">Nombre:</label>
    <input type="text" id="nombre" name="nombre">
    <br><br>

    <label for="descripcion">Descripción:</label>
    <textarea id="descripcion" name="descripcion"></textarea>
    <br><br>

    <label for="precio">Precio:</label>
    <input type="number" id="precio" name="precio" step="0.01">
    <br><br>

    <label for="cantidad">Cantidad:</label>
    <input type="number" id="cantidad" name="cantidad">
    <br><br>

    <label for="categoria">Categoría:</label>
    <input type="text" id="categoria" name="categoria">
    <br><br>

    <button type="submit">Actualizar</button>

    <a href="../index.php">Cancelar</a>

</form>

    </main>

</body>
</html>
