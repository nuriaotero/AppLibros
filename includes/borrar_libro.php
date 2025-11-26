<?php
session_start();

//que el usuario este logueado
if (!isset($_SESSION['login'])) {
    header('Location: ../login.php');
    exit;
}

$usuario = $_SESSION['login'];

// que el indice es valido
if (!isset($_GET['index']) || !is_numeric($_GET['index'])) {
    header('Location: ../dashboard.php');
    exit;
}

$index = (int)$_GET['index'];

// verificar que el libro existe y eliminarlo
if (isset($_SESSION['libros'][$usuario][$index])) {
    $libro = $_SESSION['libros'][$usuario][$index];
    
    // eliminar imagen si existe
    if (!empty($libro['imagen']) && file_exists('img/' . $libro['imagen'])) {
        unlink('img/' . $libro['imagen']);
    }
    
    // Eliminar libro del array 
    array_splice($_SESSION['libros'][$usuario], $index, 1);
}

header('Location: ../dashboard.php');
exit;
?>