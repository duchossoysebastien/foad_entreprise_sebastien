<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

define("PATH_PROJET", __DIR__); 
define("WEB_ROOT", "http://localhost/foad_entreprise_sebastien");  

function dg($data)
{
    echo '<pre style="background-color:black; color:white;padding: 1rem;">';
    var_dump($data);
    echo '</pre>';
}

function dd($data)
{
    echo '<pre style="background-color:black; color:white;padding: 1rem;">';
    var_dump($data);
    echo '</pre>';
    die();
}

function listerEmployes($pdo)
{
    $sql = "SELECT * FROM employes ORDER BY id_employes DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $employes = $stmt->fetchAll();
    return $employes;
}

function getEmploye($pdo, $idParam) {
    $sql = "SELECT * FROM employes WHERE id_employes = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id' => $idParam
    ]);
    $employe = $stmt->fetch();
    return $employe;
}

function ajoutEmploye($pdo,$nomParam, $prenomParam, $sexParam, $serviceParam, $dateEmbParam, $salaireParam ){  
    $sql = "INSERT INTO employes (nom,prenom,sexe,service,date_embauche,salaire) VALUES (:nom,:prenom,:sexe,:service,:date_embauche,:salaire)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nom'             => $nomParam,
        ':prenom'          => $prenomParam,
        ':sexe'            => $sexParam,
        ':service'         => $serviceParam,
        ':date_embauche'   => $dateEmbParam,
        ':salaire'         => $salaireParam
    ]);
}

function updateEmploye($pdo,$nomParam, $prenomParam, $sexParam, $serviceParam, $dateEmbParam, $salaireParam,$idParam){
    $sql = "UPDATE employes SET nom = :nom, prenom = :prenom, sexe = :sexe, service = :service, date_embauche = :date_embauche, salaire = :salaire WHERE id_employe = :id";
    $stmt = $pdo->prepare($sql);
    $updateBool = $stmt->execute([
        ':nom'             => $nomParam,
        ':prenom'          => $prenomParam,
        ':sexe'            => $sexParam,
        ':service'         => $serviceParam,
        ':date_embauche'   => $dateEmbParam,
        ':salaire'         => $salaireParam,
        ':id'              => $idParam
    ]);
    return $updateBool;
}

function supprimerEmploye($pdo, $id)
{
    $stm = $pdo->prepare("DELETE FROM employes where id_employes = :id");
    $stm->bindParam(':id', $id, PDO::PARAM_INT);
    $suppResult = $stm->execute();
    return $suppResult;
}

function getLastInsertId($pdo) {
        $sql = "SELECT LAST_INSERT_ID()";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $last_insert_id = $stmt->fetch();
        return $last_insert_id;
}

function nettoyer($dataParam) {
    $data = trim($dataParam);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

function createDatabase($pdo,$sqlfile) {
    $query = file_get_contents($sqlfile);
    $pdo->exec($query);
}

function redirect($url) {
    header("Location: " . WEB_ROOT . $url);
    exit;
}