<?php
if (!function_exists('getEmployes')) {
    require_once __DIR__ . '/../fonctions.php';
    require_once __DIR__ . '/../connexiondb.php';
}
$employes = getEmployes($pdo);

require_once __DIR__ . '/../views/employes/list-employes-view.php';