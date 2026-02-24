<?php

class DashboardController {
    public function dashboard() {
        // Check if the user is logged in
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login'); // Redirect to login if not authenticated
            exit();
        }

        $username = $_SESSION['username'];
        $pageTitle = "Painel de Controle";
        include __DIR__ . '/../views/dashboard.php';
    }
}

?>