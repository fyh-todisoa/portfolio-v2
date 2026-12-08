<?php

namespace App\Models;

use App\Core\Security;

/**
 * Modèle Contact — traitement et envoi des messages
 * Utilise PHPMailer si disponible, sinon mail() natif avec fallback log
 */
class Contact
{
    private array $config;
    private array $errors = [];
    private bool $loggedLocally = false;

    public function __construct()
    {
        $appConfig                        = require BASE_PATH . '/config/app.php';
        $this->config                     = $appConfig['smtp'];
        $this->config['mail_fallback_log'] = $appConfig['mail_fallback_log'] ?? true;
    }

    public function wasLoggedLocally(): bool
    {
        return $this->loggedLocally;
    }

    /**
     * Valide les données du formulaire
     */
    public function validate(array $data): bool
    {
        $this->errors = [];

        if (!Security::validateLength($data['name'] ?? '', 2, 100)) {
            $this->errors['name'] = 'Le nom doit contenir entre 2 et 100 caractères.';
        }

        $email = trim($data['email'] ?? '');
        if (!Security::validateEmail($email)) {
            $this->errors['email'] = 'Adresse e-mail invalide.';
        }

        if (!Security::validateLength($data['subject'] ?? '', 2, 150)) {
            $this->errors['subject'] = "L'objet doit contenir entre 2 et 150 caractères.";
        }

        if (!Security::validateLength($data['message'] ?? '', 10, 2000)) {
            $this->errors['message'] = 'Le message doit contenir entre 10 et 2000 caractères.';
        }

        return empty($this->errors);
    }

    /**
     * Envoie le message : PHPMailer > mail() > log
     */
    public function send(array $data): bool
    {
        $this->loggedLocally = false;
        $name    = htmlspecialchars(trim($data['name']),    ENT_QUOTES, 'UTF-8');
        $email   = filter_var(trim($data['email']), FILTER_SANITIZE_EMAIL);
        $subject = htmlspecialchars(trim($data['subject']), ENT_QUOTES, 'UTF-8');
        $message = htmlspecialchars(trim($data['message']), ENT_QUOTES, 'UTF-8');

        $smtpConfigured = !empty($this->config['username'])
            && $this->config['username'] !== 'votre.email@gmail.com'
            && !empty($this->config['password']);

        if ($smtpConfigured) {
            // Essayer PHPMailer en priorité
            if ($this->phpMailerAvailable()) {
                return $this->sendWithPhpMailer($name, $email, $subject, $message);
            }
            // Fallback mail() natif
            return $this->sendWithMailFunction($name, $email, $subject, $message);
        }

        // Pas de SMTP configuré : conserver le message localement
        return $this->logMessage($name, $email, $subject, $message);
    }

    /**
     * Vérifie si PHPMailer est disponible
     */
    private function phpMailerAvailable(): bool
    {
        // Via Composer
        $composerAutoload = BASE_PATH . '/vendor/autoload.php';
        if (file_exists($composerAutoload)) {
            require_once $composerAutoload;
            return class_exists('PHPMailer\PHPMailer\PHPMailer');
        }
        return false;
    }

