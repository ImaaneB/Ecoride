<?php

// =========================
// CONFIGURATION BASE DE DONNÉES
// =========================

$host   = 'localhost';
$dbname = 'ecoride_db';
$user   = 'root';
$pass   = '';

// =========================
// CONNEXION PDO
// =========================

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
