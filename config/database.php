<?php

// PDO connection to the veillehub database

$host = '127.0.0.1';
$port = '3307'; // docker exposes container 3306 on host 3307
$dbname = 'veillehub';
$user = 'root';
$pass = 'wardi';

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Erreur : impossible de se connecter à la base de données. Vérifiez que le conteneur veillehub-db est démarré.');
}

