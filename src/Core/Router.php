<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, string $handler): void
    {
        $this->routes['GET'][] = ['path' => $path, 'handler' => $handler];
    }

    public function post(string $path, string $handler): void
    {
        $this->routes['POST'][] = ['path' => $path, 'handler' => $handler];
    }

    public function dispatch(): void
    {
        Auth::start();

        $method = $_SERVER['REQUEST_METHOD'];
        $uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Supprime le préfixe du sous-dossier (ex. /GUILLJIM/GUILLJIM/public)
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        if ($base !== '' && str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
        }
        $uri = rtrim($uri, '/') ?: '/';

        // Secu setup : aucun compte admin → redirection vers /setup
        $setupRoutes = ['/setup', '/setup-post'];
        if (!in_array($uri, $setupRoutes, true) && !\App\Model\User::hasAdmin()) {
            header('Location: ' . $this->baseUrl() . '/setup');
            exit;
        }

        // Secu auth : non connecté → redirection vers /login
        $public = ['/login', '/login-post', '/setup', '/setup-post'];
        if (!in_array($uri, $public, true) && !Auth::check()) {
            header('Location: ' . $this->baseUrl() . '/login');
            exit;
        }

        foreach ($this->routes[$method] ?? [] as $route) {
            // remplacer {param} par un groupe de capture
            // 
            $pattern = preg_replace('/\{[^}]+\}/', '([^/]+)', $route['path']);
            if (preg_match('#^' . $pattern . '$#', $uri, $matches)) {
                $params = [];
                if (isset($matches[1])) {
                    // récupérer le nom du paramètre depuis le chemin original
                    preg_match('/\{(\w+)\}/', $route['path'], $paramName);
                    if ($paramName) {
                        $params[$paramName[1]] = $matches[1];
                    }
                }
                $this->call($route['handler'], $params);
                return;
            }
        }

        http_response_code(404);
        echo '<h1>404 — Page not found</h1>';
    }

    private function call(string $handler, array $params): void
    {
        [$controllerName, $action] = explode('@', $handler);
        $class = "App\\Controller\\{$controllerName}";

        if (!class_exists($class)) {
            throw new \RuntimeException("Controller {$class} not found.");
        }

        $controller = new $class(TwigFactory::create());
        $controller->$action($params);
    }

    private function baseUrl(): string
    {
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        return $base === '.' ? '' : $base;
    }
}
