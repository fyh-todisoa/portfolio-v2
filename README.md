# Portfolio Professionnel — Randrianary Todisoa Fikasana

**Assistant Administratif & Gestion Informatique**
Étudiant L2 Informatique — Université FJKM Ravelojaona, Arivonimamo

---

## Présentation

Portfolio personnel développé en **PHP 8 natif** avec une architecture **MVC** propre,
sans framework externe. Interface responsive, identité visuelle **bleu nuit / ivoire / turquoise**.

---

## Technologies

| Couche | Technologie |
|--------|-------------|
| Backend | PHP 8.x (natif, sans framework) |
| Architecture | MVC avec autoloader PSR-4 |
| Frontend | HTML5, CSS3, JavaScript ES6 |
| Polices | Cormorant Garamond + Manrope (Google Fonts) |
| Icônes | Font Awesome 6 |
| Serveur local | XAMPP (Apache + PHP) |

---

## Installation et configuration XAMPP

### Prérequis
- XAMPP avec PHP 8.x activé
- Module `mod_rewrite` Apache activé

### Étapes

1. **Cloner / copier** le dossier dans `E:\xampp\htdocs\portfolio\`

2. **Vérifier mod_rewrite** dans `E:\xampp\apache\conf\httpd.conf` :
   ```
   LoadModule rewrite_module modules/mod_rewrite.so
   ```
   Et dans le même fichier, `AllowOverride All` pour le dossier `htdocs`.

3. **Démarrer XAMPP** (Apache)

4. **Ouvrir dans le navigateur** :
   ```
   http://localhost/portfolio/public/
   ```

5. Pour un autre domaine ou sous-dossier, définir `APP_URL` dans `.env` à la racine, par exemple `APP_URL=https://exemple.com`. Ne renseigner `TRUSTED_PROXIES` qu'avec les adresses IP de proxys réellement contrôlés.

En local, le `.htaccess` à la racine bloque l'accès aux sources en dehors de `public/`; cette protection nécessite `AllowOverride All`. En production, configurer de préférence le `DocumentRoot` sur `public/`.

> Le point d'entrée est toujours `public/index.php`.
> Ne jamais accéder directement à `index.php` — utiliser l'URL ci-dessus.

---

## Architecture MVC

```
portfolio/
│
├── .htaccess                   ← Bloque l'accès direct hors de public/
├── app/                        ← Code applicatif
│   ├── Controllers/            ← Gestion des requêtes HTTP
│   │   ├── HomeController.php  ← Page principale
│   │   ├── ContactController.php ← Formulaire de contact
│   │   └── CvController.php    ← Téléchargement CV
│   │
│   ├── Core/                   ← Noyau MVC
│   │   ├── App.php             ← Bootstrap
│   │   ├── Router.php          ← Routeur HTTP
│   │   ├── Controller.php      ← Contrôleur de base
│   │   ├── autoload.php        ← PSR-4 natif
│   │   └── Security.php        ← CSRF, validation, échappement
│   │
│   ├── Models/                 ← Données
│   │   ├── Profile.php         ← Profil candidat
│   │   ├── Skill.php           ← Compétences
│   │   ├── Experience.php      ← Expériences
│   │   ├── Project.php         ← Projets
│   │   ├── Education.php       ← Formation / certifications
│   │   └── Contact.php         ← Envoi de messages
│   │
│   └── Views/                  ← Présentation
│       ├── layouts/main.php    ← Layout HTML global
│       ├── partials/           ← Header, footer, navigation, flash
│       ├── home/index.php      ← Page principale (one-page)
│       └── errors/             ← Pages 404 et 500
│
├── config/                     ← Configuration centralisée
│   ├── app.php                 ← Paramètres globaux + SMTP
│   ├── profile.php             ← Données personnelles
│   ├── skills.php              ← Compétences
│   ├── experiences.php         ← Expériences
│   ├── projects.php            ← Projets
│   └── routes.php              ← Définition des routes
│
├── public/                     ← Seul dossier exposé au web
│   ├── index.php               ← Point d'entrée unique
│   ├── .htaccess               ← Réécriture URL Apache
│   └── assets/                 ← CSS, JS, images, documents
│
└── storage/logs/               ← Logs (messages, erreurs PHP)
```

---

## Flux d'une requête

