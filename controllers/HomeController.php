<?php

class HomeController {
    public function index() {
        // Data for the home page (if any)
        $pageTitle = "Bem-vindo à Lestec";
        include __DIR__ . '/../views/home.php';
    }
}

?>