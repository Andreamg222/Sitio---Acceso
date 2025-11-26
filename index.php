<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width">
    <title>Inicio - Sistema de Usuarios</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <?php require "navegacion.php"; ?>

    <main>
        <h1>Sistema de Usuarios</h1>

        <?php if (isset($_SESSION['usuario_id'])): ?>
            <p>Bienvenido, <strong><?= htmlspecialchars($_SESSION['usuario_nombre']) ?></strong></p>
            <p>usuario: <?= htmlspecialchars($_SESSION['usuario_usuario']) ?></p>
            <p><a href="cerrar-sesion.php">Cerrar Sesión</a></p>
        <?php else: ?>
            <p>Por favor <a href="login.php">inicia sesión</a> o <a href="registro.php">regístrate</a>.</p>
        <?php endif; ?>
    </main>

    <?php require "footer.php"; ?>
</body>
</html>