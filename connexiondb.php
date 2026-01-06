<?php
require_once __DIR__ . '/config.php'; // chemin absolu

// Paramètres de connexion à MySQL
$host = '127.0.0.1';      // ou 'localhost'
$dbname = 'entreprise'; // remplace par le nom réel
$user = 'root';            // utilisateur MySQL
$pass = '';                // mot de passe MySQL (vide par défaut pour WAMP)

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4", // charset correct
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // pour voir les erreurs PDO
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("Impossible de se connecter à la base de donnée !<br>" . $e->getMessage());
}
