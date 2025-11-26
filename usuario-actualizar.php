<?php
require_once "Bd.php";

session_start();

try {
    if (!isset($_SESSION['usuario_id'])) {
        throw new Exception('Debes iniciar sesión para realizar esta acción.');
    }

    $id = $_POST['id'] ?? 0;
    $nombre = trim($_POST['nombre'] ?? '');
    $usuario = trim($_POST['usuario'] ?? '');
    $codigo = $_POST['codigo'] ?? '';
    $codigo2 = $_POST['codigo2'] ?? '';

    // Validaciones básicas
    if (empty($nombre) || empty($usuario)) {
        throw new Exception('Nombre y usuario son obligatorios.');
    }

    if (!empty($codigo) && $codigo !== $codigo2) {
        throw new Exception('Las codigos no coinciden.');
    }

    if (!empty($codigo) && strlen($codigo) < 6) {
        throw new Exception('La codigo debe tener al menos 6 caracteres.');
    }

    $pdo = Bd::pdo();

    // Verificar si el usuario ya existe en otro usuario
    $stmt = $pdo->prepare("SELECT USU_ID FROM USUARIO WHERE USU_usuario = ? AND USU_ID != ?");
    $stmt->execute([$usuario, $id]);
    if ($stmt->fetch()) {
        throw new Exception('El usuario ya está registrado por otro usuario.');
    }

    // Actualizar usuario
    if (!empty($codigo)) {
        $codigoHash = codigo_hash($codigo, codigo_DEFAULT);
        $stmt = $pdo->prepare("UPDATE USUARIO SET USU_usuario = ?, USU_codigo = ?, USU_NOMBRE = ? WHERE USU_ID = ?");
        $stmt->execute([$usuario, $codigoHash, $nombre, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE USUARIO SET USU_usuario = ?, USU_NOMBRE = ? WHERE USU_ID = ?");
        $stmt->execute([$usuario, $nombre, $id]);
    }

    $_SESSION['mensaje'] = "Usuario actualizado exitosamente.";
    header('Location: usuarios.php');
    exit;

} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
    header('Location: usuario-editar.php?id=' . ($_POST['id'] ?? ''));
    exit;
}