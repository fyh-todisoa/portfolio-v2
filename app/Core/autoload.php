<?php

/**
 * Autoloader PSR-4 natif — sans Composer
 * Charge automatiquement les classes à la demande
 */
spl_autoload_register(function (string $class): void {
    // Préfixe de namespace de base
    $prefix    = 'App\\';
    $baseDir   = BASE_PATH . '/app/';

    // Vérifier que la classe appartient au namespace App
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    // Construire le chemin du fichier
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});
