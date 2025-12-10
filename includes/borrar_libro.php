<?php
session_start();
require_once "conexion.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../dashboard.php");
    exit;
}

$libro_id = (int)$_GET['id'];

// Obtener libro para eliminar imagen
$stmt = $pdo->prepare("SELECT portada FROM libro WHERE id = ? AND usuario_id = ?");
$stmt->execute([$libro_id, $usuario_id]);
$libro = $stmt->fetch();

if ($libro) {
    if (!empty($libro['portada']) && file_exists('uploads/' . $libro['portada'])) {
        unlink('uploads/' . $libro['portada']);
    }
    $stmt = $pdo->prepare("DELETE FROM libro WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$libro_id, $usuario_id]);
}

header("Location: ../dashboard.php");
exit;
?>
