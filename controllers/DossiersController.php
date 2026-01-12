<?php
/**
 * Contrôleur - Dossiers
 */

class DossiersController {
    public function handle() {
        require_once __DIR__ . '/../config/config.php';
        require_once __DIR__ . '/../config/autoload.php';
        require_once __DIR__ . '/../helpers/functions.php';

        Auth::requireLogin();

        $dossierModel = new DossierModel();
        $clientModel = new ClientModel();
        $userModel = new UserModel();
        $action = get('action', 'list');
        $id = get('id');
        
        // Traitement des actions
        if (isPost()) {
            $csrfToken = post('csrf_token');
            
            if (!Session::verifyCSRFToken($csrfToken)) {
                flash('Erreur de sécurité.', 'danger');
                redirect('/dossiers');
            }
            
            if ($action === 'create') {
                $data = [
                    'numero_dossier' => generateDossierNumber(),
                    'client_id' => post('client_id'),
                    'avocat_id' => post('avocat_id'),
                    'type_dossier' => post('type_dossier'),
                    'titre' => post('titre'),
                    'description' => post('description'),
                    'statut' => post('statut', 'en_cours'),
                    'date_ouverture' => post('date_ouverture'),
                    'montant_honoraires' => post('montant_honoraires', 0)
                ];
                
                $dossierId = $dossierModel->create($data);
                Logger::log('creation', 'dossiers', $dossierId, 'Création d\'un nouveau dossier');
                flash('Dossier créé avec succès.', 'success');
                redirect('/dossiers?action=view&id=' . $dossierId);
            }
            
            if ($action === 'update' && $id) {
                $data = [
                    'client_id' => post('client_id'),
                    'avocat_id' => post('avocat_id'),
                    'type_dossier' => post('type_dossier'),
                    'titre' => post('titre'),
                    'description' => post('description'),
                    'statut' => post('statut'),
                    'date_ouverture' => post('date_ouverture'),
                    'date_cloture' => post('date_cloture') ?: null,
                    'montant_honoraires' => post('montant_honoraires', 0)
                ];
                
                if ($dossierModel->update($id, $data)) {
                    Logger::log('modification', 'dossiers', $id, 'Modification d\'un dossier');
                    flash('Dossier modifié avec succès.', 'success');
                    redirect('/dossiers?action=view&id=' . $id);
                } else {
                    flash('Erreur lors de la modification.', 'danger');
                }
            }
            
            if ($action === 'delete' && $id) {
                if ($dossierModel->delete($id)) {
                    Logger::log('suppression', 'dossiers', $id, 'Suppression d\'un dossier');
                    flash('Dossier supprimé avec succès.', 'success');
                } else {
                    flash('Erreur lors de la suppression.', 'danger');
                }
                redirect('/dossiers');
            }
        }
        
        // Récupération des données
        $dossiers = [];
        $dossier = null;
        $clients = [];
        $avocats = [];
        $audiences = [];
        $documents = [];
        $factures = [];
        
        if ($action === 'list') {
            $filters = [];
            if (get('statut')) {
                $filters['statut'] = get('statut');
            }
            if (get('type')) {
                $filters['type'] = get('type');
            }
            if (get('avocat_id')) {
                $filters['avocat_id'] = get('avocat_id');
            }
            $dossiers = $dossierModel->getAll($filters);
        } elseif ($action === 'create') {
            $clients = $clientModel->getAll();
            $avocats = $userModel->getAvocats();
        } elseif ($action === 'view' || $action === 'edit') {
            $dossier = $dossierModel->getById($id);
            if (!$dossier) {
                flash('Dossier introuvable.', 'danger');
                redirect('/dossiers');
            }
            if ($action === 'view') {
                $audienceModel = new AudienceModel();
                $audiences = $audienceModel->getAll(['dossier_id' => $id]);
                
                $documentModel = new DocumentModel();
                $documents = $documentModel->getByDossier($id);
                
                $factureModel = new FactureModel();
                $factures = $factureModel->getAll(['dossier_id' => $id]);
            } else {
                $clients = $clientModel->getAll();
                $avocats = $userModel->getAvocats();
            }
        }
        
        $pageTitle = 'Gestion des dossiers';
        include __DIR__ . '/../views/layout/header.php';
        include __DIR__ . '/../views/dossiers/' . $action . '.php';
        include __DIR__ . '/../views/layout/footer.php';
    }
}
