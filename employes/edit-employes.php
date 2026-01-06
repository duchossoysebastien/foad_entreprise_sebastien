<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../fonctions.php';

$id = $_GET['id'] ?? null;

if (!$id || !ctype_digit($id)) {
    die('Employé invalide');
}

$id = (int) $id;

// Récupération de l'employé
$employe = getEmploye($pdo, $id);

if (!$employe) {
    die('Employé non trouvé');
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom           = nettoyer($_POST['nom'] ?? '');
    $prenom        = nettoyer($_POST['prenom'] ?? '');
    $sexe          = nettoyer($_POST['sexe'] ?? '');
    $service       = nettoyer($_POST['service'] ?? '');
    $date_embauche = nettoyer($_POST['date_embauche'] ?? '');
    $salaire       = nettoyer($_POST['salaire'] ?? '');

    if (updateEmploye($pdo, $id, $nom, $prenom, $sexe, $service, $date_embauche, $salaire)) {
        redirect('index.php?page=list-employes');
    } else {
        $error = "Erreur lors de la mise à jour.";
    }
}

// Vue
require_once PATH_PROJET . '/views/employes/edit-employes-view.php';
