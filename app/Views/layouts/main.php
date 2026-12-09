<?php
use App\Core\Security;
$csrf = Security::generateCsrfToken();
$seo  = $seo ?? [];
$profile = $profile ?? [];
$profileInfo = $profile['info'] ?? [];
$telephone = preg_replace('/\D+/', '', $profileInfo['phone'] ?? '262349421965');
$pageTitle = $page_title ?? 'Portfolio — Randrianary Todisoa Fikasana';

// URL de base
$base = rtrim(BASE_URL, '/');
$assetBase = rtrim((string)(parse_url(BASE_URL, PHP_URL_PATH) ?: ''), '/');
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- SEO -->
    <title><?= Security::escape($pageTitle) ?></title>
    <meta name="description" content="<?= Security::escape($seo['description'] ?? 'Portfolio professionnel de Randrianary Todisoa Fikasana') ?>">
    <meta name="keywords"    content="<?= Security::escape($seo['keywords']    ?? '') ?>">
    <meta name="author"      content="<?= Security::escape($seo['author']      ?? 'Randrianary Todisoa Fikasana') ?>">
    <meta name="robots"      content="index, follow">
    <link rel="canonical"    href="<?= $base ?>/">

    <!-- Open Graph -->
    <meta property="og:type"        content="website">
    <meta property="og:url"         content="<?= $base ?>/">
    <meta property="og:title"       content="<?= Security::escape($pageTitle) ?>">
    <meta property="og:description" content="<?= Security::escape($seo['description'] ?? '') ?>">
    <?php if (!empty($seo['og_image'])): ?>
    <meta property="og:image"       content="<?= $base . Security::escape($seo['og_image']) ?>">
    <?php endif; ?>
    <meta property="og:locale"      content="fr_MG">

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="128x128" href="<?= Security::escape($assetBase) ?>/assets/images/favicon-photo.png?v=4">
    <link rel="shortcut icon" type="image/png" href="<?= Security::escape($assetBase) ?>/assets/images/favicon-photo.png?v=4">
    <link rel="apple-touch-icon" href="<?= Security::escape($assetBase) ?>/assets/images/favicon-photo.png?v=4">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600&family=Manrope:wght@300;400;500;600;700;800&display=swap">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
          integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
          crossorigin="anonymous" referrerpolicy="no-referrer">

    <!-- Feuilles de style -->
    <link rel="stylesheet" href="<?= Security::escape($assetBase) ?>/assets/css/style.css?v=5.4">
    <link rel="stylesheet" href="<?= Security::escape($assetBase) ?>/assets/css/animations.css?v=4.2">
    <link rel="stylesheet" href="<?= Security::escape($assetBase) ?>/assets/css/enhancements.css?v=5.5">
    <link rel="stylesheet" href="<?= Security::escape($assetBase) ?>/assets/css/nova-components.css?v=4.0">
    <link rel="stylesheet" href="<?= Security::escape($assetBase) ?>/assets/css/responsive.css?v=5.3">
    <link rel="stylesheet" href="<?= Security::escape($assetBase) ?>/assets/css/print.css?v=4.1" media="print">


    <!-- Données globales pour JavaScript -->
    <script>
        window.APP = {
            baseUrl: '<?= $base ?>',
            csrfToken: '<?= $csrf ?>'
        };
    </script>

    <!-- Twitter Card -->
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="<?= Security::escape($pageTitle) ?>">
    <meta name="twitter:description" content="<?= Security::escape($seo['description'] ?? '') ?>">
    <?php if (!empty($seo['og_image'])): ?>
    <meta name="twitter:image"       content="<?= $base . Security::escape($seo['og_image']) ?>">
    <?php endif; ?>

    <!-- Données structurées JSON-LD -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Person",
      "name": "Randrianary Todisoa Fikasana",
      "givenName": "Todisoa Fikasana",
      "familyName": "Randrianary",
      "jobTitle": "Assistant Administratif & Gestion Informatique",
      "description": "Étudiant en L2 Informatique, spécialisé en bureautique, gestion documentaire et développement web à Imerintsiatosika, Madagascar.",
      "email": "contact.todisoa@gmail.com",
      "telephone": "+<?= Security::escape($telephone) ?>",
      "url": "<?= $base ?>",
      "image": "<?= $base ?>/assets/images/profile.png",
      "address": {
        "@type": "PostalAddress",
        "addressLocality": "Imerintsiatosika",
        "addressCountry": "MG"
      },
      "sameAs": [
        "https://github.com/fyh-todisoa",
        "https://facebook.com/todisoafikasana"
      ],
      "alumniOf": {
        "@type": "CollegeOrUniversity",
        "name": "Université FJKM Ravelojaona",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Arivonimamo",
          "addressCountry": "MG"
        }
      }
    }
    </script>
