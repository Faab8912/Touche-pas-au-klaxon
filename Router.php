<?php
/**
 * Routeur principal de l'application
 * Gère les URLs et les dirige vers les bons controllers
 * 
 * @author Fabrice Manho
 */

class Router {
    private $uri;
    private $method;
    
    public function __construct() {
        $this->uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
        $this->method = $_SERVER['REQUEST_METHOD'];
    }
    
    public function dispatch() {
        $uri_parts = explode('/', $this->uri);
        
        // Route: Page d'accueil - Liste des trajets
        if (empty($this->uri) || $this->uri === 'index.php') {
            require_once __DIR__ . '/app/controllers/TrajetController.php';
            $controller = new TrajetController();
            $controller->index();
            return;
        }
        
        // Route: Afficher un trajet
        if (preg_match('#^trajets/(\d+)$#', $this->uri, $matches)) {
            require_once __DIR__ . '/app/controllers/TrajetController.php';
            $controller = new TrajetController();
            $controller->show($matches[1]);
            return;
        }
        
        // Route: Créer un trajet (GET)
        if ($this->uri === 'trajets/create' && $this->method === 'GET') {
            require_once __DIR__ . '/app/controllers/TrajetController.php';
            $controller = new TrajetController();
            $controller->create();
            return;
        }
        
        // Route: Enregistrer un trajet (POST)
        if ($this->uri === 'trajets/store' && $this->method === 'POST') {
            require_once __DIR__ . '/app/controllers/TrajetController.php';
            $controller = new TrajetController();
            $controller->store();
            return;
        }
        
        // Route: Éditer un trajet (GET)
        if (preg_match('#^trajets/edit/(\d+)$#', $this->uri, $matches) && $this->method === 'GET') {
            require_once __DIR__ . '/app/controllers/TrajetController.php';
            $controller = new TrajetController();
            $controller->edit($matches[1]);
            return;
        }
        
        // Route: Mettre à jour un trajet (POST)
        if (preg_match('#^trajets/update/(\d+)$#', $this->uri, $matches) && $this->method === 'POST') {
            require_once __DIR__ . '/app/controllers/TrajetController.php';
            $controller = new TrajetController();
            $controller->update($matches[1]);
            return;
        }
        
        // Route: Supprimer un trajet (POST)
        if (preg_match('#^trajets/delete/(\d+)$#', $this->uri, $matches) && $this->method === 'POST') {
            require_once __DIR__ . '/app/controllers/TrajetController.php';
            $controller = new TrajetController();
            $controller->destroy($matches[1]);
            return;
        }
        
        // Route: Login (GET)
        if ($this->uri === 'login' && $this->method === 'GET') {
            require_once __DIR__ . '/app/views/auth/login.php';
            return;
        }
        
        // Route: Login (POST)
        if ($this->uri === 'login' && $this->method === 'POST') {
            require_once __DIR__ . '/app/controllers/AuthController.php';
            $controller = new AuthController();
            $controller->login();
            return;
        }
        
        // Route: Logout
        if ($this->uri === 'logout') {
            session_destroy();
            header('Location: /');
            exit;
        }
        
        // Route: 404 - Page non trouvée
        http_response_code(404);
        echo "<h1>404 - Page non trouvée</h1>";
    }
}