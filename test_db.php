<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "entreprise.local";
$dbname = "entreprise";
$user = "root";
$pass = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "✅ Connexion réussie à la base de données";
} catch (PDOException $e) {
    echo "❌ Erreur : " . $e->getMessage();
}