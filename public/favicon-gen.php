<?php
define('BASE_PATH', dirname(__DIR__));
define('PUBLIC_PATH', __DIR__);

$appConfig = require BASE_PATH . '/config/app.php';
if (PHP_SAPI !== 'cli' && ($appConfig['env'] ?? 'production') !== 'development') {
    http_response_code(403);
    exit('Accès interdit en production.');
}

if (!function_exists('imagecreatetruecolor')) {
    die('Extension GD manquante dans PHP. Activez extension=gd dans php.ini.');
}

$source = PUBLIC_PATH . '/assets/images/profile.png';
$dest   = PUBLIC_PATH . '/assets/images/favicon-photo.png';

if (!file_exists($source)) {
    die('Photo de profil introuvable.');
}

require_once BASE_PATH . '/app/Core/FaviconGenerator.php';

if (!\App\Core\FaviconGenerator::generate($source, $dest)) {
    die('Impossible de générer le favicon.');
}

echo "Favicon photo généré avec succès : <a href='/portfolio/public/assets/images/favicon-photo.png'>favicon-photo.png</a>";
