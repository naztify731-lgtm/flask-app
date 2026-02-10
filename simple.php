<?php
try {
    require 'config.php';
    $pdo = new PDO('mysql:host=localhost;dbname=jobmatch', 'root', '');
    echo 'Database connection successful.';
}
catch (PDOException $e) {
    error_log($e->getMessage());
    exit('Database connection failed.');
}
