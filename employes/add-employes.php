<?php
require_once __DIR__ . '/../fonctions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['envoyer'])) {
    $nom = nettoyer($_POST['nom']);
    $prenom = nettoyer($_POST['prenom']);
    $sexe = nettoyer($_POST['sexe']);
    $service = nettoyer($_POST['service']);
    $date_embauche = nettoyer($_POST['date_embauche']);
    $salaire = nettoyer($_POST['salaire']);

    if (addEmploye($pdo, $nom, $prenom, $sexe, $service, $date_embauche, $salaire)) {
        redirect('/employes/list-employes.php');
    } else {
        echo "Erreur lors de l'ajout de l'employé.";
    }
}

include PATH_PROJET . '/views/employes/add-employes-view.php';
