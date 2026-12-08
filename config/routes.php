<?php

/**
 * Définition des routes de l'application
 */
return [

    // Page principale
    ['method' => 'GET',  'uri' => '/',          'controller' => 'HomeController',    'action' => 'index'],
    ['method' => 'GET',  'uri' => '/accueil',   'controller' => 'HomeController',    'action' => 'index'],

    // Téléchargement du CV
    ['method' => 'GET',  'uri' => '/cv',        'controller' => 'CvController',      'action' => 'download'],

    // Formulaire de contact
    ['method' => 'GET',  'uri' => '/contact',   'controller' => 'ContactController', 'action' => 'index'],
    ['method' => 'POST', 'uri' => '/contact',   'controller' => 'ContactController', 'action' => 'send'],

];
