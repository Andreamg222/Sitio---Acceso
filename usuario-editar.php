<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width">
    <title>Editar Usuario - Sistema de Usuarios</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <?php require "navegacion.php"; ?>

    <main>
        <h1>Editar Usuario</h1>

        <?php if (isset($_SESSION['error'])): ?>
            <p class="error"><?= htmlspecialchars($_SESSION['error']) ?></p>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['usuario_id'])): ?>
            <?php
            require_once "Bd.php";
            $id = $_GET['id'] ?? 0;
            
            $pdo = Bd::pdo();
            $stmt = $pdo->prepare("SELECT USU_ID, USU_usuario, USU_NOMBRE FROM USUARIO WHERE USU_ID = ?");
            $stmt->execute([$id]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$usuario) {
                $_SESSION['error'] = "Usuario no encontrado.";
                header('Location: usuarios.php');
                exit;
            }
            ?>

            <form action="usuario-actualizar.php" method="post">
                <input type="hidden" name="id" value="<?= $usuario['USU_ID'] ?>">
                
                <p>
                    <label>
                        Nombre *
                        <input type="text" name="nombre" required value="<?= htmlspecialchars($usuario['USU_NOMBRE']) ?>">
                    </label>
                </p>
                <p>
                    <label>
                        usuario *
                        <input type="usuario" name="usuario" required value="<?= htmlspecialchars($usuario['USU_usuario']) ?>">
                    </label>
                </p>
                <p>
                    <label>
                        Nueva codigo (dejar en blanco para no cambiar)
                        <input type="codigo" name="codigo">
                    </label>
                </p>
                <p>
                    <label>
                        Repetir Nueva codigo
                        <input type="codigo" name="codigo2">
                    </label>
                </p>
                <p>* Campos obligatorios</p>
                <p>
                    <button type="submit">Actualizar Usuario</button>
                    <a href="usuarios.php" style="margin-left: 10px; color: #333;">Cancelar</a>
                </p>
            </form>
        <?php else: ?>
            <p>Debes <a href="login.php">iniciar sesión</a> para editar usuarios.</p>
        <?php endif; ?>
    </main>

    <?php require "footer.php"; ?>
</body>
</html>