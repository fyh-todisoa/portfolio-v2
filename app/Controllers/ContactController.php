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
            $newToken = Security::regenerateCsrfToken();
            $this->json([
                'success' => false,
                'message' => 'Votre session a expiré ou a changé. Le jeton a été actualisé; veuillez renvoyer le formulaire.',
                'new_token' => $newToken,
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
            $displayName = mb_strtoupper(mb_substr($safeName, 0, 1, 'UTF-8'), 'UTF-8')
                . mb_substr($safeName, 1, null, 'UTF-8');

            $this->json([
                'success'    => !$loggedLocally,
                'logged_locally' => $loggedLocally,
                'message'    => $loggedLocally
                    ? 'L’envoi par e-mail n’a pas abouti. Pour garantir la réception de votre demande, contactez-moi directement à contact.todisoa@gmail.com.'
                    : 'Votre message a bien été transmis. Merci de m’avoir contacté.',
                'new_token'  => $newToken,
                'auto_reply' => [
                    'greeting' => 'Bonjour ' . $displayName . ',',
                    'body'     => $loggedLocally
                        ? 'Votre message n’a pas pu être transmis par e-mail. Écrivez-moi directement à contact.todisoa@gmail.com afin que je puisse vous répondre.'
                        : 'Je vous remercie d’avoir pris le temps de m’écrire au sujet de « ' . $safeSubject . ' ». Votre message m’est bien parvenu et je vous répondrai à l’adresse ' . $safeEmail . ' dans les meilleurs délais.',
                    'signature'=> 'Bien cordialement,' . "\n" . 'Randrianary Todisoa Fikasana' . "\n" . 'Assistant Administratif & Gestion Informatique',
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
