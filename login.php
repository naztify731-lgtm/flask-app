<?php

session_start();
$pdo = include __DIR__ . '/config.php';

// Detect AJAX requests
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        echo 'Please enter both email and password.';
        exit;
    }

    $sql = 'SELECT id, name, email, password, user_type FROM users WHERE email = ?';
    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Login successful
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_type'] = $user['user_type'];
            $_SESSION['logged_in'] = true;

            // Redirect based on user type
            // If AJAX, return a JSON success response instead of redirect
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['success' => true, 'user_type' => $user['user_type']]);
                exit;
            }

            switch ($user['user_type']) {
                case 'admin':
                    header('Location: admin.html');
                    break;
                case 'employee':
                    header('Location: website.html');
                    break;
                case 'user':
                default:
                    header('Location: website.html');
                    break;
            }
            exit;
        } else {
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'Invalid email or password.']);
                exit;
            }
            echo 'Invalid email or password.';
        }
    } catch (PDOException $e) {
        error_log($e->getMessage());
        echo 'Login failed due to a database error.';
    }
} else {
    // If not POST, redirect to guest page
    header('Location: guest.html');
    exit;
}
?>