<?php
session_start();
require_once "includes/conexion.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$error = '';
$usuario_id = $_SESSION['usuario_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $autor = trim($_POST['autor']);
    $sinopsis = trim($_POST['sinopsis']);
    $portada = '';

    if (empty($titulo) || empty($autor) || empty($sinopsis)) {
        $error = "Título, autor y sinopsis son obligatorios";
    }

    if (!$error && isset($_FILES['portada']) && $_FILES['portada']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['portada']['name'], PATHINFO_EXTENSION));
        $permitidas = ['jpg','jpeg','png','gif'];
        if (in_array($ext, $permitidas)) {
            $portada = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['portada']['tmp_name'], 'includes/uploads/' . $portada);
        } else {
            $error = "Formato de imagen no permitido. Use JPG, PNG o GIF.";
        }
    }

    if (!$error) {
        $stmt = $pdo->prepare("INSERT INTO libro (titulo, autor, sinopsis, portada, usuario_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$titulo, $autor, $sinopsis, $portada, $usuario_id]);
        header("Location: dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Crear Libro</title>
<link rel="stylesheet" href="css/styles.css">
<link rel="icon" type="image/png" href="img/favicon.ico">

</head>
<body>
<?php include_once "includes/cabecera.php"; ?>
<main class="container">
<div class="form-container book-form">
    <h1 class="form-title">Crear Nuevo Libro</h1>
    <?php if ($error) { echo '<div class="alert alert-error">' . htmlspecialchars($error) . '</div>'; } ?>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="titulo">Título</label>
            <input type="text" name="titulo" id="titulo" required>
        </div>
        <div class="form-group">
            <label for="autor">Autor</label>
            <input type="text" name="autor" id="autor" required>
        </div>
        <div class="form-group">
            <label for="sinopsis">Sinopsis</label>
            <textarea name="sinopsis" id="sinopsis" rows="5" required></textarea>
        </div>
        <div class="form-group">
            <label for="portada">Portada (opcional)</label>
            <input type="file" name="portada" id="portada" accept="image/*">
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
