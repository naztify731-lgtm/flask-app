<?php
require 'config.php';
$email = $argv[1] ?? 'nanaker79@yahoo.com';
$newPass = $argv[2] ?? 'TempPass123!';
try {
    $hash = password_hash($newPass, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE email = ?');
    $stmt->execute([$hash, $email]);
    if ($stmt->rowCount() > 0) {
        echo "Password for {$email} updated to: {$newPass}\n";
    } else {
        echo "No rows updated. Is the email correct?\n";
    }
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
}
