<?php
use App\Core\Security;
$base  = rtrim(BASE_URL, '/');
$prof  = $profile ?? [];
$info  = $prof['info'] ?? [];
$about = $prof['about'] ?? [];
$langs = $prof['languages'] ?? [];
$photoPath = PUBLIC_PATH . ($prof['photo'] ?? '/assets/images/profile.png');
$photoUrl  = $base . Security::escape($prof['photo'] ?? '/assets/images/profile.png');
?>

<!-- ============================================================
     HERO — Style Nova : overline + grand titre + contacts sociaux
     ============================================================ -->
<section class="hero" id="accueil" aria-label="Présentation">

    <div class="hero__deco" aria-hidden="true">
        <div class="hero__deco-line hero__deco-line--1"></div>
        <div class="hero__deco-line hero__deco-line--2"></div>
        <div class="hero__deco-line hero__deco-line--3"></div>
    </div>
    <div class="hero__pattern" aria-hidden="true"></div>

    <div class="hero__inner">

        <!-- Colonne gauche : texte -->
        <div class="hero__content">

            <div class="hero__availability" role="status" aria-live="polite">
                <span class="hero__availability-dot" aria-hidden="true"></span>
                <span><?= Security::escape($info['availability'] ?? 'Disponible pour un stage de 3 mois') ?></span>
            </div>

            <!-- Overline style Nova -->
            <div class="hero__overline" aria-hidden="true">
                BUREAUTIQUE / INFORMATIQUE / GESTION
            </div>

            <h1 class="hero__name">
                <?= Security::escape($prof['lastname'] ?? 'Randrianary') ?><br>
                <em><?= Security::escape($prof['firstname'] ?? 'Todisoa Fikasana') ?></em>
            </h1>

            <div class="hero__title" role="doc-subtitle"
                 aria-label="Assistant Administratif &amp; Gestion Informatique">
                Assistant Administratif &amp; Gestion Informatique
            </div>

            <p class="hero__tagline">
                <?= Security::escape($prof['tagline'] ?? '') ?>
            </p>

            <div class="hero__contact-actions">
                <nav class="hero__socials" aria-label="Mes contacts">
                <?php if (!empty($info['facebook'])): ?>
                <a href="<?= Security::escape($info['facebook']) ?>" class="hero__social-link"
                   target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook">
                    <svg class="hero__social-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path fill="currentColor" d="M9.101 23.691v-7.98H6.627v-3.667h2.474v-1.58c0-4.085 1.848-5.978 5.858-5.978.401 0 .955.042 1.468.103a8.68 8.68 0 0 1 1.141.195v3.325a8.623 8.623 0 0 0-.653-.036 26.805 26.805 0 0 0-.733-.009c-.707 0-1.259.096-1.675.309a1.686 1.686 0 0 0-.679.622c-.258.42-.374.995-.374 1.752v1.297h3.919l-.386 2.103-.287 1.564h-3.246v8.245C19.396 23.238 24 18.179 24 12.044c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.628 3.874 10.35 9.101 11.647Z"/>
                    </svg>
                </a>
                <?php endif; ?>
                <?php if (!empty($info['whatsapp'])): ?>
                <a href="https://wa.me/<?= Security::escape(preg_replace('/\D+/', '', $info['whatsapp'])) ?>" class="hero__social-link"
                   target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" title="WhatsApp">
                    <svg class="hero__social-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path fill="currentColor" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>
                    </svg>
                </a>
                <?php endif; ?>
                <?php if (!empty($info['email'])): ?>
                <a href="mailto:<?= Security::escape($info['email']) ?>" class="hero__social-link"
                   aria-label="Gmail" title="Gmail">
                    <svg class="hero__social-icon hero__social-icon--gmail" viewBox="0 0 256 192" aria-hidden="true" focusable="false">
                        <path d="M58.1818182 192.049515V93.1404244L27.5066233 65.0770089 0 49.5040608V174.59497c0 9.658182 7.82545455 17.454545 17.4545455 17.454545h40.7272727Z" fill="#4285F4"/>
                        <path d="M197.818182 192.049515h40.727273c9.658181 0 17.454545-7.825454 17.454545-17.454545V49.5040608l-31.155585 17.8382159-27.026233 25.7981477v98.9090906Z" fill="#34A853"/>
                        <path d="m58.1818182 93.1404244-4.1740564-38.6471417 4.1740564-36.9892219L128 69.8676972l69.818182-52.3636364 4.669306 34.9919481-4.669306 40.6444155L128 145.504061 58.1818182 93.1404244Z" fill="#EA4335"/>
                        <path d="M197.818182 17.5040608v75.6363636l58.181818-43.6363636V26.2313335c0-21.58545453-24.64-33.89090907-41.890909-20.94545453L197.818182 17.5040608Z" fill="#FBBC04"/>
                        <path d="m0 49.5040608 26.7588051 20.0691038L58.1818182 93.1404244V17.5040608L41.8909091 5.28587897C24.6109091-7.65957557 0 4.64587897 0 26.2313335V49.5040608Z" fill="#C5221F"/>
                    </svg>
                </a>
                <?php endif; ?>
                <?php if (!empty($info['github'])): ?>
                <a href="<?= Security::escape($info['github']) ?>" class="hero__social-link"
                   target="_blank" rel="noopener noreferrer" aria-label="GitHub" title="GitHub">
                    <svg class="hero__social-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path fill="currentColor" d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/>
                    </svg>
                </a>
                <?php endif; ?>
                </nav>

                <a href="<?= $base ?>/cv" class="hero__cv-link" aria-label="Télécharger mon CV au format PDF" title="Télécharger mon CV">
                    <i class="fas fa-download" aria-hidden="true"></i>
                    <span>Télécharger mon CV</span>
                </a>
            </div>

            <!-- Stats style Nova : 4 chiffres en ligne -->
            <div class="hero__stats" aria-label="Chiffres clés">
                <div class="hero__stat">
                    <span class="hero__stat-number" data-count="<?= count($projects) ?>">0</span>
                    <span class="hero__stat-label">Projets présentés</span>
                </div>
                <div class="hero__stat-sep" aria-hidden="true"></div>
                <div class="hero__stat">
                    <span class="hero__stat-number" data-count="3">0</span>
                    <span class="hero__stat-label">Certifications</span>
                </div>
                <div class="hero__stat-sep" aria-hidden="true"></div>
                <div class="hero__stat">
                    <span class="hero__stat-number" data-count="1">0</span>
                    <span class="hero__stat-label">Expérience terrain</span>
                </div>
                <div class="hero__stat-sep" aria-hidden="true"></div>
                <div class="hero__stat">
                    <span class="hero__stat-number" data-count="200">0<span class="stat-suffix">+</span></span>
                    <span class="hero__stat-label">Documents traités</span>
                </div>
            </div>

        </div>

        <!-- Colonne droite : portrait -->
        <div class="hero__portrait">
            <div class="hero__portrait-frame">
                <?php if (file_exists($photoPath)): ?>
                    <img src="<?= $photoUrl ?>"
                         alt="<?= Security::escape($prof['photo_alt'] ?? 'Randrianary Todisoa Fikasana') ?>"
                         class="hero__portrait-img"
                         loading="eager" width="400" height="533">
                <?php else: ?>
                    <div class="hero__portrait-placeholder">
                        <i class="fas fa-user" aria-hidden="true"></i>
                        <span>Photo à ajouter</span>
                    </div>
                <?php endif; ?>
                <div class="hero__portrait-label">
                    <span class="hero__portrait-name">Randrianary Todisoa</span>
                    <span class="hero__portrait-role">Asst. Admin. &amp; Info.</span>
                </div>
            </div>
            <div class="hero__portrait-deco" aria-hidden="true"></div>
        </div>

    </div>

    <a href="#apropos" class="hero__scroll" aria-label="Défiler vers le contenu">
        <span class="hero__scroll-text">Défiler</span>
        <span class="hero__scroll-line" aria-hidden="true"></span>
    </a>

