<?php

namespace App\Core;

/**
 * Sécurité — CSRF, validation, nettoyage, rate limiting IP
 */
class Security
{
    private static string $tokenKey = '_csrf_token';

    /**
     * Génère un token CSRF et le stocke en session
     */
    public static function generateCsrfToken(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (empty($_SESSION[self::$tokenKey])) {
            $_SESSION[self::$tokenKey] = bin2hex(random_bytes(32));
        }

        return $_SESSION[self::$tokenKey];
    }

    /**
     * Régénère un nouveau token CSRF (après succès)
     */
    public static function regenerateCsrfToken(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $_SESSION[self::$tokenKey] = bin2hex(random_bytes(32));
        return $_SESSION[self::$tokenKey];
    }

    /**
     * Vérifie le token CSRF
     */
    public static function verifyCsrfToken(string $token): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (empty($token)) {
            return false;
        }

        $stored = $_SESSION[self::$tokenKey] ?? '';
        if (empty($stored)) {
            return false;
        }

        return hash_equals($stored, $token);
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
