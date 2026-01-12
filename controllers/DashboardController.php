<?php
/**
 * Contrôleur - Dashboard
 */

class DashboardController {
    public function index() {
        require_once __DIR__ . '/../config/config.php';
        require_once __DIR__ . '/../config/autoload.php';
        require_once __DIR__ . '/../helpers/functions.php';
        
        Auth::requireLogin();
        
        // Modèles
        $clientModel = new ClientModel();
        $dossierModel = new DossierModel();
        $audienceModel = new AudienceModel();
        $factureModel = new FactureModel();
        
        // Statistiques
        $totalClients = $clientModel->count();
        $dossiersEnCours = $dossierModel->getEnCours();
        $audiencesAVenir = $audienceModel->countUpcoming();
        $facturesImpayees = $factureModel->countImpayees();
        $revenuMensuel = $factureModel->getRevenuMensuel();
        
        // Dossiers par statut
        $dossiersParStatut = $dossierModel->countByStatut();
        
        // Audiences à venir
        $audiencesProchaines = $audienceModel->getUpcoming(5);
        
        // Activités récentes
        $logsRecents = Logger::getRecentLogs(10);
        
        $pageTitle = 'Tableau de bord';
        include __DIR__ . '/../views/layout/header.php';
        include __DIR__ . '/../views/dashboard.php';
        include __DIR__ . '/../views/layout/footer.php';
    }
}

