<?php
require 'config.php';
try {
    $pdo = new PDO('mysql:host=localhost;dbname=jobmatch', 'root', '');
    $stmt = $pdo->query('SELECT name, email, user_type FROM users ORDER BY id DESC LIMIT 10');
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo 'Recent users:' . PHP_EOL;
    foreach ($results as $row) {
        echo $row['name'] . ' (' . $row['email'] . ') - ' . $row['user_type'] . PHP_EOL;
    }
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . PHP_EOL;
}
?>
