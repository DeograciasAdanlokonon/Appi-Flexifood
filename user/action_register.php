<?php

require_once __DIR__ . '/../database.php';

session_start();

$errorMessage = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username        = trim($_POST['username'] ?? '');
    $email           = trim($_POST['email'] ?? '');
    $password        = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
        $errorMessage = 'Tous les champs sont requis';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = 'Adress email invalide';
    } elseif (strlen($password) < 8) {
        $errorMessage = 'Le mot doit être au moins de 8 caractères.';
    } elseif ($password !== $confirmPassword) {
        $errorMessage = 'Mots de passe non conforme.';
    }

    if ($errorMessage === null) {
        try {
            $pdo = Database::connect();

            // Check existing user
            $stmt = $pdo->prepare(
                "SELECT id FROM appi_user 
                 WHERE email = :email 
                 LIMIT 1"
            );
            $stmt->execute([
                ':email'    => $email
            ]);

            if ($stmt->fetch()) {
                $errorMessage = 'Cet email existe déja. Veuillez vous connecter !';
            }
        } catch (PDOException $e) {
            $errorMessage = 'Database error. Please try again later.';
        }
    }

    if ($errorMessage === null) {
        try {
            $pdo = Database::connect();

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO appi_user (username, email, hash_password, role)
                 VALUES (:username, :email, :hash_password, 'user')"
            );

            $stmt->execute([
                ':username'      => $username,
                ':email'         => $email,
                ':hash_password' => $hashedPassword
            ]);

            header('Location: login.php');
            exit;

        } catch (PDOException $e) {
            $errorMessage = 'Unable to create account.';
        }
    }

    $_SESSION['errorMessage'] = $errorMessage;
    header('Location: register.php');
    exit;
}
