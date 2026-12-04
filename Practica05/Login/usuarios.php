<?php
session_start();
require_once "conexion.php";

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT id, nombre, email, status, created_at FROM usuarios";
$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de usuarios</title>
</head>
<body>

    <h1>Lista de usuarios</h1>

    <a href="dashboard.php">Volver al panel</a>

    <br><br>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Estado</th>
            <th>Fecha de registro</th>
            <th>Acciones</th>
        </tr>

        <?php while ($usuario = mysqli_fetch_assoc($resultado)) { ?>
            <tr>
                <td><?php echo $usuario["id"]; ?></td>
                <td><?php echo htmlspecialchars($usuario["nombre"]); ?></td>
                <td><?php echo htmlspecialchars($usuario["email"]); ?></td>
                <td><?php echo $usuario["status"] == 1 ? "Activo" : "Inactivo"; ?></td>
                <td><?php echo $usuario["created_at"]; ?></td>
                <td>
                   <a href="editar.php?id=<?php echo $usuario['id']; ?>">Editar</a>

                   <form action="eliminar.php" method="POST">
                   <input type="hidden" name="id"
                        value="<?php echo $usuario['id']; ?>">

                  <button type="submit">Eliminar</button>
                   </form>
                </td>
            </tr>
        <?php } ?>

    </table>

</body>
</html>