<?php
session_start();
require_once "conexion.php";

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = (int) $_POST["id"];
    $nombre = trim($_POST["nombre"]);
    $email = trim($_POST["email"]);

    $sql = "UPDATE usuarios SET nombre = ?, email = ? WHERE id = ?";

    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "ssi", $nombre, $email, $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: usuarios.php");
        exit();
    } else {
        echo "Error al actualizar: " . mysqli_error($conexion);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conexion);

} else {
    echo "Acceso no permitido.";
}
?>