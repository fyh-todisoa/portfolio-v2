<?php

/**
 * Point d'entrée de l'application
 * Toutes les requêtes HTTP passent par ce fichier
 */

declare(strict_types=1);

// Chemins absolus
define('BASE_PATH',   dirname(__DIR__));
define('PUBLIC_PATH', __DIR__);

// Chargement de l'autoloader
require BASE_PATH . '/app/Core/autoload.php';

// Chargement de la configuration
$appConfig = require BASE_PATH . '/config/app.php';

// URL de base définie par la configuration, jamais par l'en-tête Host
$baseUrl = rtrim($appConfig['base_url'], '/');
if (!filter_var($baseUrl, FILTER_VALIDATE_URL) || !preg_match('~^https?://~i', $baseUrl)) {
    throw new RuntimeException('APP_URL doit être une URL HTTP ou HTTPS valide.');
}
define('BASE_URL', $baseUrl);
define('ASSETS_URL', BASE_URL . '/assets');

// Configuration du fuseau horaire
date_default_timezone_set($appConfig['timezone']);

// Affichage des erreurs selon l'environnement
if ($appConfig['env'] === 'development') {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
    ini_set('log_errors', '1');
    ini_set('error_log', BASE_PATH . '/storage/logs/php_errors.log');
}

// Démarrage de la session
$forwardedProto = strtolower(trim(explode(',', $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')[0]));
$isHttps = (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off')
    || $forwardedProto === 'https';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Headers de sécurité
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
// X-XSS-Protection est déprécié — remplacé par Content-Security-Policy
header('Referrer-Policy: strict-origin-when-cross-origin');
// Content Security Policy
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com; font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com; img-src 'self' data: https:; connect-src 'self'; frame-ancestors 'none';");
// Permissions Policy
header("Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()");
// HSTS (uniquement en HTTPS)
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');
}
// Supprimer X-XSS-Protection obsolète, remplacé par CSP
// header('X-XSS-Protection: 1; mode=block'); // déprécié

// Lancement de l'application avec gestion globale des exceptions
try {
    $app = new App\Core\App();
    $app->run();
} catch (\Throwable $e) {
    error_log('[App] Uncaught exception: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    if ($appConfig['env'] === 'development') {
        echo '<pre>' . htmlspecialchars((string)$e, ENT_QUOTES, 'UTF-8') . '</pre>';
    } else {
        $error500 = BASE_PATH . '/app/Views/errors/500.php';
        if (file_exists($error500)) {
            require $error500;
        } else {
            echo '<h1>Erreur interne — 500</h1>';
        }
    }
}
