<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-pencil me-2"></i>Modifier l'audience</h1>
    <a href="<?= url('audiences', ['action' => 'view', 'id' => $audience['id']]) ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Retour
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-file-earmark-edit me-2"></i>Modifier les informations
    </div>
    <div class="card-body">
        <?php
        $dateTime = new DateTime($audience['date_audience']);
        $date = $dateTime->format('Y-m-d');
        $heure = $dateTime->format('H:i');
        ?>
        <form method="POST" action="<?= url('audiences', ['action' => 'update', 'id' => $audience['id']]) ?>">
            <input type="hidden" name="csrf_token" value="<?= Session::generateCSRFToken() ?>">
            
            <div class="mb-3">
                <label for="dossier_id" class="form-label">Dossier <span class="text-danger">*</span></label>
                <select class="form-select" id="dossier_id" name="dossier_id" required>
                    <?php foreach ($dossiers as $dossier): ?>
                    <option value="<?= $dossier['id'] ?>" <?= $dossier['id'] == $audience['dossier_id'] ? 'selected' : '' ?>>
                        <?= e($dossier['numero_dossier'] . ' - ' . $dossier['titre']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="date_audience" class="form-label">Date <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="date_audience" name="date_audience" value="<?= $date ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="heure_audience" class="form-label">Heure <span class="text-danger">*</span></label>
                    <input type="time" class="form-control" id="heure_audience" name="heure_audience" value="<?= $heure ?>" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="lieu" class="form-label">Lieu <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="lieu" name="lieu" value="<?= e($audience['lieu']) ?>" required>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tribunal" class="form-label">Tribunal</label>
                    <input type="text" class="form-control" id="tribunal" name="tribunal" value="<?= e($audience['tribunal'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label for="juge" class="form-label">Juge</label>
                    <input type="text" class="form-control" id="juge" name="juge" value="<?= e($audience['juge'] ?? '') ?>">
                </div>
            </div>
            
            <div class="mb-3">
                <label for="type_audience" class="form-label">Type d'audience</label>
                <input type="text" class="form-control" id="type_audience" name="type_audience" value="<?= e($audience['type_audience'] ?? '') ?>">
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3"><?= e($audience['description'] ?? '') ?></textarea>
            </div>
            
            <div class="mb-3">
                <label for="resultat" class="form-label">Résultat</label>
                <textarea class="form-control" id="resultat" name="resultat" rows="3"><?= e($audience['resultat'] ?? '') ?></textarea>
            </div>
            
            <div class="mb-3">
                <label for="statut" class="form-label">Statut</label>
                <select class="form-select" id="statut" name="statut">
                    <option value="planifiee" <?= $audience['statut'] == 'planifiee' ? 'selected' : '' ?>>Planifiée</option>
                    <option value="terminee" <?= $audience['statut'] == 'terminee' ? 'selected' : '' ?>>Terminée</option>
                    <option value="reportee" <?= $audience['statut'] == 'reportee' ? 'selected' : '' ?>>Reportée</option>
                    <option value="annulee" <?= $audience['statut'] == 'annulee' ? 'selected' : '' ?>>Annulée</option>
                </select>
            </div>
            
            <div class="d-flex justify-content-end gap-2">
                <a href="<?= url('audiences', ['action' => 'view', 'id' => $audience['id']]) ?>" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-2"></i>Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>

