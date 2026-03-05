<?php
/**
 * Point d'entrée de l'application
 * Touche Pas Au Klaxon - Application MVC PHP
 * 
 * @author Fabrice Manho
 * @date 2026-03-03
 */

// Configuration des erreurs en développement
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Démarrage de la session
session_start();

// Définition des constantes
define('ROOT', dirname(__DIR__));

// Chargement de l'autoloader Composer
require_once ROOT . '/vendor/autoload.php';

// Chargement du routeur
require_once ROOT . '/Router.php';

// Dispatch des routes
$router = new Router();
$router->dispatch();