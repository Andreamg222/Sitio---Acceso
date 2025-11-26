<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width">
    <title>Registro - Sistema de Usuarios</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <?php require "navegacion.php"; ?>

    <main>
        <h1>Registro de Usuario</h1>

        <form action="registro-procesa.php" method="post">
            <p>
                <label>
                    Nombre *
                    <input type="text" name="nombre" required>
                </label>
            </p>
            <p>
                <label>
                    usuario *
                    <input type="usuario" name="usuario" required>
                </label>
            </p>
            <p>
                <label>
                    codigo *
                    <input type="codigo" name="codigo" required>
                </label>
            </p>
            <p>
                <label>
                    Repetir codigo *
                    <input type="codigo" name="codigo2" required>
                </label>
            </p>
            <p>* Campos obligatorios</p>
            <p>
                <button type="submit">Registrarse</button>
            </p>
        </form>

        <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
    </main>

    <?php require "footer.php"; ?>
</body>
</html>