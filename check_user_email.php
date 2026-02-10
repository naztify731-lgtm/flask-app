<?php
require 'config.php';
$email = 'nanaker79@yahoo.com';
try {
    $stmt = $pdo->prepare('SELECT id,name,email,password,user_type,created_at FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user) {
        echo "FOUND\n";
        echo "id: {$user['id']}\n";
        echo "name: {$user['name']}\n";
        echo "email: {$user['email']}\n";
        echo "password_hash: {$user['password']}\n";
        echo "user_type: {$user['user_type']}\n";
        echo "created_at: {$user['created_at']}\n";
    } else {
        echo "NOT FOUND\n";
    }
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
}