```
Navigateur → public/index.php → Router → Controller → Model(s) + View → Réponse HTML
```

---

## Modifier le profil

Ouvrir `config/profile.php` et mettre à jour :

```php
'name'  => 'Randrianary Todisoa Fikasana',
'email' => 'votre.email@gmail.com',   // Remplacer
'phone' => '+261 XX XX XXX XX',       // Remplacer
```

---

## Ajouter la photo de profil

Placer une photo dans :
```
public/assets/images/profile.png
```
Format recommandé : PNG ou JPEG, ratio 3:4, minimum 600×800 px, cadrage portrait.

Le site l'affiche automatiquement. Si elle est absente, un espace réservé élégant s'affiche.

---

## Ajouter le CV PDF

Placer le CV destiné à être public dans `public/assets/documents/CV.pdf`. La configuration `cv_path` de `config/profile.php` doit pointer vers `/assets/documents/CV.pdf`; `cv_label` définit le nom proposé au téléchargement.

Le bouton « Télécharger mon CV » utilise la route `/cv`. Le fichier étant dans `public/`, il est aussi accessible directement par URL : n'y placer que des informations que vous souhaitez rendre publiques.

---

## Modifier les projets

Ouvrir `config/projects.php` et modifier ou ajouter un projet :

```php
[
    'id'          => 'mon-projet',
    'name'        => 'Nom du projet',
    'category'    => 'Catégorie',
    'description' => 'Description courte.',
    'technologies' => ['PHP', 'HTML5', 'CSS3'],
    'role'         => 'Développeur',
    'demo_url'     => 'https://...',   // Laisser vide si indisponible
    'github_url'   => 'https://...',   // Laisser vide si indisponible
    'image'        => '/assets/images/projects/nom-projet.jpg',
    'show'         => true,
],
```

---

## Configurer le formulaire de contact

Créer un fichier `.env` à la racine du projet et y configurer les paramètres SMTP :

```dotenv
APP_SECRET_KEY=remplacer_par_une_cle_aleatoire_de_64_caracteres
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_ENCRYPTION=tls
SMTP_USER=votre.email@gmail.com
SMTP_PASS=votre_mot_de_passe_app
SMTP_FROM_NAME=Portfolio Todisoa
SMTP_FROM_EMAIL=votre.email@gmail.com
SMTP_TO_EMAIL=votre.email@gmail.com
```

Générer `APP_SECRET_KEY` avec `php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"`. Utiliser la même clé sur toutes les instances de l'application et la définir dans les variables d'environnement de production. Elle signe les jetons CSRF, qui ne dépendent ainsi pas du stockage de session local.

Ne jamais publier ni committer le fichier `.env` ou la clé générée. Utiliser un mot de passe d'application Gmail.

Si SMTP non configuré, les messages sont enregistrés dans `storage/logs/messages.log`.

---

## Routes disponibles

| Méthode | URL | Action |
|---------|-----|--------|
| GET | `/` | Page principale |
| GET | `/cv` | Téléchargement du CV |
| GET | `/contact` | Redirection vers #contact |
| POST | `/contact` | Envoi du formulaire (JSON) |

---

## Mise en ligne

1. Uploader le contenu sur votre hébergeur via FTP
2. Pointer le document root vers le dossier `public/`
3. Vérifier que `mod_rewrite` est activé
4. Définir `APP_ENV=production` et `APP_URL=https://votre-domaine` dans `.env`
5. Configurer les paramètres SMTP dans `.env`
6. Vérifier les permissions du dossier `storage/logs/` (écriture)

---

## Sections du portfolio

| # | Section | Ancre |
|---|---------|-------|
| 1 | Hero / Identité | `#accueil` |
| 2 | À propos | `#apropos` |
| 3 | Compétences | `#competences` |
| 4 | Expérience | `#experience` |
| 5 | Projets | `#projets` |
| 6 | Formation | `#formation` |
| 7 | Langues | `#langues` |
| 8 | Contact | `#contact` |

---

## Crédits

- Polices : [Google Fonts](https://fonts.google.com) (Cormorant Garamond, Manrope)
- Icônes : [Font Awesome 6](https://fontawesome.com)

---

*Portfolio développé avec PHP 8 natif — Architecture MVC*
*Identité visuelle : bleu nuit, ivoire et turquoise/vert canard*
