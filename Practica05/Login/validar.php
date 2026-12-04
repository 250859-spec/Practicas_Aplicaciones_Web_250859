<?php
session_start();
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $sql = "SELECT id, nombre, email, password
            FROM usuarios
            WHERE email = ? AND status = 1";

    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);

    if ($usuario = mysqli_fetch_assoc($resultado)) {

        if (password_verify($password, $usuario["password"])) {

            $_SESSION["id"] = $usuario["id"];
            $_SESSION["nombre"] = $usuario["nombre"];
            $_SESSION["email"] = $usuario["email"];

            header("Location: dashboard.php");
            exit();

        } else {
            echo "Contraseña incorrecta.";
        }

    } else {
        echo "El usuario no existe o está inactivo.";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conexion);

} else {
    echo "Acceso no permitido.";
}
?>