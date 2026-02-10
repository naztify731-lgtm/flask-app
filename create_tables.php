<?php

$pdo = include __DIR__ . '/config.php';

$sql = "
CREATE DATABASE IF NOT EXISTS jobmatch CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jobmatch;
CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  user_type ENUM('user','employee','admin') NOT NULL DEFAULT 'user',
  disability VARCHAR(255) DEFAULT NULL,
  profile_photo VARCHAR(255) DEFAULT NULL,
  resume VARCHAR(255) DEFAULT NULL,
  logo VARCHAR(255) DEFAULT NULL,
  ssm_certificate VARCHAR(255) DEFAULT NULL,
  id_proof VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
";

try {
    $pdo->exec($sql);
    echo "Tables created successfully.";
} catch (PDOException $e) {
    echo "Error creating tables: " . $e->getMessage();
}
?>