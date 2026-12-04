<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel principal</title>
</head>
<body>

    <h1>¡Bienvenido, <?php echo htmlspecialchars($_SESSION["nombre"]); ?>!</h1>

    <p>Has iniciado sesión correctamente.</p>

    <h2>Panel de usuario</h2>

    <p>Nombre: <?php echo htmlspecialchars($_SESSION["nombre"]); ?></p>
    <p>Correo: <?php echo htmlspecialchars($_SESSION["email"]); ?></p>

    <a href="logout.php">Cerrar sesión</a>

</body>
</html>