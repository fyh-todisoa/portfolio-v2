<?php
use App\Core\Security;
$base    = rtrim(BASE_URL, '/');
$profile = $profile ?? [];
$info    = $profile['info'] ?? [];
?>

<footer class="footer" role="contentinfo">
    <div class="footer__sep"></div>
    <div class="container">

        <div class="footer__main">

            <!-- Marque -->
            <div class="footer__brand">
                <div class="footer__name">Randrianary Todisoa Fikasana</div>
                <div class="footer__title">Assistant Administratif &amp; Gestion Informatique</div>
                <p class="footer__tagline">
                    Organisé, rigoureux et opérationnel sur les outils numériques.
                    Disponible pour un stage de 3 mois.
                </p>
            </div>

            <!-- Navigation secondaire -->
            <nav class="footer__nav" aria-label="Navigation secondaire">
                <div class="footer__nav-title">Navigation</div>
                <a href="#accueil"     class="footer__nav-link">Accueil</a>
                <a href="#apropos"     class="footer__nav-link">À propos</a>
                <a href="#competences" class="footer__nav-link">Compétences</a>
                <a href="#experience"  class="footer__nav-link">Expérience</a>
                <a href="#projets"     class="footer__nav-link">Projets</a>
                <a href="#formation"   class="footer__nav-link">Formation</a>
                <a href="#langues"     class="footer__nav-link">Langues</a>
                <a href="#contact"     class="footer__nav-link">Contact</a>
            </nav>

            <!-- Coordonnées -->
            <div class="footer__contact">
                <div class="footer__contact-title">Contact</div>
                <div class="footer__contact-items">

                    <div class="footer__contact-item">
                        <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                        <span><?= Security::escape($info['location'] ?? 'Imerintsiatosika, Madagascar') ?></span>
                    </div>

                    <?php if (!empty($info['email']) && $info['email'] !== 'todisoa.fikasana@example.com'): ?>
                    <div class="footer__contact-item">
                        <i class="fas fa-envelope" aria-hidden="true"></i>
                        <a href="mailto:<?= Security::escape($info['email']) ?>">
                            <?= Security::escape($info['email']) ?>
                        </a>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($info['whatsapp'])): ?>
                    <div class="footer__contact-item">
                        <i class="fab fa-whatsapp" aria-hidden="true"></i>
                        <a href="https://wa.me/<?= Security::escape(preg_replace('/\D+/', '', $info['whatsapp'])) ?>" target="_blank" rel="noopener noreferrer">
                            <?= Security::escape($info['whatsapp']) ?>
                        </a>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($info['github'])): ?>
                    <div class="footer__contact-item">
                        <i class="fab fa-github" aria-hidden="true"></i>
                        <a href="<?= Security::escape($info['github']) ?>" target="_blank" rel="noopener noreferrer">
                            GitHub
                        </a>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($info['facebook'])): ?>
                    <div class="footer__contact-item">
                        <i class="fab fa-facebook" aria-hidden="true"></i>
                        <a href="<?= Security::escape($info['facebook']) ?>" target="_blank" rel="noopener noreferrer">
                            Facebook
                        </a>
                    </div>
                    <?php endif; ?>

                </div>
            </div>

        </div><!-- .footer__main -->

        <div class="footer__bottom">
            <p class="footer__copyright">
                &copy; <span id="footerYear"><?= date('Y') ?></span>
                <span class="footer__copy-em">Randrianary Todisoa Fikasana</span>
                &mdash; Tous droits réservés.
            </p>
            <div class="footer__links">
                <a href="<?= $base ?>/cv">Télécharger CV</a>
                <a href="#contact">Contact</a>
            </div>
        </div>

    </div><!-- .container -->
</footer>
