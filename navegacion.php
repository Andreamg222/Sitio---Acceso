<nav>
    <p>
        <a href="index.php">Inicio</a>
        <?php if (isset($_SESSION['usuario_id'])): ?>
            <a href="usuarios.php">Gestión de Usuarios</a>
            <a href="cerrar-sesion.php">Cerrar Sesión</a>
        <?php else: ?>
            <a href="login.php">Iniciar Sesión</a>
            <a href="registro.php">Registro</a>
        <?php endif; ?>
    </p>
</nav>