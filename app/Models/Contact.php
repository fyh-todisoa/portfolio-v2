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
            $plainName    = html_entity_decode($name, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $plainSubject = html_entity_decode($subject, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $reply->Subject = 'Confirmation de réception : ' . $plainSubject;
            $reply->Body    = <<<HTML
            <!doctype html>
            <html lang="fr">
            <head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Confirmation de réception</title></head>
            <body style="margin:0;padding:24px 12px;background:#f3f6f7;font-family:Arial,Helvetica,sans-serif;color:#263238;">
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
                <tr><td align="center">
                  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px;border-collapse:separate;border-spacing:0;background:#ffffff;border-radius:16px;overflow:hidden;">
                    <tr><td style="padding:30px 34px;background:#111827;color:#ffffff;">
                      <p style="margin:0 0 10px;color:#7dd3c7;font-size:12px;font-weight:bold;letter-spacing:1.5px;text-transform:uppercase;">Portfolio · Message reçu</p>
                      <h1 style="margin:0;font-size:24px;line-height:1.3;">Merci de m’avoir contacté</h1>
                    </td></tr>
                    <tr><td style="padding:32px 34px;font-size:15px;line-height:1.8;">
                      <p style="margin:0 0 16px;">Bonjour <strong>{$name}</strong>,</p>
                      <p style="margin:0 0 16px;">Je vous remercie d’avoir pris le temps de m’écrire au sujet de <strong>« {$subject} »</strong>.</p>
                      <p style="margin:0 0 24px;">Votre message m’est bien parvenu. Je l’examinerai avec attention et vous répondrai à cette adresse dans les meilleurs délais.</p>
                      <p style="margin:0;">Bien cordialement,</p>
                      <p style="margin:4px 0 0;font-weight:bold;color:#111827;">Randrianary Todisoa Fikasana</p>
                      <p style="margin:2px 0 0;color:#52616b;font-size:13px;">Assistant Administratif &amp; Gestion Informatique</p>
                    </td></tr>
                    <tr><td style="padding:16px 34px;background:#f7f9fa;color:#66737b;font-size:12px;">Cet accusé de réception est automatique. Vous pouvez répondre directement à cet e-mail pour poursuivre l’échange.</td></tr>
                  </table>
                </td></tr>
              </table>
            </body>
            </html>
            HTML;
            $reply->AltBody = "Bonjour {$plainName},\n\n"
                . "Je vous remercie d’avoir pris le temps de m’écrire au sujet de « {$plainSubject} ».\n"
                . "Votre message m’est bien parvenu. Je l’examinerai avec attention et vous répondrai dans les meilleurs délais.\n\n"
                . "Bien cordialement,\nRandrianary Todisoa Fikasana\n"
                . "Assistant Administratif & Gestion Informatique";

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
        $date         = date('d/m/Y à H:i');
        $msgHtml      = nl2br($message);
        $replySubject = rawurlencode('Re: [Portfolio] ' . html_entity_decode($subject, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $replyHref    = htmlspecialchars('mailto:' . $email . '?subject=' . $replySubject, ENT_QUOTES, 'UTF-8');

        return <<<HTML
        <!doctype html>
        <html lang="fr">
        <head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Nouveau message Portfolio</title></head>
        <body style="margin:0;padding:24px 12px;background:#f3f6f7;font-family:Arial,Helvetica,sans-serif;color:#263238;">
          <div style="display:none;max-height:0;overflow:hidden;opacity:0;">Nouveau message reçu depuis le formulaire du portfolio.</div>
          <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
            <tr><td align="center">
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:640px;border-collapse:separate;border-spacing:0;background:#ffffff;border-radius:16px;overflow:hidden;">
                <tr><td style="padding:30px 34px;background:#111827;color:#ffffff;">
                  <p style="margin:0 0 10px;color:#7dd3c7;font-size:12px;font-weight:bold;letter-spacing:1.5px;text-transform:uppercase;">Portfolio · Nouveau message</p>
                  <h1 style="margin:0;font-size:25px;line-height:1.3;">Vous avez reçu un message</h1>
                  <p style="margin:9px 0 0;color:#cbd5e1;font-size:14px;">Randrianary Todisoa Fikasana</p>
                </td></tr>
                <tr><td style="padding:28px 34px 32px;">
                  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;background:#f7f9fa;border-radius:10px;">
                    <tr><td style="padding:11px 16px;color:#64748b;font-size:13px;width:86px;">Nom</td><td style="padding:11px 16px 11px 0;color:#111827;font-size:14px;font-weight:bold;">{$name}</td></tr>
                    <tr><td style="padding:11px 16px;color:#64748b;font-size:13px;">E-mail</td><td style="padding:11px 16px 11px 0;font-size:14px;"><a href="mailto:{$email}" style="color:#0f766e;text-decoration:none;">{$email}</a></td></tr>
                    <tr><td style="padding:11px 16px;color:#64748b;font-size:13px;">Objet</td><td style="padding:11px 16px 11px 0;color:#111827;font-size:14px;font-weight:bold;">{$subject}</td></tr>
                    <tr><td style="padding:11px 16px;color:#64748b;font-size:13px;">Reçu le</td><td style="padding:11px 16px 11px 0;color:#334155;font-size:14px;">{$date}</td></tr>
                  </table>
                  <h2 style="margin:26px 0 12px;color:#111827;font-size:17px;">Message</h2>
                  <div style="padding:18px 20px;border-left:4px solid #0f766e;border-radius:0 10px 10px 0;background:#f3f6f7;color:#334155;font-size:15px;line-height:1.7;overflow-wrap:anywhere;">{$msgHtml}</div>
                  <table role="presentation" cellspacing="0" cellpadding="0" style="margin:26px 0 0;border-collapse:collapse;">
                    <tr><td style="border-radius:8px;background:#0f766e;text-align:center;">
                      <a href="{$replyHref}" style="display:inline-block;padding:13px 22px;border:1px solid #0f766e;border-radius:8px;color:#ffffff;font-size:14px;font-weight:bold;text-decoration:none;">Répondre directement à {$name}</a>
                    </td></tr>
                  </table>
                  <p style="margin:13px 0 0;color:#64748b;font-size:12px;line-height:1.5;">Le bouton ouvre un nouveau message adressé à {$email}. La fonction « Répondre » de votre messagerie fonctionne également.</p>
                </td></tr>
                <tr><td style="padding:17px 34px;background:#f7f9fa;color:#64748b;font-size:12px;text-align:center;">Notification automatique du formulaire de contact du portfolio.</td></tr>
              </table>
            </td></tr>
          </table>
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
