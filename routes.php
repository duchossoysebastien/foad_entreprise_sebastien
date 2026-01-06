<?php
// Déterminer la page à inclure
$page = $_GET['page'] ?? 'home';

// Map des pages disponibles (CONTROLEURS)
$routes = [
    'home'          => 'views/home.php',
    'list-employes' => 'employes/list-employes.php',
    'add-employes'  => 'employes/add-employes.php',
    'edit-employes' => 'employes/edit-employes.php',
    'del-employes'  => 'employes/del-employes.php',
];



// Sécurité
if (!isset($routes[$page])) {
    $page = 'home';
}

// Layout
require_once __DIR__ . '/views/partials/header.php';
require_once __DIR__ . '/views/partials/nav.php';
require_once __DIR__ . '/' . $routes[$page];
require_once __DIR__ . '/views/partials/footer.php';