    /**
     * Envoi via PHPMailer (SMTP réel)
     */
    private function sendWithPhpMailer(string $name, string $email, string $subject, string $message): bool
    {
        try {
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

            // Serveur SMTP
            $mail->isSMTP();
            $mail->Host       = $this->config['host'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $this->config['username'];
            $mail->Password   = $this->config['password'];
            $mail->SMTPSecure = $this->config['encryption'] === 'ssl'
                ? \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS
                : \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = (int)$this->config['port'];
            $mail->CharSet    = 'UTF-8';
            $mail->Timeout    = 10;

            // Expéditeur et destinataire
            $mail->setFrom($this->config['from_email'], $this->config['from_name']);
            $mail->addAddress($this->config['to_email']);
            $mail->addReplyTo($email, $name);

            // Contenu
            $mail->isHTML(true);
            $mail->Subject = '[Portfolio] ' . $subject;
            $mail->Body    = $this->buildHtmlBody($name, $email, $subject, $message);
            $mail->AltBody = $this->buildTextBody($name, $email, $subject, $message);

            $mail->send();

            // Log de succès
            $this->logSuccess($name, $email, $subject);

            // Envoyer un accusé de réception automatique au visiteur
            $this->sendAutoReplyWithPhpMailer($name, $email, $subject);
            return true;

        } catch (\PHPMailer\PHPMailer\Exception $e) {
            error_log('[Contact] PHPMailer Error: ' . $e->getMessage());
            // Fallback : enregistrement dans les logs
            return $this->logMessage($name, $email, $subject, $message);
        }
    }

    /**
     * Envoie une réponse automatique de confirmation à l'expéditeur
     */
    private function sendAutoReplyWithPhpMailer(string $name, string $email, string $subject): void
    {
        try {
            $reply = new \PHPMailer\PHPMailer\PHPMailer(true);
            $reply->isSMTP();
            $reply->Host       = $this->config['host'];
            $reply->SMTPAuth   = true;
            $reply->Username   = $this->config['username'];
            $reply->Password   = $this->config['password'];
            $reply->SMTPSecure = $this->config['encryption'] === 'ssl'
                ? \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS
                : \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $reply->Port       = (int)$this->config['port'];
            $reply->CharSet    = 'UTF-8';
            $reply->Timeout    = 10;

            $reply->setFrom($this->config['from_email'], $this->config['from_name']);
            $reply->addAddress($email, $name);

            $reply->isHTML(true);
            $reply->Subject = 'Bien reçu : ' . $subject;
            $reply->Body    = '<p>Bonjour <strong>' . $name . '</strong>,</p>'
                . '<p>Merci pour votre message concernant <em>« ' . $subject . ' »</em>. '
                . 'Je l\'ai bien reçu et je vous répondrai dans les plus brefs délais.</p>'
                . '<p>Cordialement,<br><strong>Randrianary Todisoa Fikasana</strong><br>'
                . 'Assistant Administratif &amp; Gestion Informatique</p>';
            $reply->AltBody = "Bonjour {$name},\n\nMerci pour votre message concernant « {$subject} ». "
                . "Je l'ai bien reçu et je vous répondrai dans les plus brefs délais.\n\n"
                . "Cordialement,\nRandrianary Todisoa Fikasana";

            $reply->send();
        } catch (\Throwable $e) {
            error_log('[Contact] Auto-reply Error: ' . $e->getMessage());
        }
    }

    /**
     * Envoi via mail() PHP natif (fallback)
     */
    private function sendWithMailFunction(string $name, string $email, string $subject, string $message): bool
    {
        $to      = $this->config['to_email'];
        $headers = implode("\r\n", [
            'From: ' . $this->config['from_name'] . ' <' . $this->config['from_email'] . '>',
            'Reply-To: ' . $name . ' <' . $email . '>',
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'X-Mailer: PHP/' . phpversion(),
        ]);

        $result = mail($to, '[Portfolio] ' . $subject, $this->buildTextBody($name, $email, $subject, $message), $headers);

        if ($result) {
            return true;
        }

        return $this->logMessage($name, $email, $subject, $message);
    }

    /**
     * Corps HTML du mail
     */
    private function buildHtmlBody(string $name, string $email, string $subject, string $message): string
    {
        $date    = date('d/m/Y à H:i');
        $msgHtml = nl2br($message);

        return <<<HTML
        <!DOCTYPE html>
        <html lang="fr">
        <head><meta charset="UTF-8"><title>Nouveau message Portfolio</title></head>
        <body style="font-family: 'Helvetica Neue', Arial, sans-serif; background:#F4F7F6; margin:0; padding:0;">
          <div style="max-width:600px; margin:30px auto; background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 4px 24px rgba(0,0,0,0.08);">
            <div style="background:#111827; color:#FFFFFF; padding:28px 32px;">
              <h1 style="margin:0; font-size:1.4rem; font-weight:600;">📬 Nouveau message</h1>
              <p style="margin:6px 0 0; opacity:0.7; font-size:0.9rem;">Portfolio — Randrianary Todisoa Fikasana</p>
            </div>
            <div style="padding:28px 32px;">
              <table style="width:100%; border-collapse:collapse;">
                <tr><td style="padding:8px 0; color:#4B5563; font-size:0.85rem; width:90px;">Nom</td><td style="padding:8px 0; font-weight:600;">{$name}</td></tr>
                <tr><td style="padding:8px 0; color:#4B5563; font-size:0.85rem;">E-mail</td><td style="padding:8px 0;"><a href="mailto:{$email}" style="color:#0F766E;">{$email}</a></td></tr>
                <tr><td style="padding:8px 0; color:#4B5563; font-size:0.85rem;">Objet</td><td style="padding:8px 0; font-weight:600;">{$subject}</td></tr>
                <tr><td style="padding:8px 0; color:#4B5563; font-size:0.85rem;">Date</td><td style="padding:8px 0; font-size:0.85rem;">{$date}</td></tr>
              </table>
              <hr style="border:none; border-top:1px solid #DDE7E5; margin:20px 0;">
              <h3 style="margin:0 0 12px; color:#111827; font-size:1rem;">Message</h3>
              <div style="background:#F4F7F6; border-left:3px solid #0F766E; padding:16px 20px; border-radius:0 6px 6px 0; line-height:1.7; color:#1F2937;">{$msgHtml}</div>
            </div>
            <div style="background:#F4F7F6; padding:16px 32px; text-align:center; font-size:0.8rem; color:#4B5563;">
              Message envoyé depuis le formulaire de contact du portfolio
            </div>
          </div>
        </body>
        </html>
        HTML;
    }

    /**
     * Corps texte brut du mail
     */
    private function buildTextBody(string $name, string $email, string $subject, string $message): string
    {
        $body  = "Nouveau message depuis le portfolio\n";
        $body .= "=====================================\n";
        $body .= "Nom    : {$name}\n";
        $body .= "Email  : {$email}\n";
        $body .= "Objet  : {$subject}\n";
        $body .= "-------------------------------------\n";
        $body .= "Message :\n{$message}\n";
        $body .= "=====================================\n";
        $body .= "Envoyé le : " . date('d/m/Y à H:i') . "\n";
        return $body;
    }

    /**
     * Enregistre dans les logs (fallback ou debug)
     */
    private function logMessage(string $name, string $email, string $subject, string $message): bool
    {
        $logDir  = BASE_PATH . '/storage/logs';
        $logFile = $logDir . '/messages.log';

        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        $entry  = "[" . date('Y-m-d H:i:s') . "]\n";
        $entry .= "Nom     : {$name}\n";
        $entry .= "Email   : {$email}\n";
        $entry .= "Objet   : {$subject}\n";
        $entry .= "Message : {$message}\n";
        $entry .= str_repeat('-', 60) . "\n";

        $stored = file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX) !== false;
        if ($stored) {
            $this->loggedLocally = true;
        }

        return $stored;
    }

    /**
     * Log de succès d'envoi
     */
    private function logSuccess(string $name, string $email, string $subject): void
    {
        $logDir  = BASE_PATH . '/storage/logs';
        $logFile = $logDir . '/sent.log';

        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        $entry = "[" . date('Y-m-d H:i:s') . "] SENT OK — {$name} <{$email}> — {$subject}\n";
        file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
