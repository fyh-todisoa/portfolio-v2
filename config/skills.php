<?php

/**
 * Compétences professionnelles
 * Organisées par catégorie — sans pourcentages fictifs
 */
return [

    [
        'id'       => 'bureautique',
        'icon'     => 'fas fa-file-alt',
        'title'    => 'Bureautique & Productivité',
        'color'    => 'terracotta',
        'items'    => [
            ['name' => 'Microsoft Word',         'level' => 'Intermédiaire', 'tag' => 'Pratique'],
            ['name' => 'Microsoft Excel',        'level' => 'Intermédiaire', 'tag' => 'Pratique'],
            ['name' => 'Microsoft Access',       'level' => 'Pratique',      'tag' => 'Pratique'],
            ['name' => 'Mise en forme de documents', 'level' => 'Pratique',  'tag' => 'Pratique'],
            ['name' => 'Saisie et traitement de données', 'level' => 'Pratique', 'tag' => 'Pratique'],
            ['name' => 'Organisation de tableaux', 'level' => 'Pratique',   'tag' => 'Pratique'],
        ],
    ],

    [
        'id'       => 'gestion-administrative',
        'icon'     => 'fas fa-folder-open',
        'title'    => 'Gestion Administrative & Documentaire',
        'color'    => 'beige',
        'items'    => [
            ['name' => 'Organisation des fichiers numériques', 'level' => 'Pratique',  'tag' => 'Pratique'],
            ['name' => 'Classement et archivage documentaire',  'level' => 'Notions',  'tag' => 'En formation'],
            ['name' => 'Structuration de dossiers',             'level' => 'Pratique', 'tag' => 'Pratique'],
            ['name' => 'Gestion de l\'information',             'level' => 'Pratique', 'tag' => 'Pratique'],
            ['name' => 'Rédaction de documents',                'level' => 'Notions',  'tag' => 'En formation'],
        ],
    ],

    [
        'id'       => 'comptabilite',
        'icon'     => 'fas fa-calculator',
        'title'    => 'Gestion & Comptabilité',
        'color'    => 'taupe',
        'items'    => [
            ['name' => 'Notions de comptabilité',         'level' => 'Notions', 'tag' => 'En formation'],
            ['name' => 'Documents comptables courants',   'level' => 'Notions', 'tag' => 'En formation'],
            ['name' => 'Organisation de données de gestion', 'level' => 'Pratique', 'tag' => 'Pratique'],
        ],
    ],

    [
        'id'       => 'informatique',
        'icon'     => 'fas fa-laptop',
        'title'    => 'Informatique & Maintenance',
        'color'    => 'dark',
        'items'    => [
            ['name' => 'Maintenance hardware',                  'level' => 'Pratique',      'tag' => 'Pratique'],
            ['name' => 'Maintenance software',                  'level' => 'Pratique',      'tag' => 'Pratique'],
            ['name' => 'Réseaux informatiques',                 'level' => 'Pratique',      'tag' => 'Pratique'],
            ['name' => 'Installation et configuration logiciels', 'level' => 'Pratique',    'tag' => 'Pratique'],
            ['name' => 'Diagnostic informatique',               'level' => 'Intermédiaire', 'tag' => 'Pratique'],
        ],
    ],

    [
        'id'       => 'developpement-web',
        'icon'     => 'fas fa-code',
        'title'    => 'Développement Web',
        'color'    => 'terracotta',
        'items'    => [
            ['name' => 'HTML5',            'level' => 'Intermédiaire', 'tag' => 'Pratique'],
            ['name' => 'CSS3',             'level' => 'Intermédiaire', 'tag' => 'Pratique'],
            ['name' => 'JavaScript',       'level' => 'Notions',       'tag' => 'En formation'],
            ['name' => 'PHP',              'level' => 'Intermédiaire', 'tag' => 'Pratique'],
            ['name' => 'MySQL',            'level' => 'Notions',       'tag' => 'En formation'],
            ['name' => 'Architecture MVC', 'level' => 'En cours',      'tag' => 'En formation'],
        ],
    ],

];
