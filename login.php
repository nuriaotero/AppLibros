<?php
session_start();
require_once "includes/conexion.php";

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = "Todos los campos son obligatorios";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM usuario WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($password, $usuario['password'])) {
            $_SESSION['login'] = $usuario['nombre'];
            $_SESSION['usuario_id'] = $usuario['id'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Email o contraseña incorrectos";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="icon" type="image/png" href="img/favicon.ico">

</head>
<body>
<main class="container">
    <div class="form-container login-form">
        <div class="form-header">
            <h1 class="form-title">Iniciar Sesión</h1>
        </div>
        <?php if ($error) { echo '<div class="alert alert-error">' . htmlspecialchars($error) . '</div>'; } ?>
        <form method="POST">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" required>
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" name="password" id="password" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-full">Iniciar Sesión</button>
            </div>
        </form>
        <div class="form-links">
            <p>¿No tienes cuenta? <a href="register.php" class="btn btn-primary btn-full">Regístrate</a></p>
            <p><a href="index.php" class="btn btn-secondary">Volver al inicio</a></p>
        </div>
    </div>
</main>
</body>
</html>
