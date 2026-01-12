<?php
/**
 * Contrôleur - Download
 */

class DownloadController {
    public function handle() {
        require_once __DIR__ . '/../config/config.php';
        require_once __DIR__ . '/../config/autoload.php';
        require_once __DIR__ . '/../helpers/functions.php';

        Auth::requireLogin();

        $documentId = $_GET['id'] ?? null;
        
        if (!$documentId) {
            die('Document introuvable.');
        }
        
        $documentModel = new DocumentModel();
        $document = $documentModel->getById($documentId);
        
        if (!$document || !file_exists($document['chemin_fichier'])) {
            die('Document introuvable.');
        }
        
        // Vérifier les permissions (l'utilisateur doit avoir accès au dossier)
        $dossierModel = new DossierModel();
        $dossier = $dossierModel->getById($document['dossier_id']);
        
        if (!$dossier) {
            die('Accès refusé.');
        }
        
        // Logger le téléchargement
        Logger::log('telechargement', 'documents', $documentId, "Téléchargement: " . $document['nom_original']);
        
        // Envoyer le fichier
        header('Content-Type: ' . $document['type_mime']);
        header('Content-Disposition: attachment; filename="' . $document['nom_original'] . '"');
        header('Content-Length: ' . $document['taille_fichier']);
        readfile($document['chemin_fichier']);
        exit;
    }
}