</head>
<body>

<!-- Barre de lecture -->
<div id="reading-progress" role="progressbar" aria-label="Progression de lecture" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>

<!-- Overlay mobile navigation -->
<div class="nav-overlay" id="navOverlay" aria-hidden="true"></div>

<!-- Navigation -->
<?php require BASE_PATH . '/app/Views/partials/navigation.php'; ?>

<!-- Contenu principal -->
<main id="main-content" role="main">
    <?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>
    <?= $content ?>
</main>

<!-- Footer -->
<?php require BASE_PATH . '/app/Views/partials/footer.php'; ?>

<!-- Bouton retour en haut -->
<a href="#" class="back-to-top" id="backToTop" aria-label="Retour en haut de la page" title="Retour en haut">
    <i class="fas fa-chevron-up" aria-hidden="true"></i>
</a>

<!-- Lightbox Projets -->
<div class="lightbox" id="projectLightbox" role="dialog" aria-modal="true" aria-labelledby="lightboxTitle" aria-hidden="true">
    <div class="lightbox__backdrop" id="lightboxBackdrop"></div>
    <div class="lightbox__content">
        <button type="button" class="lightbox__close" id="lightboxClose" aria-label="Fermer l'aperçu">
            <i class="fas fa-times" aria-hidden="true"></i>
        </button>
        <img src="" alt="" class="lightbox__img" id="lightboxImg">
        <p class="lightbox__caption" id="lightboxTitle"></p>
    </div>
</div>

<!-- Modale Détails Projet ("En savoir plus") -->
<div class="project-modal" id="projectDetailModal" role="dialog" aria-modal="true" aria-labelledby="projectModalTitle" aria-hidden="true">
    <div class="project-modal__backdrop" id="projectModalBackdrop"></div>
    <div class="project-modal__dialog">
        <button type="button" class="project-modal__close" id="projectModalClose" aria-label="Fermer la présentation du projet">
            <i class="fas fa-times" aria-hidden="true"></i>
        </button>
        <div class="project-modal__media" id="projectModalMedia"></div>
        <div class="project-modal__body">
            <span class="project-modal__category" id="projectModalCategory"></span>
            <h3 class="project-modal__title" id="projectModalTitle"></h3>
            <div class="project-modal__role" id="projectModalRole"></div>

            <div class="project-modal__section">
                <h4>Présentation du projet</h4>
                <div class="project-modal__desc" id="projectModalDesc"></div>
            </div>

            <div class="project-modal__section" id="projectModalFeaturesWrap">
                <h4>Fonctionnalités principales</h4>
                <ul class="project-modal__features" id="projectModalFeatures"></ul>
            </div>

            <div class="project-modal__section" id="projectModalTechWrap">
                <h4>Technologies utilisées</h4>
                <div class="project-modal__tech" id="projectModalTech"></div>
            </div>

            <div class="project-modal__objective" id="projectModalObjectiveWrap">
                <strong>Objectif du projet :</strong>
                <span id="projectModalObjective"></span>
            </div>

            <div class="project-modal__actions" id="projectModalActions"></div>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script src="<?= Security::escape($assetBase) ?>/assets/js/main.js?v=5.3"></script>
<script src="<?= Security::escape($assetBase) ?>/assets/js/contact.js?v=5.2"></script>

</body>
</html>
