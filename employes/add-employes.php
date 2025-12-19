<?php
include dirname(__DIR__) . '/fonctions.php';
require dirname(__DIR__) . '/connexiondb.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['envoyer'])) {

    $nom = nettoyer($_POST['nom']);
    $prenom = nettoyer($_POST['prenom']);
    $sexe = nettoyer($_POST['sexe']);
    $service = nettoyer($_POST['service']);
    $date_embauche = nettoyer($_POST['date_embauche']);
    $salaire = nettoyer($_POST['salaire']);

     $employeInserted = ajoutemploye($pdo, $nom, $prenom, $sexe, $service, $date_embauche, $salaire);

    $employeInserted = getLastInsertId($pdo);

    if ($employeInserted) {
        redirect('/employes/list-employes.php');
    }
}

include PATH_PROJET . '/views/employes/add-employes-view.php';