<?php
session_start();

require_once __DIR__ . '/../../database.php';

/**
 * Security check
 */
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize inputs
    $username     = trim($_POST['username'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $newPassword  = trim($_POST['new_password'] ?? '');

    if (empty($username) || empty($email)) {
        $errorMessage = 'Username and email are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = 'Invalid email format.';
    } else {

        try {
            $db = Database::connect();

            /**
             * Check if email already exists for another user
             */
            $checkSql = "
                SELECT id
                FROM appi_user
                WHERE email = :email AND id != :id
                LIMIT 1
            ";
            $checkStmt = $db->prepare($checkSql);
            $checkStmt->execute([
                'email' => $email,
                'id'    => $_SESSION['user_id']
            ]);

            if ($checkStmt->fetch()) {
                $errorMessage = 'This email is already in use.';
            } else {

                /**
                 * Update user
                 */
                if (!empty($newPassword)) {
                    // Password change → re-authentication required
                    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

                    $sql = "
                        UPDATE appi_user
                        SET username = :username,
                            email = :email,
                            hash_password = :password
                        WHERE id = :id
                    ";

                    $params = [
                        'username' => $username,
                        'email'    => $email,
                        'password' => $hashedPassword,
                        'id'       => $_SESSION['user_id']
                    ];
                } else {
                    // Profile update only
                    $sql = "
                        UPDATE appi_user
                        SET username = :username,
                            email = :email
                        WHERE id = :id
                    ";

                    $params = [
                        'username' => $username,
                        'email'    => $email,
                        'id'       => $_SESSION['user_id']
                    ];
                }

                $stmt = $db->prepare($sql);
                $stmt->execute($params);

                // Update session data
                $_SESSION['username'] = $username;
                $_SESSION['email']    = $email;

                Database::disconnect();

                /**
                 * Redirect logic
                 */
                if (empty($newPassword)) {
                    $_SESSION['errorMessage'] = 'Modification sauvegardée avec succès';
                    header('Location: profile.php');
                } else {
                    session_destroy();
                    header('Location: ../login.php');
                }
                exit;
            }

        } catch (PDOException $e) {
            $errorMessage = 'An error occurred. Please try again.';
        }
    }
}

/**
 * Redirect back with error
 */
$_SESSION['errorMessage'] = $errorMessage;
header('Location: profile.php');
exit;
