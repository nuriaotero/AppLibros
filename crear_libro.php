<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

$usuario = $_SESSION['login'];
$error = '';



// Asegurar que el usuario tiene entrada en libros
if (!isset($_SESSION['libros'][$usuario])) {
    $_SESSION['libros'][$usuario] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $autor = trim($_POST['autor']);
    $sinopsis = trim($_POST['sinopsis']);
    
    if (empty($titulo) || empty($autor) || empty($sinopsis)) {
        $error = "Título, autor y sinopsis son obligatorios";
    } else {
        $nombreImagen = '';
        
        // Procesar imagen si existe
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $extension = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
            $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array($extension, $extensionesPermitidas)) {
                $nombreImagen = uniqid() . '.' . $extension;
                move_uploaded_file($_FILES['imagen']['tmp_name'], 'includes/uploads/' . $nombreImagen);
            } else {
                $error = "Formato de imagen no permitido. Use JPG, PNG o GIF.";
            }
        }
        
        if (!$error) {
            // Añadir libro a la sesión del usuario
            $nuevoLibro = [
                'titulo' => $titulo,
                'autor' => $autor,
                'sinopsis' => $sinopsis,
                'imagen' => $nombreImagen
            ];
            
            $_SESSION['libros'][$usuario][] = $nuevoLibro;
            header('Location: dashboard.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Libro</title> 
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php include_once "includes/cabecera.php" ?>
    <main class="container">
        <div class="form-container book-form">
            <div class="form-header">
                <h1 class="form-title">Crear Nuevo Libro</h1>
                <p class="form-subtitle">Añade un nuevo libro a tu biblioteca personal</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="titulo">Título del Libro</label>
                    <input type="text" id="titulo" name="titulo" placeholder="Ingresa el título del libro" required>
                </div>
                
                <div class="form-group">
                    <label for="autor">Autor</label>
                    <input type="text" id="autor" name="autor" placeholder="Nombre del autor" required>
                </div>
                
                <div class="form-group">
                    <label for="sinopsis">Sinopsis</label>
                    <textarea id="sinopsis" name="sinopsis" rows="5" placeholder="Describe brevemente el contenido del libro..." required></textarea>
                    <small class="form-help">Comparte una breve descripción del libro para que otros usuarios puedan conocerlo</small>
                </div>
                
                <div class="form-group">
                    <label>Portada del Libro (opcional)</label>
                    <div class="file-input-container">
                        <label class="file-input-label">
                            📷 Seleccionar imagen de portada...
                            <input type="file" class="file-input" name="imagen" accept="image/*">
                        </label>
                    </div>
                    <small class="form-help">Formatos aceptados: JPG, PNG, GIF. Tamaño máximo recomendado: 2MB</small>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Crear Libro</button>
                    <a href="dashboard.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </main>
     <?php include_once "includes/footer.php"; ?>
</body>
</html>