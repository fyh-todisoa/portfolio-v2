<?php
use App\Core\Security;
$base = rtrim(BASE_URL, '/');
?>

<header class="nav" id="mainNav" role="banner">
    <div class="nav__inner">

        <!-- Logo -->
        <a href="<?= $base ?>/" class="nav__logo" aria-label="Accueil — Randrianary Todisoa Fikasana">
            <span class="nav__logo-name">Randrianary<em style="font-style:italic;font-weight:300"> Todisoa</em></span>
            <span class="nav__logo-title">Asst. Admin. &amp; Informatique</span>
        </a>

        <!-- Menu principal -->
        <nav aria-label="Navigation principale">
            <ul class="nav__menu" id="navMenu" role="list">
                <li><a href="#accueil"     class="nav__link" data-section="accueil">Accueil</a></li>
                <li><a href="#apropos"     class="nav__link" data-section="apropos">À propos</a></li>
                <li><a href="#competences" class="nav__link" data-section="competences">Compétences</a></li>
                <li><a href="#experience"  class="nav__link" data-section="experience">Expérience</a></li>
                <li><a href="#projets"     class="nav__link" data-section="projets">Projets</a></li>
                <li><a href="#formation"   class="nav__link" data-section="formation">Formation</a></li>
                <li><a href="#langues"     class="nav__link" data-section="langues">Langues</a></li>
                <li><a href="#contact"     class="nav__link" data-section="contact">Contact</a></li>
            </ul>
        </nav>

        <!-- CTA -->
        <div class="nav__cta">
            <a href="#contact" class="nav__contact-btn" aria-label="Me contacter">
                Me contacter
            </a>
            <button class="nav__toggle" id="navToggle"
                    aria-label="Ouvrir le menu"
                    aria-expanded="false"
                    aria-controls="navMenu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>

    </div>

    <!-- Barre de progression navigation -->
    <div class="nav__progress" id="navProgress" aria-hidden="true"></div>

</header>
