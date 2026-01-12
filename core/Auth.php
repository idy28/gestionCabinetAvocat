<?php
/**
 * Gestion de l'authentification
 */

class Auth {
    
    /**
     * Vérifie si l'utilisateur est connecté
     */
    public static function isLoggedIn() {
        return Session::has('user_id') && Session::has('user_role');
    }
    
    /**
     * Vérifie si l'utilisateur a un rôle spécifique
     */
    public static function hasRole($role) {
        if (!self::isLoggedIn()) {
            return false;
        }
        
        $userRole = Session::get('user_role');
        
        // Vérification par nom de rôle
        if (is_string($role)) {
            return $userRole === $role;
        }
        
        // Vérification par tableau de rôles
        if (is_array($role)) {
            return in_array($userRole, $role);
        }
        
        return false;
    }
    
    /**
     * Vérifie si l'utilisateur a au moins un des rôles
     */
    public static function hasAnyRole($roles) {
        if (!self::isLoggedIn()) {
            return false;
        }
        
        $userRole = Session::get('user_role');
        return in_array($userRole, $roles);
    }
    
    /**
     * Vérifie si l'utilisateur est administrateur
     */
    public static function isAdmin() {
        return self::hasRole('Administrateur');
    }
    
    /**
     * Récupère l'ID de l'utilisateur connecté
     */
    public static function userId() {
        return Session::get('user_id');
    }
    
    /**
     * Récupère le rôle de l'utilisateur connecté
     */
    public static function userRole() {
        return Session::get('user_role');
    }
    
    /**
     * Connecte un utilisateur
     */
    public static function login($user) {
        Session::set('user_id', $user['id']);
        Session::set('user_email', $user['email']);
        Session::set('user_nom', $user['nom']);
        Session::set('user_prenom', $user['prenom']);
        Session::set('user_role', $user['role_nom']);
        Session::set('user_role_id', $user['role_id']);
        
        // Mettre à jour la dernière connexion
        $db = Database::getInstance()->getPdo();
        $stmt = $db->prepare("UPDATE users SET derniere_connexion = NOW() WHERE id = ?");
        $stmt->execute([$user['id']]);
        
        // Logger la connexion
        Logger::log('connexion', 'users', $user['id'], 'Connexion réussie');
    }
    
    /**
     * Déconnecte l'utilisateur
     */
    public static function logout() {
        if (self::isLoggedIn()) {
            Logger::log('deconnexion', 'users', self::userId(), 'Déconnexion');
        }
        Session::destroy();
    }
    
    /**
     * Redirige vers la page de connexion si non connecté
     */
    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            header('Location: /login.php');
            exit;
        }
    }
    
    /**
     * Vérifie les permissions et redirige si nécessaire
     */
    public static function requireRole($role) {
        self::requireLogin();
        
        if (!self::hasRole($role)) {
            header('Location: /index.php?error=access_denied');
            exit;
        }
    }
}

