<?php
session_start();
require_once "includes/conexion.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Biblioteca</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="icon" type="image/png" href="img/favicon.ico">

</head>
<body>
<main class="container">

<section class="welcome-section">
    <div class="logo"><img src="img/logo.png" alt="logo"></div> 
    <h1 class="page-title">Mi Biblioteca Comunitaria</h1>
    <p class="subtitle">Descubre y comparte libros con nuestra comunidad de lectores</p>

    <?php if (isset($_SESSION['login'])) { ?>
        <div class="user-welcome">
            <p class="welcome-message">Hola, <strong><?= htmlspecialchars($_SESSION['login']) ?></strong></p>
            <div class="auth-buttons">
                <a href="dashboard.php" class="btn btn-primary">Mi Biblioteca Personal</a>
                <a href="logout.php" class="btn btn-secondary">Cerrar Sesión</a>
            </div>
        </div>
    <?php } else { ?>
        <div class="guest-welcome">
            <p class="welcome-message">Únete a nuestra comunidad de lectores</p>
            <div class="auth-buttons">
                <a href="login.php" class="btn btn-primary">Iniciar Sesión</a>
                <a href="register.php" class="btn btn-secondary">Registrarse</a>
            </div>
        </div>
    <?php } ?>
</section>

<section class="books-section">
    <h2 class="section-title">Todos los Libros de la Comunidad</h2>

    <?php
    try {
        $stmt = $pdo->query("
            SELECT libro.*, usuario.nombre, usuario.apellidos
            FROM libro
            INNER JOIN usuario ON libro.usuario_id = usuario.id
        ");
        $libros = $stmt->fetchAll();

        if ($libros && count($libros) > 0) {
            echo '<div class="books-grid">';
            foreach ($libros as $libro) {
                echo '<div class="book-card">';
                    echo '<div class="book-image-container">';
                        if (!empty($libro['portada'])) {
                            echo '<img src="includes/uploads/' . htmlspecialchars($libro['portada']) . '" class="book-image">';
                        } else {
                            echo '<div class="book-image" style="background:#d7ccc8;">Sin imagen</div>';
                        }
                    echo '</div>';

                    echo '<div class="book-content">';
                        echo '<h3 class="book-title">' . htmlspecialchars($libro['titulo']) . '</h3>';
                        echo '<p class="book-author">por ' . htmlspecialchars($libro['autor']) . '</p>';
                        echo '<p class="book-synopsis">' . htmlspecialchars($libro['sinopsis']) . '</p>';
                        echo '<p class="book-owner">📚 Propietario: ' . htmlspecialchars($libro['nombre'] . " " . $libro['apellidos']) . '</p>';
                    echo '</div>';
                echo '</div>';
            }
            echo '</div>';
        } else {
            echo '<div class="no-books"><p>No hay libros en la biblioteca todavía.</p></div>';
        }

    } catch (PDOException $e) {
        echo '<div class="alert alert-error">Error al obtener los libros: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
    ?>
</section>

</main>
<?php include_once "includes/footer.php"; ?>
</body>
</html>
