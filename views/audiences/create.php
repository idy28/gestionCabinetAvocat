<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-calendar-plus me-2"></i>Nouvelle audience</h1>
    <a href="<?= url('audiences') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Retour
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-file-earmark-plus me-2"></i>Informations de l'audience
    </div>
    <div class="card-body">
        <form method="POST" action="<?= url('audiences', ['action' => 'create']) ?>">
            <input type="hidden" name="csrf_token" value="<?= Session::generateCSRFToken() ?>">
            
            <div class="mb-3">
                <label for="dossier_id" class="form-label">Dossier <span class="text-danger">*</span></label>
                <select class="form-select" id="dossier_id" name="dossier_id" required>
                    <option value="">Sélectionner un dossier</option>
                    <?php foreach ($dossiers as $dossier): ?>
                    <option value="<?= $dossier['id'] ?>">
                        <?= e($dossier['numero_dossier'] . ' - ' . $dossier['titre']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="date_audience" class="form-label">Date <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="date_audience" name="date_audience" required>
                </div>
                <div class="col-md-6">
                    <label for="heure_audience" class="form-label">Heure <span class="text-danger">*</span></label>
                    <input type="time" class="form-control" id="heure_audience" name="heure_audience" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="lieu" class="form-label">Lieu <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="lieu" name="lieu" required>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tribunal" class="form-label">Tribunal</label>
                    <input type="text" class="form-control" id="tribunal" name="tribunal">
                </div>
                <div class="col-md-6">
                    <label for="juge" class="form-label">Juge</label>
                    <input type="text" class="form-control" id="juge" name="juge">
                </div>
            </div>
            
            <div class="mb-3">
                <label for="type_audience" class="form-label">Type d'audience</label>
                <input type="text" class="form-control" id="type_audience" name="type_audience">
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
            </div>
            
            <div class="mb-3">
                <label for="statut" class="form-label">Statut</label>
                <select class="form-select" id="statut" name="statut">
                    <option value="planifiee">Planifiée</option>
                    <option value="terminee">Terminée</option>
                    <option value="reportee">Reportée</option>
                    <option value="annulee">Annulée</option>
                </select>
            </div>
            
            <div class="d-flex justify-content-end gap-2">
                <a href="<?= url('audiences') ?>" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-2"></i>Créer l'audience
                </button>
            </div>
        </form>
    </div>
</div>

