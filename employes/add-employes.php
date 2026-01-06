<?php
require_once __DIR__ . '/../fonctions.php';
require_once __DIR__ . '/../connexiondb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['envoyer'])) {

    $nom           = nettoyer($_POST['nom']);
    $prenom        = nettoyer($_POST['prenom']);
    $sexe          = nettoyer($_POST['sexe']);
    $service       = nettoyer($_POST['service']);
    $date_embauche = nettoyer($_POST['date_embauche']);
    $salaire       = nettoyer($_POST['salaire']);

    ajoutEmploye($pdo, $nom, $prenom, $sexe, $service, $date_embauche, $salaire);

    redirect('/?page=list-employes');
}

require_once PATH_PROJET . '/views/employes/add-employes-view.php';