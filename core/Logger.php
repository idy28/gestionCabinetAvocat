<?php
/**
 * Système de logs d'activités
 */

class Logger {
    
    /**
     * Enregistre une activité
     */
    public static function log($action, $table = null, $recordId = null, $details = null) {
        if (!LOG_ENABLED) {
            return;
        }
        
        try {
            $db = Database::getInstance()->getPdo();
            
            $userId = Auth::isLoggedIn() ? Auth::userId() : null;
            $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
            $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;
            
            $stmt = $db->prepare("
                INSERT INTO logs_activites 
                (user_id, action, table_affectee, enregistrement_id, details, ip_address, user_agent)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $userId,
                $action,
                $table,
                $recordId,
                $details,
                $ipAddress,
                $userAgent
            ]);
        } catch (Exception $e) {
            // En cas d'erreur, on log dans un fichier
            error_log("Erreur lors de l'enregistrement du log : " . $e->getMessage());
        }
    }
    
    /**
     * Récupère les logs récents
     */
    public static function getRecentLogs($limit = 50) {
        $db = Database::getInstance()->getPdo();
        
        $stmt = $db->prepare("
            SELECT l.*, u.nom, u.prenom, u.email
            FROM logs_activites l
            LEFT JOIN users u ON l.user_id = u.id
            ORDER BY l.created_at DESC
            LIMIT ?
        ");
        
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
    
    /**
     * Récupère les logs d'un utilisateur
     */
    public static function getUserLogs($userId, $limit = 50) {
        $db = Database::getInstance()->getPdo();
        
        $stmt = $db->prepare("
            SELECT * FROM logs_activites
            WHERE user_id = ?
            ORDER BY created_at DESC
            LIMIT ?
        ");
        
        $stmt->execute([$userId, $limit]);
        return $stmt->fetchAll();
    }
}