</section>


<!-- ============================================================
     TRUSTED BY — Bande marquee style Nova
     ============================================================ -->
<div class="trusted" aria-hidden="true">
    <p class="trusted__label">Compétences &amp; outils maîtrisés</p>
    <div class="trusted__track-wrap">
        <div class="trusted__track">
            <?php
            $items = [
                'Bureautique','PHP','HTML5','CSS3','JavaScript',
                'MySQL','Maintenance','Arduino','Architecture MVC',
                'Word, Excel &amp; Access','Réseaux','Digitalisation',
                'Gestion documentaire','Support informatique',
            ];
            $all = array_merge($items, $items);
            foreach ($all as $item):
            ?>
            <span class="trusted__item"><?= $item ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</div>


<!-- ============================================================
     À PROPOS — Style Nova : deux colonnes, grand texte sticky
     ============================================================ -->
<section class="about section-padding" id="apropos" aria-label="À propos" data-page-title="À propos">
    <div class="container">
        <div class="about__inner">

            <!-- Gauche : titre collant + photo -->
            <div class="about__sticky" data-animate="fade-right">
                <div class="about__overline-label">À propos</div>
                <h2 class="about__big-title">
                    Un parcours<br><em>polyvalent</em>
                </h2>
                <div class="about__photo">
                    <?php if (file_exists($photoPath)): ?>
                        <img src="<?= $photoUrl ?>"
                             alt="Randrianary Todisoa Fikasana" loading="lazy">
                    <?php else: ?>
                        <div class="about__photo-placeholder">
                            <i class="fas fa-user"></i>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Droite : texte -->
            <div class="about__content" data-animate="fade-left" data-delay="200">

                <div class="about__text">
                    <p><?= Security::escape($about['intro'] ?? '') ?></p>
                    <p><?= Security::escape($about['body'] ?? '') ?></p>
                </div>

                <?php if (!empty($about['orientation'])): ?>
                <div class="about__quote">
                    <p><?= Security::escape($about['orientation']) ?></p>
                </div>
                <?php endif; ?>

                <!-- Fiche infos style Nova : grille 2 colonnes -->
                <div class="about__info">
                    <div class="about__info-row">
                        <span class="about__info-label">Formation</span>
                        <span class="about__info-value"><?= Security::escape($info['level'] ?? 'L2 Informatique') ?></span>
                    </div>
                    <div class="about__info-row">
                        <span class="about__info-label">Université</span>
                        <span class="about__info-value">FJKM Ravelojaona</span>
                    </div>
                    <div class="about__info-row">
                        <span class="about__info-label">Localisation</span>
                        <span class="about__info-value"><?= Security::escape($info['location'] ?? 'Imerintsiatosika, Madagascar') ?></span>
                    </div>
                    <div class="about__info-row">
                        <span class="about__info-label">Disponibilité</span>
                        <span class="about__info-value"><?= Security::escape($info['availability'] ?? 'Stage 3 mois') ?></span>
                    </div>
                </div>

                <!-- Valeurs style Nova : liste avec flèches -->
                <ul class="about__values-list">
                    <li><i class="fas fa-arrow-right" aria-hidden="true"></i> Plus de 200 documents saisis et classés</li>
                    <li><i class="fas fa-arrow-right" aria-hidden="true"></i> Utilisation de Word, Excel et Access</li>
                    <li><i class="fas fa-arrow-right" aria-hidden="true"></i> Participation à la digitalisation du secteur BIF</li>
                </ul>

                <?php if (!empty($info['github'])): ?>
                <a href="<?= Security::escape($info['github']) ?>"
                   class="github-badge"
                   target="_blank" rel="noopener noreferrer">
                    <i class="fab fa-github" aria-hidden="true"></i>
                    github.com/fyh-todisoa
                    <span>— <?= count($projects) ?> projets présentés</span>
                </a>
                <?php endif; ?>

                <a href="#contact" class="btn btn-primary" style="margin-top:var(--space-7);border-radius:var(--radius-full);">
                    Me contacter
                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>

            </div>
        </div>
    </div>
