<?php
/**
 * Contrôleur - Authentification
 */

class AuthController {
    public function login() {
        require_once __DIR__ . '/../config/config.php';
        require_once __DIR__ . '/../config/autoload.php';
        require_once __DIR__ . '/../helpers/functions.php';
        
        // Si déjà connecté, rediriger
        if (Auth::isLoggedIn()) {
            redirect('/');
        }
        
        $error = null;
        
        if (isPost()) {
            $email = post('email');
            $password = post('password');
            $csrfToken = post('csrf_token');
            
            // Vérifier le token CSRF
            if (!Session::verifyCSRFToken($csrfToken)) {
                $error = 'Erreur de sécurité. Veuillez réessayer.';
            } else {
                if (empty($email) || empty($password)) {
                    $error = 'Veuillez remplir tous les champs.';
                } else {
                    $userModel = new UserModel();
                    $user = $userModel->authenticate($email, $password);
                    
                    if ($user) {
                        Auth::login($user);
                        redirect('/');
                    } else {
                        $error = 'Email ou mot de passe incorrect.';
                        Logger::log('tentative_connexion_echouee', 'users', null, "Tentative de connexion avec l'email: $email");
                    }
                }
            }
        }
        
        $pageTitle = 'Connexion';
        include __DIR__ . '/../views/layout/header_simple.php';
        include __DIR__ . '/../views/auth/login.php';
        include __DIR__ . '/../views/layout/footer_simple.php';
    }
    
    public function logout() {
        require_once __DIR__ . '/../config/config.php';
        require_once __DIR__ . '/../config/autoload.php';
        
        Auth::logout();
        redirect('/login');
    }
}

