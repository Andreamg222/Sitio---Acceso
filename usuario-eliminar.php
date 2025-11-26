<?php
require_once "Bd.php";

session_start();

try {
    if (!isset($_SESSION['usuario_id'])) {
        throw new Exception('Debes iniciar sesión para realizar esta acción.');
    }

    $id = $_GET['id'] ?? 0;

    if (empty($id)) {
        throw new Exception('ID de usuario no válido.');
    }

    // Evitar que el usuario se elimine a sí mismo
    if ($id == $_SESSION['usuario_id']) {
        throw new Exception('No puedes eliminar tu propio usuario.');
    }

    $pdo = Bd::pdo();

    // Verificar que el usuario existe
    $stmt = $pdo->prepare("SELECT USU_ID FROM USUARIO WHERE USU_ID = ?");
    $stmt->execute([$id]);
    if (!$stmt->fetch()) {
        throw new Exception('Usuario no encontrado.');
    }

    // Eliminar usuario
    $stmt = $pdo->prepare("DELETE FROM USUARIO WHERE USU_ID = ?");
    $stmt->execute([$id]);

    $_SESSION['mensaje'] = "Usuario eliminado exitosamente.";
    header('Location: usuarios.php');
    exit;

} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
    header('Location: usuarios.php');
    exit;
}