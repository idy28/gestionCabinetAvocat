<?php
/**
 * Routeur centralisé
 */

class Router
{
    private $routes = [];
    private $currentRoute = null;

    public function __construct()
    {
        $this->registerRoutes();
    }

    /**
     * Enregistre toutes les routes
     */
    private function registerRoutes()
    {
        // Routes publiques
        $this->routes['login'] = [
            'controller' => 'AuthController',
            'method' => 'login',
            'public' => true
        ];

        $this->routes['logout'] = [
            'controller' => 'AuthController',
            'method' => 'logout',
            'public' => false
        ];

        // Routes protégées
        $this->routes[''] = [
            'controller' => 'DashboardController',
            'method' => 'index',
            'public' => false
        ];

        $this->routes['clients'] = [
            'controller' => 'ClientsController',
            'method' => 'handle',
            'public' => false
        ];

        $this->routes['dossiers'] = [
            'controller' => 'DossiersController',
            'method' => 'handle',
            'public' => false
        ];

        $this->routes['audiences'] = [
            'controller' => 'AudiencesController',
            'method' => 'handle',
            'public' => false
        ];

        $this->routes['factures'] = [
            'controller' => 'FacturesController',
            'method' => 'handle',
            'public' => false
        ];

        $this->routes['documents'] = [
            'controller' => 'DocumentsController',
            'method' => 'handle',
            'public' => false
        ];

        $this->routes['users'] = [
            'controller' => 'UsersController',
            'method' => 'handle',
            'public' => false,
            'role' => 'Administrateur'
        ];

        $this->routes['journal'] = [
            'controller' => 'LogsController',
            'method' => 'handle',
            'public' => false
        ];

        $this->routes['download'] = [
            'controller' => 'DownloadController',
            'method' => 'handle',
            'public' => false
        ];
    }

    /**
     * Récupère la route actuelle depuis l'URL
     */
    public function getCurrentRoute()
    {
        if ($this->currentRoute !== null) {
            return $this->currentRoute;
        }

        $uri = $_SERVER['REQUEST_URI'] ?? '/';

        // Enlever les paramètres de requête
        $uri = strtok($uri, '?');

        // Obtenir le script name (index.php ou router.php)
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
        $scriptDir = dirname($scriptName);

        // Si le script est dans un sous-dossier, enlever ce chemin
        if ($scriptDir !== '/' && $scriptDir !== '.') {
            $scriptDir = rtrim($scriptDir, '/');
            if (strpos($uri, $scriptDir) === 0) {
                $uri = substr($uri, strlen($scriptDir));
            }
        }

        // Enlever index.php ou router.php si présent
        $uri = str_replace('/index.php', '', $uri);
        $uri = str_replace('/router.php', '', $uri);

        // Nettoyer l'URI
        $uri = trim($uri, '/');

        // Si vide, c'est la route d'accueil
        if (empty($uri)) {
            $uri = '';
        }

        $this->currentRoute = $uri;
        return $this->currentRoute;
    }

    /**
     * Trouve la route correspondante
     */
    public function match()
    {
        $route = $this->getCurrentRoute();

        if (isset($this->routes[$route])) {
            return $this->routes[$route];
        }

        // Route non trouvée
        return null;
    }

    /**
     * Dispatch la requête vers le bon contrôleur
     */
    public function dispatch()
    {
        $route = $this->match();

        if (!$route) {
            http_response_code(404);
            die('Page non trouvée (404)');
        }

        // Vérifier l'authentification
        if (!$route['public']) {
            Auth::requireLogin();

            // Vérifier les rôles si nécessaire
            if (isset($route['role'])) {
                Auth::requireRole($route['role']);
            }
        }

        // Charger le contrôleur
        $controllerName = $route['controller'];
        $controllerFile = __DIR__ . '/../controllers/' . $controllerName . '.php';

        if (!file_exists($controllerFile)) {
            http_response_code(500);
            die("Contrôleur non trouvé: $controllerName");
        }

        require_once $controllerFile;

        // Instancier et appeler la méthode
        $controller = new $controllerName();
        $method = $route['method'];

        if (method_exists($controller, $method)) {
            $controller->$method();
        } else {
            http_response_code(500);
            die("Méthode non trouvée: $method dans $controllerName");
        }
    }

    /**
     * Génère une URL pour une route
     */
    public static function url($route = '', $params = [])
    {
        $baseUrl = rtrim(APP_URL, '/');
        $url = $baseUrl . '/' . ltrim($route, '/');

        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }

        return $url;
    }
}

