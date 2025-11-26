<?php
session_start();

// Inicializar arrays en sesión si no existen
if (!isset($_SESSION['miembros'])) {
    $_SESSION['miembros'] = [];
}
if (!isset($_SESSION['libros'])) {
    $_SESSION['libros'] = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Biblioteca</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
     <main class="container">
        <section class="welcome-section">
            <div class="logo"><img src="img/logo.png" alt="logo"></div> 
            <h1 class="page-title">Mi Biblioteca Comunitaria</h1>
            <p class="subtitle">Descubre y comparte libros con nuestra comunidad de lectores</p>
            
            <?php if (isset($_SESSION['login'])): ?>
                <div class="user-welcome">
                    <p class="welcome-message">Hola, <strong><?php echo htmlspecialchars($_SESSION['login']); ?></strong>. 
                       Bienvenido de nuevo a tu biblioteca comunitaria.</p>
                    <div class="auth-buttons">
                        <a href="dashboard.php" class="btn btn-primary">Mi Biblioteca Personal</a>
                        <a href="logout.php" class="btn btn-secondary">Cerrar Sesión</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="guest-welcome">
                    <p class="welcome-message">Únete a nuestra comunidad de lectores y comparte tus libros favoritos</p>
                    <div class="auth-buttons">
                        <a href="login.php" class="btn btn-primary">Iniciar Sesión</a>
                        <a href="includes/register.php" class="btn btn-secondary">Registrarse</a>
                    </div>
                </div>
            <?php endif; ?>
        </section>

        <section class="books-section">
            <h2 class="section-title">Todos los Libros de la Comunidad</h2>
            
            <?php
            if (!empty($_SESSION['libros'])) {
                $hayLibros = false;
                echo '<div class="books-grid">';
                foreach ($_SESSION['libros'] as $usuario => $librosUsuario) {
                    if (!empty($librosUsuario)) {
                        $hayLibros = true;
                        foreach ($librosUsuario as $libro) {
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
                            echo '<p class="book-owner">📚 Propietario: ' . htmlspecialchars($usuario) . '</p>';
                            echo '</div>';
                            echo '</div>';
                        }
                    }
                }
                echo '</div>';
                if (!$hayLibros) {
                    echo '<div class="no-books">';
                    echo '<p>No hay libros en la biblioteca todavía.</p>';
                    echo '<p>Sé el primero en añadir un libro a la comunidad.</p>';
                    echo '</div>';
                }
            } else {
                echo '<div class="no-books">';
                echo '<p>No hay libros en la biblioteca todavía.</p>';
                echo '<p>Sé el primero en añadir un libro a la comunidad.</p>';
                echo '</div>';
            }
            ?>
        </section>
    </main>
    <?php include_once "includes/footer.php"; ?>
</body>
</html>