<?php

require_once __DIR__ . '/../database.php';

session_start();

$errorMessage = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // 1. Validation
    if (empty($email) || empty($password)) {
        $errorMessage = 'Email et Mots de passe sont requis.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = 'Adresse email invalide.';
    }

    // 2. Authenticate user
    if ($errorMessage === null) {
        try {
            $pdo = Database::connect();

            $stmt = $pdo->prepare(
                "SELECT id, username, email, hash_password, role, created_at 
                 FROM appi_user 
                 WHERE email = :email 
                 LIMIT 1"
            );
            $stmt->execute([':email' => $email]);

            $user = $stmt->fetch();

            if (!$user || !password_verify($password, $user['hash_password'])) {
                $errorMessage = 'Mots de passe ou email invalide';
            } else {
                // 3. Create session
                session_regenerate_id(true);

                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email']    = $user['email'];
                $_SESSION['role']     = $user['role'];
                $_SESSION['created_at'] = $user['created_at'];
                $_SESSION['logged']   = true;

                header('Location: dashboard/index.php');
                exit;
            }

        } catch (PDOException $e) {
            $errorMessage = 'Login failed. Please try again.';
        }
    }

    $_SESSION['errorMessage'] = $errorMessage;
    header('Location: login.php');
    exit;
}
