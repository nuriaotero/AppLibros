<?php
session_start();

// Inicializar arrays en sesión si no existen
if (!isset($_SESSION['miembros'])) {
    $_SESSION['miembros'] = [];
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);
    
    if (empty($usuario) || empty($password)) {
        $error = "Todos los campos son obligatorios";
    } elseif (!isset($_SESSION['miembros'][$usuario])) {
        $error = "Usuario no encontrado";
    } elseif ($_SESSION['miembros'][$usuario] !== $password) {
        $error = "Contraseña incorrecta";
    } else {
        // Login exitoso - guardar en sesión
        $_SESSION['login'] = $usuario;
        header('Location: dashboard.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - AppLibros</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
   <main class="container">
        <div class="form-container login-form">
            <div class="form-header">
                <h1 class="form-title">Iniciar Sesión</h1>
                <p class="form-subtitle">Accede a tu biblioteca personal</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="usuario">Nombre de Usuario</label>
                    <input type="text" id="usuario" name="usuario" placeholder="Ingresa tu usuario" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" placeholder="Ingresa tu contraseña" required>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-full">Iniciar Sesión</button>
                </div>
            </form>
            
            <div class="form-links">
                <p>¿No tienes cuenta? <a href="register.php" class="btn btn-primary btn-full">Regístrate aquí</a></p>
                <p><a href="index.php" class="btn btn-primary">Volver al Inicio</a></p>
            </div>
        </div>
    </main>
    
</body>
</html>