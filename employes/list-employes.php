<?php
require_once __DIR__ . '/../fonctions.php';
require_once __DIR__ . '/../connexiondb.php';

$employeArray = listerEmployes($pdo);

include PATH_PROJET . '/views/employes/list-employes-view.php';