<?php
session_start();
require_once "includes/conexion.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

try {
    $stmt = $pdo->prepare("SELECT * FROM libro WHERE usuario_id = ? ORDER BY fecha_creacion DESC");
    $stmt->execute([$usuario_id]);
    $libros = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error al obtener libros: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<link rel="stylesheet" href="css/styles.css">
<link rel="icon" type="image/png" href="img/favicon.ico">

</head>
<body>
<?php include_once "includes/cabecera.php"; ?>
<main class="container">
    <div class="dashboard-header">
        <h1 class="page-title">Mi Biblioteca Personal</h1>
        <div class="auth-buttons">
            <a href="crear_libro.php" class="btn btn-primary">Crear Nuevo Libro</a>
            <a href="index.php" class="btn btn-secondary">Ver Biblioteca Comunitaria</a>
        </div>
    </div>

    <div class="stats">
        <div class="stat-card">
            <div class="stat-number"><?= count($libros) ?></div>
            <div class="stat-label">Libros en tu biblioteca</div>
        </div>
    </div>

    <section class="books-section">
        <h2 class="section-title">Mis Libros</h2>

        <?php if ($libros && count($libros) > 0): ?>
            <div class="books-grid">
            <?php foreach ($libros as $libro): ?>
                <div class="book-card">
                    <div class="book-image-container">
                        <?php if (!empty($libro['portada'])): ?>
                            <img src="includes/uploads/<?= htmlspecialchars($libro['portada']) ?>" class="book-image">
                        <?php else: ?>
                            <div class="book-image" style="background:#d7ccc8;">Sin imagen</div>
                        <?php endif; ?>
                    </div>
                    <div class="book-content">
                        <h3 class="book-title"><?= htmlspecialchars($libro['titulo']) ?></h3>
                        <p class="book-author">por <?= htmlspecialchars($libro['autor']) ?></p>
                        <p class="book-synopsis"><?= htmlspecialchars($libro['sinopsis']) ?></p>
                        <div class="book-actions">
                            <a href="editar_libro.php?id=<?= $libro['id'] ?>" class="btn btn-secondary btn-small">Editar</a>
                            <a href="includes/borrar_libro.php?id=<?= $libro['id'] ?>" class="btn btn-danger btn-small" onclick="return confirm('¿Estás seguro?')">Borrar</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-books">
                <p>No tienes libros en tu biblioteca todavía.</p>
                <a href="crear_libro.php" class="btn btn-primary">¡Crea tu primer libro!</a>
            </div>
        <?php endif; ?>
    </section>
</main>
<?php include_once "includes/footer.php"; ?>
</body>
</html>
