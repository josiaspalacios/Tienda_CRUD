
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda CRUD</title>
</head>
<body>

   <header>
        <h1>Tienda CRUD</h1>

        <nav>
            <a href="index.php">Inicio</a>
            <a href="vistas/crear.php">Registrar producto</a>
        </nav>
    </header>

    <hr>

    <main>
        <h2>Gestión de productos</h2>
        <p>Sistema de administración de productos</p>

<div id="mensaje-exito" role="status" hidden>
    <p>Operación realizada correctamente.</p>
</div>

<div id="mensaje-error" role="alert" hidden>
    <p>Ocurrió un error al realizar la operación.</p>
</div>


<h2>Listado de productos</h2>

<form action="index.php" method="GET">
    <label for="buscar">Buscar producto:</label>

    <input type="search" id="buscar" name="buscar"
           placeholder="Nombre del producto">

    <button type="submit">Buscar</button>
    <a href="index.php">Limpiar</a>
</form>

<br>


<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Cantidad</th>
            <th>Categoría</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        <tr>
            <td>1</td>
            <td>Teclado Mecánico RGB</td>
            <td>Teclado con switches azules</td>
            <td>150000</td>
            <td>15</td>
            <td>Periféricos</td>
            <td>
<td>
    <a href="vistas/editar.php?id=1">Editar</a>

    <form action="productos/eliminar.php" method="POST">
        <input type="hidden" name="id" value="1">
        <button type="submit" disabled>Eliminar</button>
    </form>
</td>
</td>
        </tr>
    </tbody>
</table>

    </main>

</body>
</html>

