<?php
// config/db.php

$host = 'localhost';
$port = '3306'; // Le port MySQL par défaut de MAMP
$dbname = 'upc_vote';
$username = 'root'; 
$password = 'root'; // 'root' sur MAMP

try {
   
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", 
        $username, 
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}