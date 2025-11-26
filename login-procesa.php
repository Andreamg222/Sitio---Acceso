<?php
require_once "Bd.php";

session_start();

try {
    $usuario = trim($_POST['usuario'] ?? '');
    $codigo = $_POST['codigo'] ?? '';

    if (empty($usuario) || empty($codigo)) {
        throw new Exception('usuario y codigo son requeridos.');
    }

    $pdo = Bd::pdo();
    $stmt = $pdo->prepare("SELECT USU_ID, USU_usuario, USU_codigo, USU_NOMBRE FROM USUARIO WHERE USU_usuario = ?");
    $stmt->execute([$usuario]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario || !codigo_verify($codigo, $usuario['USU_codigo'])) {
        throw new Exception('Credenciales incorrectas.');
    }

    // Iniciar sesión
    $_SESSION['usuario_id'] = $usuario['USU_ID'];
    $_SESSION['usuario_usuario'] = $usuario['USU_usuario'];
    $_SESSION['usuario_nombre'] = $usuario['USU_NOMBRE'];

    header('Location: index.php');
    exit;

} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
    header('Location: login.php');
    exit;
}