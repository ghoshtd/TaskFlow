<?php
// Database connection settings
$host = "localhost";
$dbname = "todo_manager";
$username = "root";
$password = ""; // Default XAMPP MySQL password is empty

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    die("Database connection failed. Check config.php and import database.sql.");
}
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
