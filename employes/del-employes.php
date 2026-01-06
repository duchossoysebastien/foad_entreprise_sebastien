<?php
require_once __DIR__ . '/../fonctions.php';

$id = $_GET['id'] ?? null;
if (empty($id) || !ctype_digit($id)) {
    echo "Employé invalide.";
    exit;
}

$employe = getEmploye($pdo, $id);
if (!$employe) {
    echo "Employé non trouvé.";
    exit;
}

if (supprimerEmploye($pdo, $id)) {
    redirect('/employes/list-employes.php');
} else {
    echo "Erreur lors de la suppression.";
}

include PATH_PROJET . '/views/employes/del-employes-view.php';