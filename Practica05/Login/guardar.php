<?php
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"]);
    $email = trim($_POST["email"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nombre, email, password)
            VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param($stmt, "sss", $nombre, $email, $password);

    if (mysqli_stmt_execute($stmt)) {
        echo "<h2>¡Usuario registrado correctamente!</h2>";
        echo "<a href='registro.php'>Registrar otro usuario</a>";
    } else {
        echo "Error al registrar: " . mysqli_error($conexion);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conexion);

} else {
    echo "Acceso no permitido.";
}
?>