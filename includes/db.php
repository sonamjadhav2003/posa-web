<?php
$host = 'localhost:3307';
$dbname = 'posa_db'; // apna local database name
$username = 'root';
$password = ''; // WAMP me mostly blank hota hai

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}