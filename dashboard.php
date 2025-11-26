<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

$usuario = $_SESSION['login'];

// Asegurar que el usuario tiene entrada en libros
if (!isset($_SESSION['libros'][$usuario])) {
    $_SESSION['libros'][$usuario] = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
     <?php include_once "includes/cabecera.php" ?>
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
                <div class="stat-number"><?php echo count($_SESSION['libros'][$usuario]); ?></div>
                <div class="stat-label">Libros en tu biblioteca</div>
            </div>
        </div>

        <section class="books-section">
            <h2 class="section-title">Mis Libros</h2>
            
            <?php
            if (!empty($_SESSION['libros'][$usuario])) {
                echo '<div class="books-grid">';
                foreach ($_SESSION['libros'][$usuario] as $index => $libro) {
                    echo '<div class="book-card">';
                    echo '<div class="book-image-container">';
                    if (!empty($libro['imagen'])) {
                        echo '<img src="includes/uploads/' . htmlspecialchars($libro['imagen']) . '" alt="Portada" class="book-image">';
                    } else {
                        echo '<div class="book-image" style="background: #d7ccc8; display: flex; align-items: center; justify-content: center; color: #5d4037; font-style: italic;">Sin imagen</div>';
                    }
                    echo '</div>';
                    
                    echo '<div class="book-content">';
                    echo '<h3 class="book-title">' . htmlspecialchars($libro['titulo']) . '</h3>';
                    echo '<p class="book-author">por ' . htmlspecialchars($libro['autor']) . '</p>';
                    echo '<p class="book-synopsis">' . htmlspecialchars($libro['sinopsis']) . '</p>';
                    
                    echo '<div class="book-actions">';
                    echo '<a href="editar_libro.php?index=' . $index . '" class="btn btn-secondary btn-small">Editar</a>';
                    echo '<a href="includes/borrar_libro.php?index=' . $index . '" class="btn btn-danger btn-small" onclick="return confirm(\'¿Estás seguro?\')">Borrar</a>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
                echo '</div>';
            } else {
                echo '<div class="no-books">';
                echo '<p>No tienes libros en tu biblioteca todavía.</p>';
                echo '<a href="includes/crear_libro.php" class="btn btn-primary">¡Crea tu primer libro!</a>';
                echo '</div>';
            }
            ?>
        </section>
    </main>
    
    <?php include_once "includes/footer.php" ?>
</body>
</html>