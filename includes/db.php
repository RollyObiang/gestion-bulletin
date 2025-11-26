<?php
// includes/db.php
// Connexion PDO à la base de données
$host = "localhost";
$dbname = "gestion_bulletin";
$username = "root";
$password = "";

$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    // En prod, logger au lieu d'afficher
    die("Erreur de connexion à la BDD : " . $e->getMessage());
}
