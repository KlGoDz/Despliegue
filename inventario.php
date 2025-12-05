<?php
include "conexion.php";

$mensaje = "";
$tipo_mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $precio = floatval($_POST['precio']);
    $cantidad = intval($_POST['cantidad']);

    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $ruta_carpeta = "imagenes/";
        if (!is_dir($ruta_carpeta)) {
            mkdir($ruta_carpeta, 0755, true);
        }

        $nombre_archivo = basename($_FILES['imagen']['name']);
        $ruta_destino = $ruta_carpeta . $nombre_archivo;

        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_destino)) {
            $imagen_db = $ruta_destino;
        } else {
            $mensaje = "Error al subir la imagen.";
            $tipo_mensaje = "error";
        }
    } else {
        $mensaje = "Debes seleccionar una imagen.";
        $tipo_mensaje = "error";
    }

    if (!$mensaje) {
        $sql = "INSERT INTO frutas (nombre, precio, cantidad, imagen)
                VALUES ('$nombre', $precio, $cantidad, '$imagen_db')";
        if ($conn->query($sql)) {
            $mensaje = "Fruta añadida correctamente!";
            $tipo_mensaje = "ok";
        } else {
            $mensaje = "Error al añadir la fruta: " . $conn->error;
            $tipo_mensaje = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Añadir Nueva Fruta</title>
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
        margin-bottom: 30px;
    }

    form {
        display: inline-block;
        background: white;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        text-align: left;
        min-width: 300px;
    }

    label {
        display: block;
        margin-top: 15px;
        font-weight: bold;
    }

    input[type="text"],
    input[type="number"],
    input[type="file"] {
        width: 100%;
        padding: 8px;
        margin-top: 5px;
        border-radius: 4px;
        border: 1px solid #ccc;
        box-sizing: border-box;
    }

    .btn {
        display: block;
        width: 100%;
        padding: 12px;
        background: #2a5d67;
        color: white;
        border: none;
        border-radius: 6px;
        margin-top: 20px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn:hover {
        background: #1d4047;
    }

    .alert {
        width: 350px;
        margin: 20px auto;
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

    .volver {
        display: inline-block;
        margin-top: 20px;
        color: #2a5d67;
        text-decoration: none;
    }
</style>
</head>
<body>

<h2>Añadir Nueva Fruta</h2>

<?php if ($mensaje): ?>
    <div class="alert <?= $tipo_mensaje ?>">
        <?= htmlspecialchars($mensaje) ?>
    </div>
<?php endif; ?>

<form method="POST" action="" enctype="multipart/form-data">
    <label for="nombre">Nombre:</label>
    <input type="text" id="nombre" name="nombre" required>

    <label for="precio">Precio (€):</label>
    <input type="number" step="0.01" id="precio" name="precio" required>

    <label for="cantidad">Cantidad:</label>
    <input type="number" id="cantidad" name="cantidad" required>

    <label for="imagen">Imagen:</label>
    <input type="file" id="imagen" name="imagen" accept="image/*" required>

    <button type="submit" class="btn">Guardar Fruta</button>
</form>

<a class="volver" href="frutas.php">Volver al Catálogo</a>

</body>
</html>
<?php $conn->close(); ?>