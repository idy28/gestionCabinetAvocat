<?php
/**
 * Contrôleur - Logs
 */

class LogsController
{
    public function handle()
    {
        require_once __DIR__ . '/../config/config.php';
        require_once __DIR__ . '/../config/autoload.php';
        require_once __DIR__ . '/../helpers/functions.php';

        Auth::requireLogin();

        $limit = get('limit', 50);
        $logs = Logger::getRecentLogs($limit);

        $pageTitle = 'Journal des activités';
        include __DIR__ . '/../views/layout/header.php';
        include __DIR__ . '/../views/logs/list.php';
        include __DIR__ . '/../views/layout/footer.php';
    }
}
