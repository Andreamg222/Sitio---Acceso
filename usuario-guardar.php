<?php
require_once "Bd.php";

session_start();

try {
    if (!isset($_SESSION['usuario_id'])) {
        throw new Exception('Debes iniciar sesión para realizar esta acción.');
    }

    $nombre = trim($_POST['nombre'] ?? '');
    $usuario = trim($_POST['usuario'] ?? '');
    $codigo = $_POST['codigo'] ?? '';
    $codigo2 = $_POST['codigo2'] ?? '';

    // Validaciones
    if (empty($nombre) || empty($usuario) || empty($codigo)) {
        throw new Exception('Todos los campos son obligatorios.');
    }

    if ($codigo !== $codigo2) {
        throw new Exception('Las codigos no coinciden.');
    }

    if (strlen($codigo) < 6) {
        throw new Exception('La codigo debe tener al menos 6 caracteres.');
    }

    // Verificar si el usuario ya existe
    $pdo = Bd::pdo();
    $stmt = $pdo->prepare("SELECT USU_ID FROM USUARIO WHERE USU_usuario = ?");
    $stmt->execute([$usuario]);
    if ($stmt->fetch()) {
        throw new Exception('El usuario ya está registrado.');
    }

    // Hash de la codigo
    $codigoHash = codigo_hash($codigo, codigo_DEFAULT);

    // Insertar usuario
    $stmt = $pdo->prepare("INSERT INTO USUARIO (USU_usuario, USU_codigo, USU_NOMBRE) VALUES (?, ?, ?)");
    $stmt->execute([$usuario, $codigoHash, $nombre]);

    $_SESSION['mensaje'] = "Usuario creado exitosamente.";
    header('Location: usuarios.php');
    exit;

} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
    header('Location: usuario-nuevo.php');
    exit;
}