<?php
session_start();
require_once "includes/conexion.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$error = '';
$usuario_id = $_SESSION['usuario_id'];

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$libro_id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM libro WHERE id = ? AND usuario_id = ?");
$stmt->execute([$libro_id, $usuario_id]);
$libro = $stmt->fetch();

if (!$libro) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $autor = trim($_POST['autor']);
    $sinopsis = trim($_POST['sinopsis']);
    $portada = $libro['portada'];

    if (empty($titulo) || empty($autor) || empty($sinopsis)) {
        $error = "Título, autor y sinopsis son obligatorios";
    }

    if (!$error && isset($_FILES['portada']) && $_FILES['portada']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['portada']['name'], PATHINFO_EXTENSION));
        $permitidas = ['jpg','jpeg','png','gif'];
        if (in_array($ext, $permitidas)) {
            if (!empty($portada) && file_exists('includes/uploads/' . $portada)) {
                unlink('includes/uploads/' . $portada);
            }
            $portada = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['portada']['tmp_name'], 'includes/uploads/' . $portada);
        } else {
            $error = "Formato de imagen no permitido. Use JPG, PNG o GIF.";
        }
    }

    if (!$error) {
        $stmt = $pdo->prepare("UPDATE libro SET titulo = ?, autor = ?, sinopsis = ?, portada = ? WHERE id = ? AND usuario_id = ?");
        $stmt->execute([$titulo, $autor, $sinopsis, $portada, $libro_id, $usuario_id]);
        header("Location: dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Libro</title>
<link rel="stylesheet" href="css/styles.css">
<link rel="icon" type="image/png" href="img/favicon.ico">

</head>
<body>
<?php include_once "includes/cabecera.php"; ?>
<main class="container">
<div class="form-container book-form">
<h1 class="form-title">Editar Libro</h1>
<?php if ($error) { echo '<div class="alert alert-error">' . htmlspecialchars($error) . '</div>'; } ?>
<form method="POST" enctype="multipart/form-data">
    <div class="form-group">
        <label for="titulo">Título</label>
        <input type="text" name="titulo" id="titulo" value="<?= htmlspecialchars($libro['titulo']) ?>" required>
    </div>
    <div class="form-group">
        <label for="autor">Autor</label>
        <input type="text" name="autor" id="autor" value="<?= htmlspecialchars($libro['autor']) ?>" required>
    </div>
    <div class="form-group">
        <label for="sinopsis">Sinopsis</label>
        <textarea name="sinopsis" id="sinopsis" rows="5" required><?= htmlspecialchars($libro['sinopsis']) ?></textarea>
    </div>
    <div class="form-group">
        <label>Portada Actual</label>
        <?php if (!empty($libro['portada'])): ?>
            <img src="includes/uploads/<?= htmlspecialchars($libro['portada']) ?>" style="max-width:200px;">
        <?php else: ?>
            <p>No hay imagen</p>
        <?php endif; ?>
    </div>
    <div class="form-group">
        <label for="portada">Nueva Portada (opcional)</label>
        <input type="file" name="portada" id="portada" accept="image/*">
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
