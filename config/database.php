<?php
// config/database.php

$host = 'localhost';
$db   = 'gestion_quincaillerie';
$user = 'root';
$pass = ''; // Si tu es sur Mac avec MAMP, remplace par 'root'
$charset = 'utf8mb4';

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
    // C'est cette variable EXACTE ($pdo) que index.php réclame
    $pdo = new PDO($dsn, $user, $pass, $options); 
} catch (\PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}  
<?php // Connexion BDD par kagal304 ?> 
