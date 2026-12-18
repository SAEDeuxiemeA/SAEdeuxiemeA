<?php

/**
 * Démarre la session PHP, puis délègue le traitement de la requête
 * au routeur.
 */
    session_start();
    require_once __DIR__ . '/../src/autoloader.php';
    autoloader::register();
    require_once __DIR__ . '/../src/router.php';

    $routeur = new router();
    $routeur->routerRequete();