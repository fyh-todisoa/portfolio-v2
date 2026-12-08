<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erreur serveur — 500</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #111827;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem;
            color: rgba(255,255,255,.5);
        }
        h1 { font-size: 2rem; color: #fff; margin-bottom: 1rem; }
        p  { margin-bottom: 2rem; }
        a  { color: #2DD4BF; }
    </style>
</head>
<body>
    <div>
        <h1>Erreur interne — 500</h1>
        <p>Une erreur inattendue s'est produite. Veuillez réessayer ultérieurement.</p>
        <a href="<?= rtrim(BASE_URL ?? '/', '/') ?>/">← Retour à l'accueil</a>
    </div>
</body>
</html>
