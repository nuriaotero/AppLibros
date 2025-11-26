<?php
session_start();

// inicia arrays si no existen
if (!isset($_SESSION['miembros'])) {
    $_SESSION['miembros'] = [];
}
if (!isset($_SESSION['libros'])) {
    $_SESSION['libros'] = [];
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);
    $comprobar = trim($_POST['comprobarPassword']);
    
    if (empty($usuario) || empty($password)) {
        $error = "Todos los campos son obligatorios";
    } else if (isset($_SESSION['miembros'][$usuario])) {
        $error = "El usuario ya existe";
    } else  if($password !== $comprobar){
        $error="Las contraseñas no coinciden.";
    }else{
        // registra el usuario
        $_SESSION['miembros'][$usuario] = $password;
        $_SESSION['libros'][$usuario] = []; // array pra sus libros
        
        // estas loggeado despues de registrarte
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
    <title>Registro</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
   
        <div class="form-container register-form">
            <div class="form-header">
                <h1 class="form-title">Registrarse</h1>
                <p class="form-subtitle">Únete a nuestra comunidad de lectores</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="usuario">Nombre de Usuario</label>
                    <input type="text" id="usuario" name="usuario" placeholder="Elige un nombre de usuario" required>
                    <small class="form-help">Este será tu nombre visible en la comunidad</small>
                </div>
                
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" placeholder="Crea una contraseña segura" required>
                </div>
                
                <div class="form-group">
                    <label for="comprobarPassword">Confirmar Contraseña</label>
                    <input type="password" id="comprobarPassword" name="comprobarPassword" placeholder="Repite tu contraseña" required>
                    <small class="form-help">Ambas contraseñas deben coincidir</small>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-full">Crear Cuenta</button>
                </div>
            </form>
            
            <div class="form-links">
                <p>¿Ya tienes cuenta? <a href="login.php" class="btn btn-primary btn-full">Inicia sesión aquí</a></p>
                <p><a href="index.php" class="btn btn-primary btn-full">Volver al Inicio</a></p>
            </div>
        </div>
  
    
    <?php include_once "includes/footer.php" ?>
</body>
</html>