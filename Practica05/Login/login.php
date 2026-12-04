<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MecaGest | Iniciar sesión</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #32104f, #634186, #a83255);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .contenedor {
            width: 90%;
            max-width: 420px;
            background: white;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 15px 45px #0005;
        }

        h1 {
            color: #634186;
            margin-bottom: 10px;
        }

        .subtitulo {
            color: #777;
            margin-bottom: 30px;
        }

        label {
            display: block;
            text-align: left;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 9px;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 9px;
            background: linear-gradient(135deg, #634186, #a83255);
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .registro {
            margin-top: 25px;
            color: #777;
        }

        a {
            color: #8b367a;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="contenedor">
        <h1>MecaGest</h1>
        <p class="subtitulo">Inicia sesión en tu cuenta</p>

        <form action="validar.php" method="POST">
            <label>Correo electrónico:</label>
            <input type="email" name="email" placeholder="Ingresa tu correo" required>

            <label>Contraseña:</label>
            <input type="password" name="password" placeholder="Ingresa tu contraseña" required>

            <button type="submit">Iniciar sesión</button>
        </form>

        <p class="registro">
            ¿No tienes cuenta?
            <a href="registro.php">Regístrate aquí</a>
        </p>
    </div>
</body>
</html>