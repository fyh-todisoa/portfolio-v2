<?php

namespace App\Core;

/**
 * Router — gestion des routes HTTP
 */
class Router
{
    private array $routes = [];

    public function add(string $method, string $uri, string $controller, string $action): void
    {
        $this->routes[] = [
            'method'     => strtoupper($method),
            'uri'        => $uri,
            'controller' => $controller,
            'action'     => $action,
        ];
    }

    public function dispatch(): void
    {
        $rawUri        = $_SERVER['REQUEST_URI'] ?? '/';
        $requestUri    = urldecode((string)(parse_url($rawUri, PHP_URL_PATH) ?? '/'));
        $requestMethod = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

        // Retirer le sous-dossier de l'URL si nécessaire
        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        if ($basePath !== '' && str_starts_with($requestUri, $basePath)) {
            $requestUri = substr($requestUri, strlen($basePath));
        }

        $requestUri = '/' . ltrim($requestUri, '/');

        foreach ($this->routes as $route) {
            $pattern = $this->buildPattern($route['uri']);
            if (
                $route['method'] === $requestMethod
                && preg_match($pattern, $requestUri, $matches)
            ) {
                array_shift($matches);
                $controllerClass = 'App\\Controllers\\' . $route['controller'];

                if (!class_exists($controllerClass)) {
                    $this->abort(500, "Contrôleur introuvable : {$controllerClass}");
                    return;
                }

                $controller = new $controllerClass();
                $action     = $route['action'];

                if (!method_exists($controller, $action)) {
                    $this->abort(500, "Action introuvable : {$action}");
                    return;
                }

                call_user_func_array([$controller, $action], $matches);
                return;
            }
        }

        // Aucune route trouvée
        $this->abort(404);
    }

    private function buildPattern(string $uri): string
    {
        // Convertir {param} en groupes de capture
        $pattern = preg_replace('/\{[a-zA-Z_]+\}/', '([^/]+)', $uri);
        return '#^' . $pattern . '$#';
    }

    private function abort(int $code, string $message = ''): void
    {
        http_response_code($code);

        $errorView = BASE_PATH . "/app/Views/errors/{$code}.php";
        if (file_exists($errorView)) {
            require $errorView;
        } else {
            echo "<h1>Erreur {$code}</h1>";
            if ($message) {
                echo "<p>" . htmlspecialchars($message) . "</p>";
            }
        }
    }
}
