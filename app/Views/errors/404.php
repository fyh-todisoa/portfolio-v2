<?php
http_response_code(404);
$base = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page introuvable — Portfolio Todisoa</title>
    <link rel="icon" type="image/png" sizes="128x128" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/assets/images/favicon-photo.png?v=4">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;600&family=Manrope:wght@400;600&display=swap">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Manrope', sans-serif;
            background: #111827;
            color: #F4F7F6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .error-wrap { text-align: center; max-width: 480px; }
        .error-code {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(5rem, 20vw, 9rem);
            font-weight: 300;
            color: #2DD4BF;
            line-height: 1;
            margin-bottom: 1rem;
        }
        .error-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 600;
            color: #FFFFFF;
            margin-bottom: 1rem;
        }
        .error-text {
            color: #9CA3AF;
            margin-bottom: 2rem;
            line-height: 1.7;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .85rem 1.85rem;
            background: #0F766E;
            color: #FFFFFF;
            border-radius: 9999px;
            font-size: .9rem;
            font-weight: 600;
            text-decoration: none;
            transition: background .3s, transform .2s;
        }
        .btn:hover { background: #115E59; transform: translateY(-2px); }
    </style>
</head>
<body>
    <div class="error-wrap">
        <div class="error-code">404</div>
        <h1 class="error-title">Page introuvable</h1>
        <p class="error-text">
            La page que vous recherchez n'existe pas ou a été déplacée.<br>
            Retournez à l'accueil pour explorer le portfolio.
        </p>
        <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/" class="btn">
            ← Retour à l'accueil
        </a>
    </div>
</body>
</html>
