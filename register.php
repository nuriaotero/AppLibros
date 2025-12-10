<?php
session_start();
require_once "includes/conexion.php";

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $apellidos = trim($_POST['apellidos']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['comprobarPassword']);

    if (empty($nombre) || empty($apellidos) || empty($email) || empty($password)) {
        $error = "Todos los campos son obligatorios";
    } elseif ($password !== $confirm) {
        $error = "Las contraseñas no coinciden";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM usuario WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $error = "El email ya está registrado";
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuario (nombre, apellidos, email, password) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nombre, $apellidos, $email, $passwordHash]);
            $_SESSION['login'] = $nombre;
            $_SESSION['usuario_id'] = $pdo->lastInsertId();
            header("Location: dashboard.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="icon" type="image/png" href="img/favicon.ico">

</head>
<body>
<main class="container">
    <div class="form-container register-form">
        <div class="form-header">
            <h1 class="form-title">Registrarse</h1>
        </div>
        <?php if ($error) { echo '<div class="alert alert-error">' . htmlspecialchars($error) . '</div>'; } ?>
        <form method="POST">
            <div class="form-group">
                <label for="nombre">Nombre</label>
                <input type="text" name="nombre" id="nombre" required>
            </div>
            <div class="form-group">
                <label for="apellidos">Apellidos</label>
                <input type="text" name="apellidos" id="apellidos" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" required>
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" name="password" id="password" required>
            </div>
            <div class="form-group">
                <label for="comprobarPassword">Confirmar Contraseña</label>
                <input type="password" name="comprobarPassword" id="comprobarPassword" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-full">Crear Cuenta</button>
            </div>
        </form>
        <div class="form-links">
            <p>¿Ya tienes cuenta? <a href="login.php" class="btn btn-primary btn-full">Inicia sesión</a></p>
            <p><a href="index.php" class="btn btn-secondary">Volver al inicio</a></p>
        </div>
    </div>
</main>
</body>
</html>