</section>


<!-- ============================================================
     COMPÉTENCES — Style Nova : grille avec bordures
     ============================================================ -->
<section class="skills section-padding" id="competences" aria-label="Compétences" data-page-title="Compétences">
    <div class="container">

        <div class="skills__header">
            <div data-animate="fade-right">
                <span class="section-label" aria-hidden="true">Compétences</span>
                <h2 class="section-title">
                    Savoir-faire &amp; <span class="accent">outils</span>
                </h2>
            </div>
            <p class="section-subtitle" data-animate="fade-left" data-delay="150">
                De la bureautique au développement web — des compétences
                pratiques acquises en formation et en situation réelle.
            </p>
        </div>

        <!-- Services style Nova : numéros + grille ouverte -->
        <div class="skills__nova-grid">

            <?php if (!empty($skills)):
            foreach ($skills as $index => $cat):
            $num = str_pad($index + 1, 2, '0', STR_PAD_LEFT) . '.';
            ?>
            <div class="skill-nova-card" data-animate="fade-up" data-delay="<?= min($index*100, 400) ?>">

                <div class="skill-nova-card__top">
                    <span class="skill-nova-card__num"><?= $num ?></span>
                    <div class="skill-nova-card__icon" aria-hidden="true">
                        <i class="<?= Security::escape($cat['icon']) ?>"></i>
                    </div>
                </div>

                <h3 class="skill-nova-card__title"><?= Security::escape($cat['title']) ?></h3>

                <ul class="skill-nova-card__items">
                    <?php foreach ($cat['items'] as $item): ?>
                    <li class="skill-item">
                        <span class="skill-item__name"><?= Security::escape($item['name']) ?></span>
                        <span class="skill-level"><?= Security::escape($item['level']) ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>

            </div>
            <?php endforeach; endif; ?>

        </div>

    </div>
