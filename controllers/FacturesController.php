<?php
/**
 * Contrôleur - Factures
 */

class FacturesController {
    public function handle() {
        require_once __DIR__ . '/../config/config.php';
        require_once __DIR__ . '/../config/autoload.php';
        require_once __DIR__ . '/../helpers/functions.php';

        Auth::requireLogin();

        $factureModel = new FactureModel();
        $dossierModel = new DossierModel();
        $clientModel = new ClientModel();
        $paiementModel = new PaiementModel();
        $action = get('action', 'list');
        $id = get('id');
        
        // Traitement des actions
        if (isPost()) {
            $csrfToken = post('csrf_token');
            
            if (!Session::verifyCSRFToken($csrfToken)) {
                flash('Erreur de sécurité.', 'danger');
                redirect('/factures');
            }
            
            if ($action === 'create') {
                $data = [
                    'numero_facture' => generateFactureNumber(),
                    'dossier_id' => post('dossier_id'),
                    'client_id' => post('client_id'),
                    'date_facture' => post('date_facture'),
                    'date_echeance' => post('date_echeance') ?: null,
                    'montant_ht' => post('montant_ht'),
                    'taux_tva' => post('taux_tva', TAUX_TVA_DEFAULT),
                    'statut' => post('statut', 'brouillon'),
                    'notes' => post('notes'),
                    'created_by' => Auth::userId()
                ];
                
                $factureId = $factureModel->create($data);
                Logger::log('creation', 'factures', $factureId, 'Création d\'une nouvelle facture');
                flash('Facture créée avec succès.', 'success');
                redirect('/factures?action=view&id=' . $factureId);
            }
            
            if ($action === 'update' && $id) {
                $data = [
                    'dossier_id' => post('dossier_id'),
                    'client_id' => post('client_id'),
                    'date_facture' => post('date_facture'),
                    'date_echeance' => post('date_echeance') ?: null,
                    'montant_ht' => post('montant_ht'),
                    'taux_tva' => post('taux_tva', TAUX_TVA_DEFAULT),
                    'statut' => post('statut'),
                    'notes' => post('notes')
                ];
                
                if ($factureModel->update($id, $data)) {
                    Logger::log('modification', 'factures', $id, 'Modification d\'une facture');
                    flash('Facture modifiée avec succès.', 'success');
                    redirect('/factures?action=view&id=' . $id);
                } else {
                    flash('Erreur lors de la modification.', 'danger');
                }
            }
            
            if ($action === 'add_payment' && $id) {
                $data = [
                    'facture_id' => $id,
                    'montant' => post('montant'),
                    'date_paiement' => post('date_paiement'),
                    'mode_paiement' => post('mode_paiement'),
                    'reference' => post('reference'),
                    'notes' => post('notes'),
                    'created_by' => Auth::userId()
                ];
                
                $paiementId = $paiementModel->create($data);
                Logger::log('creation', 'paiements', $paiementId, 'Ajout d\'un paiement');
                flash('Paiement enregistré avec succès.', 'success');
                redirect('/factures?action=view&id=' . $id);
            }
            
            if ($action === 'delete' && $id) {
                if ($factureModel->delete($id)) {
                    Logger::log('suppression', 'factures', $id, 'Suppression d\'une facture');
                    flash('Facture supprimée avec succès.', 'success');
                } else {
                    flash('Erreur lors de la suppression.', 'danger');
                }
                redirect('/factures');
            }
        }
        
        // Récupération des données
        $factures = [];
        $facture = null;
        $dossiers = [];
        $clients = [];
        $paiements = [];
        
        if ($action === 'list') {
            $filters = [];
            if (get('statut')) {
                $filters['statut'] = get('statut');
            }
            if (get('client_id')) {
                $filters['client_id'] = get('client_id');
            }
            $factures = $factureModel->getAll($filters);
        } elseif ($action === 'create') {
            $dossiers = $dossierModel->getAll(['statut' => 'en_cours']);
            $clients = $clientModel->getAll();
        } elseif ($action === 'view' || $action === 'edit') {
            $facture = $factureModel->getById($id);
            if (!$facture) {
                flash('Facture introuvable.', 'danger');
                redirect('/factures');
            }
            if ($action === 'view') {
                $paiements = $factureModel->getPaiements($id);
                $montantPaye = $factureModel->getMontantPaye($id);
                $facture['montant_paye'] = $montantPaye;
                $facture['montant_restant'] = $facture['montant_ttc'] - $montantPaye;
            } else {
                $dossiers = $dossierModel->getAll(['statut' => 'en_cours']);
                $clients = $clientModel->getAll();
            }
        }
        
        $pageTitle = 'Gestion des factures';
        include __DIR__ . '/../views/layout/header.php';
        include __DIR__ . '/../views/factures/' . $action . '.php';
        include __DIR__ . '/../views/layout/footer.php';
    }
}
