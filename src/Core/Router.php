<?php

namespace gestionEtudiant2\Core;

class Router
{
   private array $routes = [];

    /**
     * Déclare une route GET.
     * Exemple : $router->get('/inscription', InscriptionController::class, 'index');
     */
    public function get(string $uri, string $controller, string $action): void
    {
        $this->addRoute('GET', $uri, $controller, $action);
    }

    /**
     * Déclare une route POST.
     */
    public function post(string $uri, string $controller, string $action): void
    {
        $this->addRoute('POST', $uri, $controller, $action);
    }

    private function addRoute(string $method, string $uri, string $controller, string $action): void
    {
        $this->routes[$method][$uri] = [
            'controller' => $controller,
            'action'     => $action,
        ];
    }

    /**
     * Point d'entrée : analyse la requête et exécute la bonne action.
     */
    public function dispatch(): void
    {
        $uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $method = $_SERVER['REQUEST_METHOD'];

        $route = $this->findRoute($method, $uri);

        if ($route === null) {
            $this->abort(404, "Page introuvable : $uri");
        }

        $this->callController($route['controller'], $route['action']);
    }

    /**
     * Cherche la route correspondant à la méthode + l'URI.
     * Sépare la 404 (route inexistante) de la 405 (mauvaise méthode).
     */
    private function findRoute(string $method, string $uri): ?array
    {
        // La route existe dans une autre méthode HTTP -> 405
        foreach ($this->routes as $httpMethod => $uris) {
            if ($httpMethod !== $method && isset($uris[$uri])) {
                $this->abort(405, "Méthode HTTP non autorisée pour : $uri");
            }
        }

        return $this->routes[$method][$uri] ?? null;
    }

    private function callController(string $controllerClass, string $action): void
    {
        if (!class_exists($controllerClass)) {
            $this->abort(404, "Contrôleur introuvable : $controllerClass");
        }

        $controller = new $controllerClass();

        if (!method_exists($controller, $action)) {
            $this->abort(500, "Action introuvable : $action");
        }

        $controller->$action();
    }

    private function abort(int $code, string $message): void
    {
        http_response_code($code);
        echo $message;
        exit;
    }
}