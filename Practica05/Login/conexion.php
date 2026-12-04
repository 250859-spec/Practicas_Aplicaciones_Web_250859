<?php
$servidor = "localhost";
$usuario = "root";
$password = "130613";
$base_datos = "db_login";
$puerto = 3306;

$conexion = mysqli_connect(
    $servidor,
    $usuario,
    $password,
    $base_datos,
    $puerto
);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

mysqli_set_charset($conexion, "utf8mb4");
?>
