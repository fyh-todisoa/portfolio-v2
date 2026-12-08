<?php

namespace App\Core;

/**
 * Contrôleur de base
 * Fournit les méthodes communes à tous les contrôleurs
 */
abstract class Controller
{
    /**
     * Rend une vue avec son layout
     */
    protected function render(string $view, array $data = [], string $layout = 'main'): void
    {
        // Rendre disponibles les données dans la vue sans écraser les variables internes
        extract($data, EXTR_SKIP);

        // Capturer le contenu de la vue
        $viewFile = BASE_PATH . '/app/Views/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewFile)) {
            throw new \RuntimeException("Vue introuvable : {$viewFile}");
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        // Inclure le layout
        $layoutFile = BASE_PATH . '/app/Views/layouts/' . $layout . '.php';
        if (!file_exists($layoutFile)) {
            throw new \RuntimeException("Layout introuvable : {$layoutFile}");
        }

        require $layoutFile;
    }

    /**
     * Rend une vue partielle sans layout (pour les fragments)
     */
    protected function renderPartial(string $view, array $data = []): string
    {
        extract($data, EXTR_SKIP);
        $viewFile = BASE_PATH . '/app/Views/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewFile)) {
            throw new \RuntimeException("Vue partielle introuvable : {$viewFile}");
        }

        ob_start();
        require $viewFile;
        return ob_get_clean();
    }

    /**
     * Redirige vers une URL
     */
    protected function redirect(string $url): void
    {
        $safeUrl = str_replace(["\r", "\n"], '', $url);
        header("Location: {$safeUrl}");
        exit;
    }

    /**
     * Retourne une réponse JSON
     */
    protected function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    /**
     * Vérifie si la méthode HTTP est POST
     */
    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /**
     * Retourne la valeur nettoyée d'un champ POST
     */
    protected function input(string $key, string $default = ''): string
    {
        $value = $_POST[$key] ?? $default;
        return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Retourne la valeur brute d'un champ POST (pour les emails avant validation)
     */
    protected function rawInput(string $key, string $default = ''): string
    {
        return trim($_POST[$key] ?? $default);
    }
}
