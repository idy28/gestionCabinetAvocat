<?php
/**
 * Contrôleur - Documents
 */

class DocumentsController {
    public function handle() {
        require_once __DIR__ . '/../config/config.php';
        require_once __DIR__ . '/../config/autoload.php';
        require_once __DIR__ . '/../helpers/functions.php';

        Auth::requireLogin();

        $documentModel = new DocumentModel();
        $dossierModel = new DossierModel();
        $action = get('action', 'upload');
        $id = get('id');
        $dossierId = get('dossier_id');
        
        // Traitement de l'upload
        if (isPost() && $action === 'upload' && $dossierId) {
            $csrfToken = post('csrf_token');
            
            if (!Session::verifyCSRFToken($csrfToken)) {
                flash('Erreur de sécurité.', 'danger');
                redirect('/documents?dossier_id=' . $dossierId);
            }
            
            if (isset($_FILES['fichier']) && $_FILES['fichier']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['fichier'];
                $filename = $file['name'];
                $tmpPath = $file['tmp_name'];
                $fileSize = $file['size'];
                $fileType = $file['type'];
                
                // Vérifier la taille
                if ($fileSize > MAX_FILE_SIZE) {
                    flash('Le fichier est trop volumineux (max ' . (MAX_FILE_SIZE / 1048576) . ' MB).', 'danger');
                    redirect('/documents?dossier_id=' . $dossierId);
                }
                
                // Vérifier le type
                if (!isAllowedFileType($filename)) {
                    flash('Type de fichier non autorisé.', 'danger');
                    redirect('/documents?dossier_id=' . $dossierId);
                }
                
                // Créer le dossier de destination
                $uploadDir = UPLOAD_DIR . $dossierId . '/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                
                // Générer un nom unique
                $extension = pathinfo($filename, PATHINFO_EXTENSION);
                $uniqueName = uniqid() . '_' . time() . '.' . $extension;
                $destination = $uploadDir . $uniqueName;
                
                // Déplacer le fichier
                if (move_uploaded_file($tmpPath, $destination)) {
                    $data = [
                        'dossier_id' => $dossierId,
                        'nom_fichier' => $uniqueName,
                        'nom_original' => $filename,
                        'chemin_fichier' => $destination,
                        'type_mime' => $fileType,
                        'taille_fichier' => $fileSize,
                        'description' => post('description'),
                        'uploaded_by' => Auth::userId()
                    ];
                    
                    $documentId = $documentModel->create($data);
                    Logger::log('creation', 'documents', $documentId, "Upload du fichier: $filename");
                    flash('Document uploadé avec succès.', 'success');
                } else {
                    flash('Erreur lors de l\'upload du fichier.', 'danger');
                }
            } else {
                flash('Erreur lors de l\'upload.', 'danger');
            }
            
            redirect('/documents?dossier_id=' . $dossierId);
        }
        
        // Traitement de la suppression
        if ($action === 'delete' && $id) {
            if ($documentModel->delete($id)) {
                Logger::log('suppression', 'documents', $id, 'Suppression d\'un document');
                flash('Document supprimé avec succès.', 'success');
            } else {
                flash('Erreur lors de la suppression.', 'danger');
            }
            
            $document = $documentModel->getById($id);
            if ($document) {
                redirect('/documents?dossier_id=' . $document['dossier_id']);
            }
            redirect('/dossiers');
        }
        
        // Récupération des données
        $dossier = null;
        $documents = [];
        
        if ($dossierId) {
            $dossier = $dossierModel->getById($dossierId);
            if (!$dossier) {
                flash('Dossier introuvable.', 'danger');
                redirect('/dossiers');
            }
            $documents = $documentModel->getByDossier($dossierId);
        } else {
            flash('Aucun dossier spécifié.', 'danger');
            redirect('/dossiers');
        }
        
        $pageTitle = 'Gestion des documents';
        include __DIR__ . '/../views/layout/header.php';
        include __DIR__ . '/../views/documents/list.php';
        include __DIR__ . '/../views/layout/footer.php';
    }
}