</section>


<!-- ============================================================
     EXPÉRIENCE — Style Nova
     ============================================================ -->
<section class="experience section-padding" id="experience" aria-label="Expérience professionnelle" data-page-title="Expérience">
    <div class="container">
        <div class="experience__inner">

            <div class="experience__aside" data-animate="fade-right">
                <span class="section-label" aria-hidden="true">Parcours</span>
                <h2 class="experience__aside-title">
                    Gestion documentaire<br>et <em>support informatique</em>
                </h2>
                <p class="experience__aside-text">
                    Lors de mon stage à la Commune Urbaine d'Imerintsiatosika, j'ai contribué à la digitalisation du secteur BIF et au traitement de plus de 200 documents.
                </p>
                <ul class="about__values-list" style="margin-top:var(--space-6);">
                    <li><i class="fas fa-arrow-right" aria-hidden="true"></i> Word, Excel et Access</li>
                    <li><i class="fas fa-arrow-right" aria-hidden="true"></i> Saisie et classement de documents</li>
                    <li><i class="fas fa-arrow-right" aria-hidden="true"></i> Assistance technique</li>
                </ul>
                <a href="#contact" class="btn btn-primary" style="margin-top:var(--space-7);border-radius:var(--radius-full);">
                    Me contacter <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="timeline" role="list">
                <?php if (!empty($experiences)):
                foreach ($experiences as $index => $exp): ?>
                <div class="timeline-item" role="listitem" data-animate="fade-left" data-delay="<?= $index*150 ?>">
                    <div class="timeline-item__dot" aria-hidden="true">
                        <i class="<?= Security::escape($exp['icon'] ?? 'fas fa-briefcase') ?>"></i>
                    </div>
                    <div class="timeline-item__content">
                        <article class="timeline-item__card">
                            <div style="margin-bottom:.6rem;">
                                <span class="timeline-item__period"><?= Security::escape($exp['period'] ?? '') ?></span>
                                <span class="timeline-item__type"><?= Security::escape($exp['type'] ?? 'Stage') ?></span>
                            </div>
                            <?php if (!empty($exp['function'])): ?>
                            <div class="timeline-item__function"><?= Security::escape($exp['function']) ?></div>
                            <?php endif; ?>
                            <h3 class="timeline-item__org"><?= Security::escape($exp['organization']) ?></h3>
                            <?php if (!empty($exp['org_type'])): ?>
                            <div class="timeline-item__orgtype"><?= Security::escape($exp['org_type']) ?></div>
                            <?php endif; ?>
                            <div class="timeline-item__location">
                                <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                                <?= Security::escape($exp['location'] ?? '') ?>
                            </div>
                            <?php if (!empty($exp['description'])): ?>
                            <p class="timeline-item__desc"><?= Security::escape($exp['description']) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($exp['missions'])): ?>
                            <div class="timeline-item__missions">
                                <h4>Missions</h4>
                                <ul>
                                    <?php foreach ($exp['missions'] as $m): ?>
                                    <li><?= Security::escape($m) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty($exp['skills_developed'])): ?>
                            <div class="timeline-item__skills">
                                <?php foreach ($exp['skills_developed'] as $sk): ?>
                                <span class="timeline-item__skill-tag"><?= Security::escape($sk) ?></span>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </article>
                    </div>
                </div>
                <?php endforeach; else: ?>
                <div class="timeline-item">
                    <div class="timeline-item__dot"><i class="fas fa-clock"></i></div>
                    <div class="timeline-item__content">
                        <div class="timeline-item__card" style="color:var(--color-taupe);font-style:italic;">
                            Expériences à venir.
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>


