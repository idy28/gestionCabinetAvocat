<?php
/**
 * Contrôleur - Audiences
 */

class AudiencesController
{
    public function handle()
    {
        require_once __DIR__ . '/../config/config.php';
        require_once __DIR__ . '/../config/autoload.php';
        require_once __DIR__ . '/../helpers/functions.php';

        Auth::requireLogin();

        $audienceModel = new AudienceModel();
        $dossierModel  = new DossierModel();

        $action = get('action', 'list');
        $id     = get('id');

        /* ======================
           TRAITEMENT POST
        ====================== */
        if (isPost()) {
            $csrfToken = post('csrf_token');

            if (!Session::verifyCSRFToken($csrfToken)) {
                flash('Erreur de sécurité.', 'danger');
                redirect('/audiences');
            }

            if ($action === 'create') {
                $data = [
                    'dossier_id'    => post('dossier_id'),
                    'date_audience' => post('date_audience') . ' ' . post('heure_audience'),
                    'lieu'          => post('lieu'),
                    'tribunal'      => post('tribunal'),
                    'juge'          => post('juge'),
                    'type_audience' => post('type_audience'),
                    'description'   => post('description'),
                    'statut'        => post('statut', 'planifiee'),
                    'created_by'    => Auth::userId()
                ];

                $audienceId = $audienceModel->create($data);
                Logger::log('creation', 'audiences', $audienceId, 'Création audience');
                flash('Audience créée avec succès.', 'success');
                redirect('/audiences?action=view&id=' . $audienceId);
            }

            if ($action === 'update' && $id) {
                $data = [
                    'dossier_id'    => post('dossier_id'),
                    'date_audience' => post('date_audience') . ' ' . post('heure_audience'),
                    'lieu'          => post('lieu'),
                    'tribunal'      => post('tribunal'),
                    'juge'          => post('juge'),
                    'type_audience' => post('type_audience'),
                    'description'   => post('description'),
                    'resultat'      => post('resultat'),
                    'statut'        => post('statut')
                ];

                if ($audienceModel->update($id, $data)) {
                    Logger::log('modification', 'audiences', $id, 'Modification audience');
                    flash('Audience modifiée avec succès.', 'success');
                    redirect('/audiences?action=view&id=' . $id);
                } else {
                    flash('Erreur lors de la modification.', 'danger');
                }
            }

            if ($action === 'delete' && $id) {
                if ($audienceModel->delete($id)) {
                    Logger::log('suppression', 'audiences', $id, 'Suppression audience');
                    flash('Audience supprimée avec succès.', 'success');
                } else {
                    flash('Erreur lors de la suppression.', 'danger');
                }
                redirect('/audiences');
            }
        }

        /* ======================
           RÉCUPÉRATION DONNÉES
        ====================== */
        $audiences = [];
        $audience  = null;
        $dossiers  = [];

        if ($action === 'list') {
            $filters = [];
            if (get('statut'))     $filters['statut']     = get('statut');
            if (get('dossier_id')) $filters['dossier_id'] = get('dossier_id');
            if (get('date_from'))  $filters['date_from']  = get('date_from');
            if (get('date_to'))    $filters['date_to']    = get('date_to');

            $audiences = $audienceModel->getAll($filters);
        }

        if ($action === 'create') {
            $dossiers = $dossierModel->getAll(['statut' => 'en_cours']);
        }

        if ($action === 'view' || $action === 'edit') {
            $audience = $audienceModel->getById($id);

            if (!$audience) {
                flash('Audience introuvable.', 'danger');
                redirect('/audiences');
            }

            if ($action === 'edit') {
                $dossiers = $dossierModel->getAll(['statut' => 'en_cours']);
            }
        }

        $pageTitle = 'Gestion des audiences';

        include __DIR__ . '/../views/layout/header.php';
        include __DIR__ . '/../views/audiences/' . $action . '.php';
        include __DIR__ . '/../views/layout/footer.php';
    }
}
