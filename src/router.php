<?php

class router
{
    //toutes les routes possibles qui peuvent être acceder par l'utilisateur
    const ROUTES_AVAIL = [
        'home' => 'ControllerHome',
        'practice' => 'ControllerPractice',
        'createacc' => 'ControllerCreateAcc',
        'legal' => 'ControllerLegal',
        'login' => 'ControllerLogin',
        'password' => 'ControllerPassword',
        'confidentiality' => 'ControllerConfidentiality',
        'reset' => 'ControllerReset',
        'profile' => 'ControllerProfile',
        'settings' => 'ControllerSettings',
        'leaderboard' => 'ControllerLeaderboard',
        'social'=> 'ControllerSocial',
    ];

    //routes par défaut
    const ROUTES_DEFAULT = 'home';
    const ACTION_DEFAULT = 'index';

    //fonction qui ramène qui vérifie si une page existe et que l'action de cette page éxiste et les appels.
    public function routerRequete(): void
    {
        $page = $_GET['page'] ?? self::ROUTES_DEFAULT;
        $action = $_GET['action'] ?? self::ACTION_DEFAULT;

        if (!array_key_exists($page, self::ROUTES_AVAIL)) {
            $page = self::ROUTES_DEFAULT;
        }
        $controller = self::ROUTES_AVAIL[$page];
        $file = __DIR__ . '/controller/' . $controller . '.php';

        require_once $file;
        $class = 'controller\\' . $controller;
        $controller = new $class();

        if (!method_exists($controller, $action)) {
            $action = self::ACTION_DEFAULT;
        }
        $controller -> $action();
    }
}
