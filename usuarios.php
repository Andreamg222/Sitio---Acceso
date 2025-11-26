<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width">
    <title>Gestión de Usuarios - Sistema de Usuarios</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <?php require "navegacion.php"; ?>

    <main>
        <h1>Gestión de Usuarios</h1>

        <?php if (isset($_SESSION['mensaje'])): ?>
            <p class="mensaje"><?= htmlspecialchars($_SESSION['mensaje']) ?></p>
            <?php unset($_SESSION['mensaje']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <p class="error"><?= htmlspecialchars($_SESSION['error']) ?></p>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['usuario_id'])): ?>
            <div style="margin-bottom: 20px;">
                <a href="usuario-nuevo.php" style="background: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 3px;">Nuevo Usuario</a>
            </div>

            <?php
            require_once "Bd.php";
            $pdo = Bd::pdo();
            $stmt = $pdo->query("SELECT USU_ID, USU_usuario, USU_NOMBRE, USU_FECHA_REGISTRO FROM USUARIO ORDER BY USU_FECHA_REGISTRO DESC");
            $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>

            <?php if (count($usuarios) > 0): ?>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #333; color: white;">
                            <th style="padding: 10px; text-align: left;">ID</th>
                            <th style="padding: 10px; text-align: left;">Nombre</th>
                            <th style="padding: 10px; text-align: left;">usuario</th>
                            <th style="padding: 10px; text-align: left;">Fecha Registro</th>
                            <th style="padding: 10px; text-align: left;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $usuario): ?>
                            <tr style="border-bottom: 1px solid #ddd;">
                                <td style="padding: 10px;"><?= htmlspecialchars($usuario['USU_ID']) ?></td>
                                <td style="padding: 10px;"><?= htmlspecialchars($usuario['USU_NOMBRE']) ?></td>
                                <td style="padding: 10px;"><?= htmlspecialchars($usuario['USU_usuario']) ?></td>
                                <td style="padding: 10px;"><?= htmlspecialchars($usuario['USU_FECHA_REGISTRO']) ?></td>
                                <td style="padding: 10px;">
                                    <a href="usuario-editar.php?id=<?= $usuario['USU_ID'] ?>" style="color: #007bff; text-decoration: none; margin-right: 10px;">Editar</a>
                                    <a href="usuario-eliminar.php?id=<?= $usuario['USU_ID'] ?>" 
                                       onclick="return confirm('¿Estás seguro de que quieres eliminar este usuario?')"
                                       style="color: #dc3545; text-decoration: none;">Eliminar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No hay usuarios registrados.</p>
            <?php endif; ?>

        <?php else: ?>
            <p>Debes <a href="login.php">iniciar sesión</a> para gestionar usuarios.</p>
        <?php endif; ?>
    </main>

    <?php require "footer.php"; ?>
</body>
</html>