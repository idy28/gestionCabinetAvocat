<?php
/**
 * Configuration générale de l'application
 */

// Configuration de l'application
define('APP_NAME', 'Gestion Cabinet Avocat');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/gestionCabinetAvocat');

// Configuration des sessions
define('SESSION_LIFETIME', 3600); // 1 heure
define('SESSION_NAME', 'CABINET_SESSION');

// Configuration de sécurité
define('CSRF_TOKEN_NAME', 'csrf_token');
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 minutes

// Configuration des fichiers
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 10485760); // 10 MB
define('ALLOWED_FILE_TYPES', ['pdf', 'doc', 'docx', 'txt', 'jpg', 'jpeg', 'png']);

// Configuration des factures
define('TAUX_TVA_DEFAULT', 20.00);
define('FACTURE_PREFIX', 'FAC-');
define('DOSSIER_PREFIX', 'DOS-');

// Configuration des logs
define('LOG_ENABLED', true);
define('LOG_FILE', __DIR__ . '/../logs/app.log');

// Timezone
date_default_timezone_set('Europe/Paris');

// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}

