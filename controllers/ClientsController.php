<?php
/**
 * Contrôleur - Gestion des clients
 */

class ClientsController {
    public function handle() {
        require_once __DIR__ . '/../config/config.php';
        require_once __DIR__ . '/../config/autoload.php';
        require_once __DIR__ . '/../helpers/functions.php';
        
        Auth::requireLogin();
        
        $clientModel = new ClientModel();
        $action = get('action', 'list');
        $id = get('id');
        
        // Traitement des actions
        if (isPost()) {
            $csrfToken = post('csrf_token');
            
            if (!Session::verifyCSRFToken($csrfToken)) {
                flash('Erreur de sécurité.', 'danger');
                redirect('/clients');
            }
            
            if ($action === 'create') {
                $data = [
                    'type_client' => post('type_client'),
                    'nom' => post('nom'),
                    'prenom' => post('prenom'),
                    'raison_sociale' => post('raison_sociale'),
                    'email' => post('email'),
                    'telephone' => post('telephone'),
                    'adresse' => post('adresse'),
                    'ville' => post('ville'),
                    'code_postal' => post('code_postal'),
                    'pays' => post('pays', 'France'),
                    'numero_siret' => post('numero_siret'),
                    'notes' => post('notes'),
                    'created_by' => Auth::userId()
                ];
                
                $clientId = $clientModel->create($data);
                Logger::log('creation', 'clients', $clientId, 'Création d\'un nouveau client');
                flash('Client créé avec succès.', 'success');
                redirect('/clients?action=view&id=' . $clientId);
            }
            
            if ($action === 'update' && $id) {
                $data = [
                    'type_client' => post('type_client'),
                    'nom' => post('nom'),
                    'prenom' => post('prenom'),
                    'raison_sociale' => post('raison_sociale'),
                    'email' => post('email'),
                    'telephone' => post('telephone'),
                    'adresse' => post('adresse'),
                    'ville' => post('ville'),
                    'code_postal' => post('code_postal'),
                    'pays' => post('pays', 'France'),
                    'numero_siret' => post('numero_siret'),
                    'notes' => post('notes')
                ];
                
                if ($clientModel->update($id, $data)) {
                    Logger::log('modification', 'clients', $id, 'Modification d\'un client');
                    flash('Client modifié avec succès.', 'success');
                    redirect('/clients?action=view&id=' . $id);
                } else {
                    flash('Erreur lors de la modification.', 'danger');
                }
            }
            
            if ($action === 'delete' && $id) {
                if ($clientModel->delete($id)) {
                    Logger::log('suppression', 'clients', $id, 'Suppression d\'un client');
                    flash('Client supprimé avec succès.', 'success');
                } else {
                    flash('Erreur lors de la suppression.', 'danger');
                }
                redirect('/clients');
            }
        }
        
        // Récupération des données
        $clients = [];
        $client = null;
        $dossiers = [];
        
        if ($action === 'list') {
            $filters = [];
            if (get('search')) {
                $filters['search'] = get('search');
            }
            if (get('type')) {
                $filters['type'] = get('type');
            }
            $clients = $clientModel->getAll($filters);
        } elseif ($action === 'view' || $action === 'edit') {
            $client = $clientModel->getById($id);
            if (!$client) {
                flash('Client introuvable.', 'danger');
                redirect('/clients');
            }
            if ($action === 'view') {
                $dossierModel = new DossierModel();
                $dossiers = $dossierModel->getAll(['client_id' => $id]);
            }
        }
        
        $pageTitle = 'Gestion des clients';
        include __DIR__ . '/../views/layout/header.php';
        include __DIR__ . '/../views/clients/' . $action . '.php';
        include __DIR__ . '/../views/layout/footer.php';
    }
}
