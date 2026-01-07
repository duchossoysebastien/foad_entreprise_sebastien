<?php

require __DIR__ . '/config.php';
require __DIR__ . '/fonctions.php';
require __DIR__ . '/routes.php';

$pageFiltre = filter_input(INPUT_GET, 'page', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$page = trim($pageFiltre ?? 'home');

if (!array_key_exists($page, $routes)) {
    abort404();
}

require $routes[$page];
die();