<?php

// A simple model for user-related database operations
class User {
    // This model is currently handled within AuthController for simplicity,
    // but in a larger application, user-related database queries
    // would be encapsulated here.

    // Example of a function you might add:
    /*
    public static function findByUsername($username) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }
    */
}

?>