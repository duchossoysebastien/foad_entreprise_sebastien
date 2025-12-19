<?php
include dirname(__DIR__) . '/fonctions.php';
require dirname(__DIR__) . '/connexiondb.php'; 

$idSuppemploye = $_GET['id'] ?? null;

if (! is_numeric($idSuppemploye)  ) {
    dd("Cet employe n'existe pas !!!");
}

$suppResultemploye =supprimerEmploye($pdo,$idSuppemploye);

if ($suppResultemploye) {
     redirect('/employes/list-employes.php');
}