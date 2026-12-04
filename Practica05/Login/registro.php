
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MecaGest | Registro</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

    <div class="contenedor">

        <h1>MecaGest</h1>
        <p class="subtitulo">Crea tu cuenta</p>

        <form action="guardar.php" method="POST">

            <label>Nombre:</label>
            <input type="text" name="nombre" placeholder="Ingresa tu nombre" required>

            <label>Correo electrónico:</label>
            <input type="email" name="email" placeholder="Ingresa tu correo" required>

            <label>Contraseña:</label>
            <input type="password" name="password" placeholder="Crea una contraseña" required>

            <label>Confirmar contraseña:</label>
            <input type="password" name="confirm_password" placeholder="Repite tu contraseña" required>

            <button type="submit">Registrarse</button>

        </form>

        <p class="registro">
            ¿Ya tienes cuenta?
            <a href="login.php">Inicia sesión</a>
        </p>

    </div>

</body>
</html>
