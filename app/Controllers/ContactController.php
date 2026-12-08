<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Security;
use App\Models\Contact;

/**
 * Contrôleur Contact — traitement du formulaire
 */
class ContactController extends Controller
{
    public function index(): void
    {
        $this->redirect(BASE_URL . '#contact');
    }

    public function send(): void
    {
        if (!$this->isPost()) {
            $this->redirect(BASE_URL . '#contact');
            return;
        }

        // Vérification CSRF
        $token = $this->rawInput('_csrf_token');
        if (!Security::verifyCsrfToken($token)) {
            $this->json([
                'success' => false,
                'message' => 'Token de sécurité invalide. Veuillez recharger la page.',
            ], 403);
            return;
        }

        // Protection anti-bot honeypot
        if ($this->rawInput('website') !== '') {
            $this->json([
                'success' => false,
                'message' => 'Soumission rejetée.',
            ], 400);
            return;
        }

        // Rate limiting par SESSION
        if (!Security::checkRateLimit('contact_form', 3, 300)) {
            $this->json([
                'success' => false,
                'message' => 'Trop de messages envoyés. Veuillez patienter quelques minutes.',
            ], 429);
            return;
        }

        // Rate limiting par IP (double protection)
        if (!Security::checkRateLimitByIp('contact_form', 5, 300)) {
            $this->json([
                'success' => false,
                'message' => 'Trop de tentatives depuis votre réseau. Veuillez patienter.',
            ], 429);
            return;
        }

        $data = [
            'name'    => $this->rawInput('name'),
            'email'   => $this->rawInput('email'),
            'subject' => $this->rawInput('subject'),
            'message' => $this->rawInput('message'),
        ];

        $contactModel = new Contact();

        if (!$contactModel->validate($data)) {
            $this->json([
                'success' => false,
                'message' => 'Veuillez corriger les erreurs dans le formulaire.',
                'errors'  => $contactModel->getErrors(),
            ], 422);
            return;
        }

        $sent = $contactModel->send($data);

        if ($sent) {
            $loggedLocally = $contactModel->wasLoggedLocally();
            // Régénérer le token après succès (anti-replay)
            $newToken = Security::regenerateCsrfToken();
            $safeName    = trim($data['name']);
            $safeSubject = trim($data['subject']);
            $safeEmail   = trim($data['email']);

            $this->json([
                'success'    => true,
                'message'    => $loggedLocally
                    ? 'Votre message a été enregistré localement, mais n’a pas été transmis. Contactez-moi à contact.todisoa@gmail.com.'
                    : 'Votre message a été transmis au service de messagerie.',
                'new_token'  => $newToken,
                'auto_reply' => [
                    'greeting' => 'Bonjour ' . $safeName . ',',
                    'body'     => $loggedLocally
                        ? 'Le site n’a pas pu transmettre votre demande. Elle est uniquement enregistrée sur ce serveur; contactez-moi également à contact.todisoa@gmail.com.'
                        : 'Merci pour votre message concernant « ' . $safeSubject . ' ». Votre demande a été transmise au service de messagerie et je vous répondrai à l\'adresse ' . $safeEmail . '.',
                    'signature'=> 'Cordialement, Randrianary Todisoa Fikasana — Assistant Administratif & Gestion Informatique',
                ],
            ]);
        } else {
            $this->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de l\'envoi. Veuillez réessayer ou me contacter directement par e-mail.',
            ], 500);
        }
    }
}
