<?php

$page = isset($_GET['page']) ? $_GET['page'] : 'genre';

if ($page == 'genre') {
    require_once 'controllers/GenreController.php';
    $controller = new GenreController();
    $controller->index();
} elseif ($page == 'author') {
    require_once 'controllers/AuthorController.php';
    $controller = new AuthorController();
    $controller->index();
} else {
    echo "Halaman tidak ditemukan.";
}