<!-- ============================================================
     PROJETS — Style Nova : grille éditoriale
     ============================================================ -->
<section class="projects section-padding" id="projets" aria-label="Projets" data-page-title="Projets">
    <div class="container">

        <div class="projects__header">
            <div data-animate="fade-right">
                <span class="section-label" aria-hidden="true">Réalisations</span>
                <h2 class="section-title">
                    Projets &amp; <span class="accent">réalisations</span>
                </h2>
                <p class="section-subtitle">
                    Ces applications illustrent mes compétences informatiques en complément de mon expérience en gestion documentaire et en digitalisation.
                </p>
            </div>
            <a href="https://github.com/fyh-todisoa" target="_blank" rel="noopener noreferrer"
               class="link-arrow" data-animate="fade-left" data-delay="150">
                Voir GitHub <i class="fab fa-github"></i>
            </a>
        </div>

        <?php if (!empty($projects)): ?>
        <?php
        $categories = array_values(array_unique(array_filter(array_column($projects, 'category'))));
        if (count($categories) > 1):
        ?>
        <div class="projects__filters" role="group" aria-label="Filtrer les projets par catégorie" data-animate="fade-up">
            <button type="button" class="filter-btn active" data-filter="all" aria-pressed="true">Tous</button>
            <?php foreach ($categories as $cat): ?>
            <button type="button" class="filter-btn" data-filter="<?= Security::escape($cat) ?>" aria-pressed="false">
                <?= Security::escape($cat) ?>
            </button>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="projects__grid" role="list">
            <?php
            $techTooltips = ['PHP'=>'Backend','PHP 8'=>'Backend moderne','HTML5'=>'Structure','CSS3'=>'Style','JavaScript'=>'Interactivité','MySQL'=>'Base de données','MVC'=>'Architecture','POO'=>'Orienté Objet'];
            foreach ($projects as $index => $project):
                $classes = 'project-card';
                $num     = str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT);
                $delay   = min($index * 100, 300);
                $imgPath = PUBLIC_PATH . ($project['image'] ?? '');
                $imgUrl  = $base . Security::escape($project['image'] ?? '');
                $hasImg  = !empty($project['image']) && file_exists($imgPath);
            ?>
            <article class="<?= $classes ?>" role="listitem" data-category="<?= Security::escape($project['category'] ?? '') ?>" data-animate="fade-up" data-delay="<?= $delay ?>">
                <div class="project-card__image<?= $hasImg ? ' project-card__image--zoomable' : '' ?>" <?= $hasImg ? 'data-lightbox-src="' . $imgUrl . '" data-lightbox-title="' . Security::escape($project['name']) . '"' : '' ?>>
                    <?php if ($hasImg): ?>
                        <img src="<?= $imgUrl ?>" alt="<?= Security::escape($project['name']) ?>" loading="lazy">
                        <span class="project-card__zoom-hint" aria-hidden="true"><i class="fas fa-expand-alt"></i></span>
                    <?php else: ?>
                        <div class="project-card__placeholder">
                            <i class="<?= Security::escape($project['icon'] ?? 'fas fa-code') ?>"></i>
                        </div>
                    <?php endif; ?>
                    <span class="project-card__cat-badge"><?= Security::escape($project['category'] ?? '') ?></span>
                    <span class="project-card__num-badge" aria-hidden="true"><?= $num ?></span>
                </div>
                <div class="project-card__body">
                    <h3 class="project-card__name"><?= Security::escape($project['name']) ?></h3>
                    <p class="project-card__desc"><?= Security::escape($project['description']) ?></p>
                    <div class="project-card__role"><?= Security::escape($project['role'] ?? '') ?></div>
                    <?php if (!empty($project['technologies'])): ?>
                    <div class="project-card__tech">
                        <?php foreach ($project['technologies'] as $tech): ?>
                        <span class="tech-tag" <?= isset($techTooltips[$tech]) ? 'data-tooltip="'.htmlspecialchars($techTooltips[$tech]).'"' : '' ?>>
                            <?= Security::escape($tech) ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    <div class="project-card__footer">
                        <button type="button"
                                class="project-card__more-btn"
                                data-project-id="<?= Security::escape($project['id']) ?>">
                            En savoir plus <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </button>
                        <?php if (!empty($project['github_url'])): ?>
                        <a href="<?= Security::escape($project['github_url']) ?>"
                           class="project-card__link" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-github"></i> GitHub
                        </a>
                        <?php endif; ?>
                        <?php if (!empty($project['demo_url'])): ?>
                        <a href="<?= Security::escape($project['demo_url']) ?>"
                           class="project-card__link" target="_blank" rel="noopener noreferrer">
                            <i class="fas fa-external-link-alt"></i> Démo
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <script id="projectsData" type="application/json"><?= json_encode(array_map(function ($p) use ($base) {
            $imgPath = PUBLIC_PATH . ($p['image'] ?? '');
            $p['image_url'] = (!empty($p['image']) && file_exists($imgPath)) ? ($base . $p['image']) : '';
            return $p;
        }, $projects), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
        <?php endif; ?>

    </div>
</section>


<!-- ============================================================
     FORMATION & CERTIFICATIONS
     ============================================================ -->
<section class="education section-padding" id="formation" aria-label="Formation" data-page-title="Formation">
    <div class="container">
        <div style="margin-bottom:var(--space-16);" data-animate="fade-up">
            <span class="section-label" aria-hidden="true">Formation</span>
            <h2 class="section-title">
                Formation &amp; <span class="accent">certifications</span>
            </h2>
        </div>
        <div class="education__inner">
            <div data-animate="fade-right">
                <div class="education__col-title">
                    <i class="fas fa-university"></i> Formation académique
                </div>
                <?php foreach (($formations ?? []) as $f): ?>
                <article class="edu-card">
                    <div class="edu-card__header">
                        <div class="edu-card__icon"><i class="<?= Security::escape($f['icon'] ?? 'fas fa-university') ?>"></i></div>
                        <div class="edu-card__year"><?= Security::escape($f['period'] ?? '') ?></div>
                    </div>
                    <h3 class="edu-card__title"><?= Security::escape($f['degree']) ?></h3>
                    <div class="edu-card__institution"><?= Security::escape($f['institution']) ?></div>
                    <div class="edu-card__location">
                        <i class="fas fa-map-marker-alt"></i>
                        <?= Security::escape($f['location'] ?? '') ?>
                    </div>
                    <?php if (!empty($f['description'])): ?>
                    <p class="edu-card__desc"><?= Security::escape($f['description']) ?></p>
                    <?php endif; ?>
                </article>
                <?php endforeach; ?>
            </div>
            <div data-animate="fade-left" data-delay="200">
                <div class="education__col-title">
                    <i class="fas fa-certificate"></i> Certifications &amp; attestations
                </div>
                <?php foreach (($certifications ?? []) as $cert): ?>
                <article class="edu-card">
                    <div class="edu-card__header">
                        <div class="edu-card__icon"
                             <?= $cert['id']==='stage-cu' ? 'style="background:rgba(var(--color-accent-rgb),0.2);"' : '' ?>>
                            <i class="<?= Security::escape($cert['icon'] ?? 'fas fa-certificate') ?>"></i>
                        </div>
                        <div style="text-align:right;">
                            <div class="edu-card__year"><?= Security::escape($cert['year'] ?? '') ?></div>
                            <?php if ($cert['id']==='stage-cu'): ?>
                            <span style="display:inline-block;margin-top:3px;padding:.18rem .65rem;font-size:.58rem;font-weight:800;letter-spacing:.1em;text-transform:uppercase;background:var(--color-terracotta);color:white;border-radius:999px;">
                                Confirmé
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <h3 class="edu-card__title"><?= Security::escape($cert['name']) ?></h3>
                    <div class="edu-card__institution" <?= $cert['issuer']==='À compléter' ? 'style="opacity:.5;font-style:italic;"' : '' ?>>
                        <?= $cert['issuer']==='À compléter' ? 'Organisme à compléter' : Security::escape($cert['issuer']) ?>
                    </div>
                    <?php if (!empty($cert['description'])): ?>
                    <p class="edu-card__desc"><?= Security::escape($cert['description']) ?></p>
                    <?php endif; ?>
                    <?php if (!empty($cert['credential'])): ?>
                    <a href="<?= $base.Security::escape($cert['credential']) ?>"
                       target="_blank" rel="noopener noreferrer"
                       class="link-arrow" style="margin-top:.75rem;font-size:.7rem;">
                        <i class="fas fa-eye"></i> Voir le certificat
                    </a>
                    <?php endif; ?>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>


<!-- ============================================================
     LANGUES
     ============================================================ -->
<section class="languages" id="langues" aria-label="Langues" data-page-title="Langues">
    <div class="container">
        <div class="languages__inner">
            <div class="languages__label" data-animate="fade-right">
                <span class="section-label" aria-hidden="true">Langues</span>
                <h2 class="section-title">
                    Langues <span class="accent">parlées</span>
                </h2>
            </div>
            <?php if (!empty($langs)): ?>
            <div class="languages__list" role="list" data-animate="fade-left" data-delay="200">
                <?php foreach ($langs as $lang): ?>
                <div class="language-card" role="listitem">
                    <span class="language-card__flag" aria-hidden="true"><?= $lang['icon'] ?? '' ?></span>
                    <div>
                        <div class="language-card__name"><?= Security::escape($lang['name']) ?></div>
                        <div class="language-card__level"><?= Security::escape($lang['level']) ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>


<!-- ============================================================
     CONTACT
     ============================================================ -->
<section class="contact section-padding" id="contact" aria-label="Contact" data-page-title="Contact">
    <div class="container">
        <div class="contact__inner">

            <div data-animate="fade-right">
                <span class="section-label" aria-hidden="true">Contact</span>
                <h2 class="contact__info-title">
                    Construisons une<br><em>collaboration</em><br>professionnelle.
                </h2>
                <p class="contact__info-text">
                    Un profil polyvalent, organisé et opérationnel sur les outils numériques — disponible pour un stage de 3 mois.
                </p>

                <div class="contact__details">

                    <div class="contact__detail">
                        <div class="contact__detail-icon"><i class="fas fa-envelope"></i></div>
                        <div>
                            <span class="contact__detail-label">E-mail</span>
                            <?php if (!empty($info['email']) && $info['email'] !== 'todisoa.fikasana@example.com'): ?>
                            <span class="contact__detail-value">
                                <button class="copy-email-btn" data-email="<?= Security::escape($info['email']) ?>">
                                    <?= Security::escape($info['email']) ?>
                                    <i class="fas fa-copy"></i>
                                    <span class="copy-tooltip">Copié !</span>
                                </button>
                            </span>
                            <?php else: ?>
                            <span class="contact__detail-value" style="opacity:.5;font-style:italic;">Email à compléter</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="contact__detail">
                        <div class="contact__detail-icon"><i class="fab fa-whatsapp"></i></div>
                        <div>
                            <span class="contact__detail-label">WhatsApp</span>
                            <span class="contact__detail-value">
                                <?php if (!empty($info['whatsapp'])): ?>
                                <a href="https://wa.me/<?= Security::escape(preg_replace('/\D+/', '', $info['whatsapp'])) ?>" target="_blank" rel="noopener noreferrer"><?= Security::escape($info['whatsapp']) ?></a>
                                <?php else: ?><span style="opacity:.5;">À compléter</span><?php endif; ?>
                            </span>
                        </div>
                    </div>

                    <div class="contact__detail">
                        <div class="contact__detail-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div>
                            <span class="contact__detail-label">Localisation</span>
                            <span class="contact__detail-value"><?= Security::escape($info['location'] ?? 'Imerintsiatosika, Madagascar') ?></span>
                        </div>
                    </div>

                    <?php if (!empty($info['facebook'])): ?>
                    <div class="contact__detail">
                        <div class="contact__detail-icon"><i class="fab fa-facebook"></i></div>
                        <div>
                            <span class="contact__detail-label">Facebook</span>
                            <span class="contact__detail-value">
                                <a href="<?= Security::escape($info['facebook']) ?>" target="_blank" rel="noopener noreferrer">Facebook</a>
                            </span>
                        </div>
                    </div>
                    <?php endif; ?>

                </div>

                <a href="<?= $base ?>/cv" class="btn btn-outline" style="border-radius:var(--radius-full);">
                    <i class="fas fa-file-pdf"></i> Télécharger mon CV
                </a>
            </div>

            <div class="contact__form-wrap" data-animate="fade-left" data-delay="200">
                <h3 class="form-title">Envoyez-moi un message</h3>
                <form class="form-grid" id="contactForm" novalidate action="<?= $base ?>/contact" method="POST">
                    <input type="hidden" name="_csrf_token" id="csrfToken" value="">
                    <div class="form-honeypot" aria-hidden="true">
                        <label for="website">Ne pas remplir</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="name">Nom complet <span>*</span></label>
                        <input type="text" id="name" name="name" class="form-input" placeholder="Votre nom" autocomplete="name" required minlength="2" maxlength="100" aria-describedby="name-error">
                        <span class="form-error" id="name-error" role="alert" aria-live="polite"></span>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">E-mail <span>*</span></label>
                        <input type="email" id="email" name="email" class="form-input" placeholder="votre@email.com" autocomplete="email" required aria-describedby="email-error">
                        <span class="form-error" id="email-error" role="alert" aria-live="polite"></span>
                    </div>

                    <div class="form-group form-group--full">
                        <label class="form-label" for="subject">Objet <span>*</span></label>
                        <input type="text" id="subject" name="subject" class="form-input" placeholder="Objet de votre message" required minlength="2" maxlength="150" aria-describedby="subject-error">
                        <span class="form-error" id="subject-error" role="alert" aria-live="polite"></span>
                    </div>

                    <div class="form-group form-group--full">
                        <label class="form-label" for="message">Message <span>*</span></label>
                        <textarea id="message" name="message" class="form-textarea" placeholder="Votre message..." required minlength="10" maxlength="2000" rows="5" aria-describedby="message-error messageCount"></textarea>
                        <div class="form-meta-row">
                            <span class="form-error" id="message-error" role="alert" aria-live="polite"></span>
                            <span class="form-char-count" id="messageCount" aria-live="polite">0 / 2000</span>
                        </div>
                    </div>

                    <label class="form-consent" for="consent">
                        <input type="checkbox" id="consent" name="consent" required>
                        <span class="form-consent__text">J'accepte que mes données soient utilisées pour répondre à ma demande.</span>
                    </label>

                    <div class="form-submit">
                        <button type="submit" class="btn btn-primary" id="submitBtn" style="border-radius:var(--radius-full);">
                            <i class="fas fa-paper-plane"></i> Envoyer le message
                        </button>
                    </div>

                    <div class="form-feedback" id="formFeedback" role="alert" aria-live="assertive"></div>
                </form>
            </div>

        </div>
    </div>
</section>
