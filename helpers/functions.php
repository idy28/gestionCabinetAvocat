<?php
/**
 * Fonctions utilitaires
 */

/**
 * Échappe les données pour l'affichage HTML
 */
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Formate une date
 */
function formatDate($date, $format = 'd/m/Y') {
    if (empty($date)) {
        return '-';
    }
    $dateObj = new DateTime($date);
    return $dateObj->format($format);
}

/**
 * Formate une date avec heure
 */
function formatDateTime($datetime, $format = 'd/m/Y à H:i') {
    if (empty($datetime)) {
        return '-';
    }
    $dateObj = new DateTime($datetime);
    return $dateObj->format($format);
}

/**
 * Formate un montant
 */
function formatMoney($amount) {
    return number_format($amount, 2, ',', ' ') . ' €';
}

/**
 * Génère un numéro unique pour facture
 */
function generateFactureNumber() {
    $db = Database::getInstance()->getPdo();
    
    $year = date('Y');
    $stmt = $db->prepare("
        SELECT COUNT(*) as count 
        FROM factures 
        WHERE numero_facture LIKE ? 
        AND YEAR(created_at) = ?
    ");
    $prefix = FACTURE_PREFIX . $year . '-';
    $stmt->execute([$prefix . '%', $year]);
    $result = $stmt->fetch();
    
    $nextNumber = ($result['count'] ?? 0) + 1;
    return $prefix . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
}

/**
 * Génère un numéro unique pour dossier
 */
function generateDossierNumber() {
    $db = Database::getInstance()->getPdo();
    
    $year = date('Y');
    $stmt = $db->prepare("
        SELECT COUNT(*) as count 
        FROM dossiers 
        WHERE numero_dossier LIKE ? 
        AND YEAR(created_at) = ?
    ");
    $prefix = DOSSIER_PREFIX . $year . '-';
    $stmt->execute([$prefix . '%', $year]);
    $result = $stmt->fetch();
    
    $nextNumber = ($result['count'] ?? 0) + 1;
    return $prefix . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
}

/**
 * Vérifie si un fichier est autorisé
 */
function isAllowedFileType($filename) {
    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    return in_array($extension, ALLOWED_FILE_TYPES);
}

/**
 * Redirige vers une URL
 */
function redirect($url) {
    // Enlever le .php si présent et normaliser
    $url = str_replace('.php', '', $url);
    $url = ltrim($url, '/');
    
    // Construire l'URL complète
    $baseUrl = rtrim(APP_URL, '/');
    $fullUrl = $baseUrl . '/' . $url;
    
    header("Location: $fullUrl");
    exit;
}

/**
 * Affiche un message flash
 */
function flash($message, $type = 'info') {
    Session::set('flash_message', $message);
    Session::set('flash_type', $type);
}

/**
 * Récupère et supprime le message flash
 */
function getFlash() {
    $message = Session::get('flash_message');
    $type = Session::get('flash_type', 'info');
    
    if ($message) {
        Session::remove('flash_message');
        Session::remove('flash_type');
        return ['message' => $message, 'type' => $type];
    }
    
    return null;
}

/**
 * Vérifie si la requête est POST
 */
function isPost() {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/**
 * Récupère une valeur POST
 */
function post($key, $default = null) {
    return $_POST[$key] ?? $default;
}

/**
 * Récupère une valeur GET
 */
function get($key, $default = null) {
    return $_GET[$key] ?? $default;
}

/**
 * Génère une URL propre (sans .php)
 */
function url($path = '', $params = []) {
    $baseUrl = rtrim(APP_URL, '/');
    $path = ltrim($path, '/');
    $path = str_replace('.php', '', $path); // Enlever .php si présent
    
    $url = $baseUrl . '/' . $path;
    
    if (!empty($params)) {
        $url .= '?' . http_build_query($params);
    }
    
    return $url;
}

