<?php
$pdo = include __DIR__ . '/config.php';

// Example usage (ensure $email is defined before running this):
if (isset($email)) {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
}
?>