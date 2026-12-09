<?php

// Chargement des variables d'environnement depuis .env
$envFile = dirname(__DIR__) . '/.env';

if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        if (!str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);

        // Ne jamais remplacer une variable fournie par l'hébergeur
        if (
            !isset($_ENV[$key]) &&
            !isset($_SERVER[$key]) &&
            getenv($key) === false
        ) {
            $_ENV[$key] = $value;
            putenv("$key=$value");
        }
    }
}

// Récupération des variables fournies par l'hébergement
$envKeys = [
    'APP_ENV',
    'APP_URL',
    'APP_SECRET_KEY',
    'TRUSTED_PROXIES',
    'SMTP_HOST',
    'SMTP_PORT',
    'SMTP_ENCRYPTION',
    'SMTP_USER',
    'SMTP_PASS',
    'SMTP_FROM_NAME',
    'SMTP_FROM_EMAIL',
    'SMTP_TO_EMAIL',
];

foreach ($envKeys as $key) {
    if (!isset($_ENV[$key])) {
        $value = $_SERVER[$key] ?? getenv($key);

        if ($value !== false && $value !== null) {
            $_ENV[$key] = (string) $value;
        }
    }
}

return [
    'name'        => 'Portfolio — Randrianary Todisoa Fikasana',
    'description' => 'Portfolio professionnel d\'Assistant Administratif & Gestion Informatique',
    'version'     => '1.0.0',
    'locale'      => 'fr_MG',
    'charset'     => 'UTF-8',
    'timezone'    => 'Indian/Antananarivo',

    'env' => $_ENV['APP_ENV'] ?? 'production',

    'app_secret_key' => $_ENV['APP_SECRET_KEY'] ?? '',

    'base_url' => rtrim(
        (($_ENV['APP_URL'] ?? '') ?: 'http://localhost/portfolio/public'),
        '/'
    ),

    'trusted_proxies' => array_values(
        array_filter(
            array_map(
                'trim',
                explode(',', $_ENV['TRUSTED_PROXIES'] ?? '')
            )
        )
    ),

    'seo' => [
        'title'       => 'Randrianary Todisoa Fikasana',
        'description' => 'Portfolio professionnel de Randrianary Todisoa Fikasana, étudiant en L2 Informatique, spécialisé en bureautique, gestion documentaire et gestion informatique à Imerintsiatosika, Madagascar.',
        'keywords'    => 'assistant administratif, gestion informatique, bureautique, Madagascar, Imerintsiatosika, stage, PHP, développement web, Randrianary Todisoa',
        'author'      => 'Randrianary Todisoa Fikasana',
        'og_image'    => '/assets/images/profile.png',
        'twitter'     => '',
    ],

    'smtp' => [
        'host'       => $_ENV['SMTP_HOST'] ?? 'smtp.gmail.com',
        'port'       => (int)($_ENV['SMTP_PORT'] ?? 587),
        'encryption' => $_ENV['SMTP_ENCRYPTION'] ?? 'tls',
        'username'   => $_ENV['SMTP_USER'] ?? '',
        'password'   => $_ENV['SMTP_PASS'] ?? '',
        'from_name'  => $_ENV['SMTP_FROM_NAME'] ?? 'Portfolio Todisoa',
        'from_email' => $_ENV['SMTP_FROM_EMAIL'] ?? '',
        'to_email'   => $_ENV['SMTP_TO_EMAIL'] ?? '',
    ],

    'mail_fallback_log' => true,
];
