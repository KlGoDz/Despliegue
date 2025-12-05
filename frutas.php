<?php
include "conexion.php";

$mensaje = "";
$tipo_mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['nombre_eliminar'])) {
        $nombre = $conn->real_escape_string($_POST['nombre_eliminar']);
        $sql = "DELETE FROM frutas WHERE nombre = '$nombre'";
        if ($conn->query($sql)) {
            $mensaje = "Fruta '$nombre' eliminada correctamente.";
            $tipo_mensaje = "ok";
        } else {
            $mensaje = "Error al eliminar '$nombre': " . $conn->error;
            $tipo_mensaje = "error";
        }
    }

    if (isset($_POST['id_cantidad'], $_POST['cantidad'])) {
        $id = intval($_POST['id_cantidad']);
        $cantidad = intval($_POST['cantidad']);
        $sql = "UPDATE frutas SET cantidad = $cantidad WHERE id = $id";
        if ($conn->query($sql)) {
            $mensaje = "Cantidad actualizada correctamente.";
            $tipo_mensaje = "ok";
        } else {
            $mensaje = "Error al actualizar cantidad: " . $conn->error;
            $tipo_mensaje = "error";
        }
    }
}

$res = $conn->query("SELECT id, nombre, precio, cantidad, imagen FROM frutas");
$frutas = [];
if ($res) {
    while ($fila = $res->fetch_assoc()) {
        $frutas[] = $fila;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Catálogo de Frutas</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f2f7f5;
        margin: 0;
        padding: 30px;
        text-align: center;
    }

    h2 {
        color: #2a5d67;
        margin-bottom: 20px;
    }

    table {
        border-collapse: collapse;
        width: 80%;
        margin: auto;
        background: white;
        box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        border-radius: 8px;
        overflow: hidden;
    }

    th {
        background: #2a5d67;
        color: white;
        padding: 12px;
        font-size: 15px;
        letter-spacing: 0.5px;
    }

    td {
        padding: 10px;
        border-bottom: 1px solid #ddd;
        text-align: center;
    }

    tr:hover {
        background: #e6f4f1;
    }

    .btn {
        display: inline-block;
        padding: 8px 15px;
        background: #2a5d67;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        transition: 0.2s;
        cursor: pointer;
    }

    .btn:hover {
        background: #1d4047;
    }

    img {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 4px;
    }

    input[type="number"] {
        width: 60px;
        padding: 5px;
        border-radius: 4px;
        border: 1px solid #ccc;
        text-align: center;
    }

    .alert {
        width: 80%;
        margin: 15px auto;
        padding: 12px;
        border-radius: 6px;
        font-weight: bold;
        text-align: center;
    }

    .ok {
        background: #c8f7c5;
        color: #2d7a32;
    }

    .error {
        background: #f7c5c5;
        color: #7a2d2d;
    }

    .form-eliminar {
        margin-top: 20px;
    }

    .input-eliminar {
        padding: 8px;
        border-radius: 4px;
        border: 1px solid #ccc;
        width: 200px;
        margin-right: 10px;
    }
</style>
</head>
<body>

<h2>Catálogo de Frutas</h2>

<a class="btn" href="inventario.php">Añadir nueva fruta</a>

<?php if (!empty($frutas)): ?>
<table>
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Precio (€)</th>
    <th>Cantidad</th>
    <th>Imagen</th>
    <th>Acción</th>
</tr>

<?php foreach($frutas as $r): ?>
<tr>
    <td><?= $r['id'] ?></td>
    <td><?= htmlspecialchars($r['nombre']) ?></td>
    <td><?= number_format($r['precio'],2) ?></td>
    <td>
        <form method="POST" style="display:inline;">
            <input type="hidden" name="id_cantidad" value="<?= $r['id'] ?>">
            <input type="number" name="cantidad" value="<?= $r['cantidad'] ?>" min="0" required>
    </td>
    <td><img src="<?= htmlspecialchars($r['imagen']) ?>" alt="<?= htmlspecialchars($r['nombre']) ?>"></td>
    <td>
            <button type="submit" class="btn">Guardar</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</table>

<form method="POST" class="form-eliminar">
    <input type="text" name="nombre_eliminar" class="input-eliminar" placeholder="Nombre de la fruta" required>
    <button type="submit" class="btn">Eliminar</button>
</form>

<?php else: ?>
<p>No hay frutas registradas.</p>
<?php endif; ?>

<?php if (!empty($mensaje)): ?>
    <div class="alert <?= $tipo_mensaje ?>">
        <?= htmlspecialchars($mensaje) ?>
    </div>
<?php endif; ?>

</body>
</html>
<?php $conn->close(); ?>
