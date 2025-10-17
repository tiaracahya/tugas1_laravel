<?php
require_once 'models/Genre.php';

class GenreController {
    private $genreModel;

    public function __construct() {
        $this->genreModel = new Genre();
    }

    public function index() {
        $genres = $this->genreModel->getAll();
        require 'views/genre.php';
    }
}
