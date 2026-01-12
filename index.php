<?php
/**
 * Point d'entrée unique - Routeur centralisé
 */

// Charger la configuration
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/autoload.php';
require_once __DIR__ . '/helpers/functions.php';

// Charger le routeur
require_once __DIR__ . '/core/Router.php';

// Créer et dispatcher le routeur
$router = new Router();
$router->dispatch();
