<?php
require_once 'models/Author.php';

class AuthorController {
    private $authorModel;

    public function __construct() {
        $this->authorModel = new Author();
    }

    public function index() {
        $authors = $this->authorModel->getAll();
        require 'views/author.php';
    }
}
