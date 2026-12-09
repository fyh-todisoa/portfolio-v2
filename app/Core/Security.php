<?php

namespace App\Core;

/**
 * Sécurité — CSRF, validation, nettoyage, rate limiting IP
 */
class Security
{
    private const CSRF_COOKIE = '_csrf_nonce';
    private const CSRF_TTL = 7200;

    /**
     * Génère un token signé lié à un cookie, sans dépendre du stockage de session
     */
    public static function generateCsrfToken(): string
    {
        return self::createCsrfToken(self::csrfNonce(), time());
    }

    /**
     * Renouvelle le nonce CSRF et le cookie correspondant
     */
    public static function regenerateCsrfToken(): string
    {
        return self::createCsrfToken(self::csrfNonce(true), time());
    }

    /**
     * Vérifie le token CSRF
     */
    public static function verifyCsrfToken(string $token): bool
    {
        $parts = explode('.', $token);
        if (
            count($parts) !== 3
            || !ctype_digit($parts[0])
            || !preg_match('/\A[a-f0-9]{64}\z/', $parts[1])
            || !preg_match('/\A[a-f0-9]{64}\z/', $parts[2])
        ) {
            return false;
        }

        [$issuedAt, $nonce, $signature] = $parts;
        $issuedAt = (int)$issuedAt;
        $now = time();
        $cookieNonce = $_COOKIE[self::CSRF_COOKIE] ?? '';

        if (
            $issuedAt > $now + 60
            || $now - $issuedAt > self::CSRF_TTL
            || !is_string($cookieNonce)
            || !hash_equals($cookieNonce, $nonce)
        ) {
            return false;
        }

        $expected = hash_hmac('sha256', $parts[0] . '.' . $nonce, self::csrfSecret());
        return hash_equals($expected, $signature);
    }

    private static function csrfNonce(bool $rotate = false): string
    {
        $nonce = $_COOKIE[self::CSRF_COOKIE] ?? '';
        if ($rotate || !is_string($nonce) || !preg_match('/\A[a-f0-9]{64}\z/', $nonce)) {
            $nonce = bin2hex(random_bytes(32));
            $forwardedProto = strtolower(trim(explode(',', $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')[0]));
            $secure = (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off')
                || $forwardedProto === 'https';

            setcookie(self::CSRF_COOKIE, $nonce, [
                'expires'  => time() + self::CSRF_TTL,
                'path'     => '/',
                'secure'   => $secure,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            $_COOKIE[self::CSRF_COOKIE] = $nonce;
        }

        return $nonce;
    }

    private static function createCsrfToken(string $nonce, int $issuedAt): string
    {
        $payload = $issuedAt . '.' . $nonce;
        return $payload . '.' . hash_hmac('sha256', $payload, self::csrfSecret());
    }

    private static function csrfSecret(): string
    {
        $config = require BASE_PATH . '/config/app.php';
        $secret = $config['app_secret_key'] ?? '';

        if (!is_string($secret) || strlen($secret) < 32) {
            throw new \RuntimeException('APP_SECRET_KEY doit contenir au moins 32 caractères.');
        }

        return $secret;
    }

    /**
     * Champ CSRF HTML à insérer dans les formulaires
     */
    public static function csrfField(): string
    {
        $token = self::generateCsrfToken();
        return '<input type="hidden" name="_csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }

    /**
     * Nettoie et échappe une chaîne pour l'affichage HTML
     */
    public static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Valide une adresse e-mail
     */
    public static function validateEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Vérifie la longueur d'une chaîne
     */
    public static function validateLength(string $value, int $min, int $max): bool
    {
        $len = mb_strlen(trim($value), 'UTF-8');
        return $len >= $min && $len <= $max;
    }

    /**
     * Rate limiting par SESSION (simple)
     */
    public static function checkRateLimit(string $key, int $maxAttempts = 3, int $windowSeconds = 300): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $sessionKey = '_rate_' . $key;
        $now        = time();

        if (!isset($_SESSION[$sessionKey])) {
            $_SESSION[$sessionKey] = ['count' => 0, 'start' => $now];
        }

        $data = &$_SESSION[$sessionKey];

        if ($now - $data['start'] > $windowSeconds) {
            $data = ['count' => 0, 'start' => $now];
        }

        $data['count']++;
        return $data['count'] <= $maxAttempts;
    }

    /**
     * Rate limiting par IP (via fichier, plus robuste)
     */
    public static function checkRateLimitByIp(string $key, int $maxAttempts = 5, int $windowSeconds = 300): bool
    {
        $ip      = self::getClientIp();
        $hash    = md5($ip . $key);
        $logDir  = defined('BASE_PATH') ? BASE_PATH . '/storage/rate_limits' : sys_get_temp_dir();

        if (!is_dir($logDir)) {
            @mkdir($logDir, 0700, true);
        }

        $file = $logDir . '/' . $hash . '.json';
        $now  = time();
        $data = ['count' => 0, 'start' => $now];

        if (file_exists($file)) {
            $raw = file_get_contents($file);
            if ($raw) {
                $data = json_decode($raw, true) ?? $data;
            }
        }

        if ($now - $data['start'] > $windowSeconds) {
            $data = ['count' => 0, 'start' => $now];
        }

        $data['count']++;
        file_put_contents($file, json_encode($data), LOCK_EX);

        return $data['count'] <= $maxAttempts;
    }

    /**
     * Récupère l'IP du client (avec proxy)
     */
    public static function getClientIp(): string
    {
        $remoteAddress = trim($_SERVER['REMOTE_ADDR'] ?? '');
        if (!filter_var($remoteAddress, FILTER_VALIDATE_IP)) {
            return '0.0.0.0';
        }

        $config = require BASE_PATH . '/config/app.php';
        if (!in_array($remoteAddress, $config['trusted_proxies'] ?? [], true)) {
            return $remoteAddress;
        }

        foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP'] as $key) {
            if (empty($_SERVER[$key])) {
                continue;
            }

            $forwardedAddress = trim(explode(',', $_SERVER[$key])[0]);
            if (filter_var($forwardedAddress, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return $forwardedAddress;
            }
        }

        return $remoteAddress;
    }

    /**
     * Sanitise un nom de fichier
     */
    public static function sanitizeFilename(string $filename): string
    {
        return preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);
    }

    /**
     * Génère un nonce aléatoire (pour CSP inline scripts)
     */
    public static function generateNonce(): string
    {
        return base64_encode(random_bytes(16));
    }
}
