<?php
require_once __DIR__ . '/connexiondb.php';


function dd($var) {
    echo '<pre>';
    var_dump($var);
    echo '</pre>';
    die();
}

function nettoyer($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function addEmploye(PDO $pdo, $nom, $prenom, $sexe, $service, $date_embauche, $salaire) {
    $sql = "INSERT INTO employes (nom, prenom, sexe, service, date_embauche, salaire)
            VALUES (:nom, :prenom, :sexe, :service, :date_embauche, :salaire)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':sexe' => $sexe,
        ':service' => $service,
        ':date_embauche' => $date_embauche,
        ':salaire' => $salaire,
    ]);
}

function getEmployes(PDO $pdo) {
    $stmt = $pdo->query("SELECT * FROM employes ORDER BY id_employes DESC");
    return $stmt->fetchAll();
}

function getEmploye(PDO $pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM employes WHERE id_employes = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

function updateEmploye(PDO $pdo, $id, $nom, $prenom, $sexe, $service, $date_embauche, $salaire) {
    $sql = "UPDATE employes
            SET nom = :nom, prenom = :prenom, sexe = :sexe, service = :service,
                date_embauche = :date_embauche, salaire = :salaire
            WHERE id_employes = :id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':sexe' => $sexe,
        ':service' => $service,
        ':date_embauche' => $date_embauche,
        ':salaire' => $salaire,
        ':id' => $id,
    ]);
}

function supprimerEmploye(PDO $pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM employes WHERE id_employes = :id");
    return $stmt->execute([':id' => $id]);
}
