<?php
session_start();

// verificar si el usuario este logueado
if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

$usuario = $_SESSION['login'];
$error = '';

// verificar que el indice es valido
if (!isset($_GET['index']) || !is_numeric($_GET['index'])) {
    header('Location: dashboard.php');
    exit;
}

$index = (int)$_GET['index'];

// verificar que el libro existe 
if (!isset($_SESSION['libros'][$usuario][$index])) {
    header('Location: dashboard.php');
    exit;
}

$libro = $_SESSION['libros'][$usuario][$index];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $autor = trim($_POST['autor']);
    $sinopsis = trim($_POST['sinopsis']);
    
    if (empty($titulo) || empty($autor) || empty($sinopsis)) {
        $error = "Título, autor y sinopsis son obligatorios";
    } else {
        // procesar nueva imagen si existe
        $nombreImagen = $libro['imagen'];
        
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $extension = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
            $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array($extension, $extensionesPermitidas)) {
                // Eliminar imagen anterior si existe
                if (!empty($nombreImagen) && file_exists('includes/uploads/' . $nombreImagen)) {
                    unlink('includes/uploads/' . $nombreImagen);
                }
                
                $nombreImagen = uniqid() . '.' . $extension;
                move_uploaded_file($_FILES['imagen']['tmp_name'], 'includes/uploads/' . $nombreImagen);
            } else {
                $error = "Formato de imagen no permitido. Use JPG, PNG o GIF.";
            }
        }
        
        if (!$error) {
            // Actualizar libro en la sesión
            $_SESSION['libros'][$usuario][$index] = [
                'titulo' => $titulo,
                'autor' => $autor,
                'sinopsis' => $sinopsis,
                'imagen' => $nombreImagen
            ];
            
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
    <title>Editar Libro</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
      <?php include_once "includes/cabecera.php" ?>
  <main class="container">
        <div class="form-container book-form">
            <div class="form-header">
                <h1 class="form-title">Editar Libro</h1>
                <p class="form-subtitle">Modifica la información de tu libro</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="titulo">Título del Libro</label>
                    <input type="text" id="titulo" name="titulo" value="<?php echo htmlspecialchars($libro['titulo']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="autor">Autor</label>
                    <input type="text" id="autor" name="autor" value="<?php echo htmlspecialchars($libro['autor']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="sinopsis">Sinopsis</label>
                    <textarea id="sinopsis" name="sinopsis" rows="4" required><?php echo htmlspecialchars($libro['sinopsis']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Imagen Actual</label>
                    <div class="image-preview">
                        <?php if (!empty($libro['imagen'])): ?>
                            <img src="includes/uploads/<?php echo htmlspecialchars($libro['imagen']); ?>" alt="Portada actual" class="current-image">
                            <p class="image-caption">Imagen actual del libro</p>
                        <?php else: ?>
                            <div style="padding: 2rem; background: #f5f5f5; border-radius: 4px; text-align: center;">
                                <p style="color: #8d6e63; font-style: italic;">No hay imagen actual</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Nueva Portada (opcional)</label>
                    <div class="file-input-container">
                        <label class="file-input-label">
                            📷 Seleccionar nueva imagen...
                            <input type="file" class="file-input" name="imagen" accept="image/*">
                        </label>
                    </div>
                    <p style="font-size: 0.9rem; color: #8d6e63; margin-top: 0.5rem;">
                        Si seleccionas una nueva imagen, reemplazará la actual
                    </p>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Actualizar Libro</button>
                    <a href="dashboard.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </main>
    
     <?php include_once "includes/footer.php"; ?>
</body>
</html>