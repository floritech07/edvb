<?php
// Configuration des erreurs pour le développement
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Configuration de la timezone
date_default_timezone_set('Africa/Abidjan');

// Démarrage de la session
session_start();

// Autoloader simple
spl_autoload_register(function ($class) {
    $paths = [
        'controllers/',
        'models/',
        'config/'
    ];
    
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Routeur simple
$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'index';

try {
    switch ($page) {
        case 'home':
            $controller = new HomeController();
            switch ($action) {
                case 'entree':
                    $controller->entree();
                    break;
                case 'sortie':
                    $controller->sortie();
                    break;
                default:
                    $controller->index();
                    break;
            }
            break;
            
        case 'admin':
            $controller = new AdminController();
            switch ($action) {
                case 'login':
                    $controller->login();
                    break;
                case 'dashboard':
                    $controller->dashboard();
                    break;
                case 'export':
                    $controller->export();
                    break;
                case 'logout':
                    $controller->logout();
                    break;
                default:
                    $controller->login();
                    break;
            }
            break;
            
        default:
            // Redirection vers l'accueil pour les pages inexistantes
            header('Location: ?page=home');
            exit;
    }
} catch (Exception $e) {
    // Gestion des erreurs
    $title = 'Erreur';
    $message = 'Une erreur est survenue. Veuillez réessayer.';
    $success = false;
    
    // En mode développement, afficher l'erreur complète
    if (ini_get('display_errors')) {
        $message = $e->getMessage();
    }
    
    ob_start();
    include 'views/home/message.php';
    $content = ob_get_clean();
    include 'views/layouts/main.php';
}
?>