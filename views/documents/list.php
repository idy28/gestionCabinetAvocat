<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-file-earmark me-2"></i>Documents - Dossier <?= e($dossier['numero_dossier']) ?></h1>
    <div>
        <a href="<?= url('dossiers', ['action' => 'view', 'id' => $dossier['id']]) ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Retour au dossier
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- Upload -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-upload me-2"></i>Uploader un document
            </div>
            <div class="card-body">
                <form method="POST" action="<?= url('documents', ['action' => 'upload', 'dossier_id' => $dossier['id']]) ?>" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= Session::generateCSRFToken() ?>">
                    
                    <div class="mb-3">
                        <label for="fichier" class="form-label">Fichier <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="fichier" name="fichier" required accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png">
                        <small class="text-muted">Types autorisés : PDF, DOC, DOCX, TXT, JPG, PNG (Max 10 MB)</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="2"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload me-2"></i>Uploader
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Liste des documents -->
        <div class="card">
            <div class="card-header">
                <i class="bi bi-list-ul me-2"></i>Documents (<?= count($documents) ?>)
            </div>
            <div class="card-body">
                <?php if (empty($documents)): ?>
                    <p class="text-muted text-center">Aucun document</p>
                <?php else: ?>
                    <div class="list-group">
                        <?php foreach ($documents as $doc): ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="bi bi-file-earmark-pdf me-2"></i>
                                <strong><?= e($doc['nom_original']) ?></strong>
                                <br>
                                <small class="text-muted">
                                    <?= number_format($doc['taille_fichier'] / 1024, 2) ?> KB - 
                                    Uploadé le <?= formatDateTime($doc['created_at']) ?> par 
                                    <?= e($doc['uploaded_by_nom'] . ' ' . $doc['uploaded_by_prenom']) ?>
                                </small>
                                <?php if ($doc['description']): ?>
                                <br>
                                <small class="text-muted"><?= e($doc['description']) ?></small>
                                <?php endif; ?>
                            </div>
                            <div>
                                <a href="<?= url('download', ['id' => $doc['id']]) ?>" class="btn btn-sm btn-outline-primary me-2">
                                    <i class="bi bi-download"></i> Télécharger
                                </a>
                                <?php if (Auth::hasAnyRole(['Administrateur', 'Avocat'])): ?>
                                <a href="<?= url('documents', ['action' => 'delete', 'id' => $doc['id']]) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce document ?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-info-circle me-2"></i>Informations
            </div>
            <div class="card-body">
                <p><strong>Dossier :</strong><br><?= e($dossier['titre']) ?></p>
                <p><strong>Client :</strong><br>
                    <?= e($dossier['client_raison'] ?: ($dossier['client_nom'] . ' ' . $dossier['client_prenom'])) ?>
                </p>
            </div>
        </div>
    </div>
</div>

