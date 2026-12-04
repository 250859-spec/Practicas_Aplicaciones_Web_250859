
<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}

require_once("conexion.php");

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

$mensaje = "";
$exito = false;

if (!$id) {
    $mensaje = "El ID del usuario no es válido.";

} elseif ($id == $_SESSION["id"]) {
    $mensaje = "No puedes eliminar tu propia cuenta.";

} else {

    $sql = "SELECT id FROM usuarios WHERE id = ?";
    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($resultado) > 0) {

        $sql_delete = "DELETE FROM usuarios WHERE id = ?";
        $stmt_delete = mysqli_prepare($conexion, $sql_delete);

        mysqli_stmt_bind_param($stmt_delete, "i", $id);

        if (mysqli_stmt_execute($stmt_delete)) {
            $mensaje = "El usuario ha sido eliminado correctamente.";
            $exito = true;
        } else {
            $mensaje = "Ocurrió un error al eliminar el usuario.";
        }

        mysqli_stmt_close($stmt_delete);

    } else {
        $mensaje = "El usuario que intentas eliminar no existe.";
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conexion);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MecaGest | Eliminar usuario</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #32104f, #634186, #a83255);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .contenedor {
            width: 100%;
            max-width: 450px;
            background: white;
            padding: 45px 35px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 15px 45px #0004;
        }

        .icono {
            width: 75px;
            height: 75px;
            margin: 0 auto 22px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 38px;
            font-weight: bold;
            background: <?php echo $exito ? '#eee7f5' : '#f8e9ef'; ?>;
            color: <?php echo $exito ? '#634186' : '#a83255'; ?>;
        }

        h1 {
            color: #634186;
            font-size: 26px;
            margin-bottom: 15px;
        }

        p {
            color: #777;
            line-height: 1.6;
            margin-bottom: 28px;
        }

        .boton {
            display: block;
            width: 100%;
            padding: 14px;
            border-radius: 9px;
            background: linear-gradient(135deg, #634186, #a83255);
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .marca {
            color: #a83255;
            font-weight: bold;
            margin-top: 25px;
        }
    </style>
</head>

<body>

    <div class="contenedor">

        <div class="icono">
            <?php echo $exito ? '✓' : '!'; ?>
        </div>

        <h1>
            <?php echo $exito ? '¡Usuario eliminado!' : 'Atención'; ?>
        </h1>

        <p><?php echo htmlspecialchars($mensaje); ?></p>

        <a href="usuarios.php" class="boton">Volver al listado</a>

        <div class="marca">MecaGest</div>

    </div>

</body>
</html>