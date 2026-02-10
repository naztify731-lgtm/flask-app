<?php
require 'config.php';
try {
    $stmt = $pdo->query('SELECT id,name,email,user_type,created_at FROM users ORDER BY id DESC LIMIT 10');
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if ($rows) {
        foreach ($rows as $row) {
            echo "{$row['id']} | {$row['name']} | {$row['email']} | {$row['user_type']} | {$row['created_at']}\n";
        }
    } else {
        echo "No users found\n";
    }
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
}
