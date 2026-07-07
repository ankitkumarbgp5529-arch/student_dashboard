<?php
$host = 'localhost';
$dbname = 'admin_dashboard';
$username = 'root';
$password = ''; // Aapka MySQL password yahan aayega

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Error mode set karna takia debugging asan ho
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>