<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-pencil me-2"></i>Modifier le dossier</h1>
    <a href="<?= url('dossiers', ['action' => 'view', 'id' => $dossier['id']]) ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Retour
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-file-earmark-edit me-2"></i>Modifier les informations
    </div>
    <div class="card-body">
        <form method="POST" action="<?= url('dossiers', ['action' => 'update', 'id' => $dossier['id']]) ?>">
            <input type="hidden" name="csrf_token" value="<?= Session::generateCSRFToken() ?>">
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="client_id" class="form-label">Client <span class="text-danger">*</span></label>
                    <select class="form-select" id="client_id" name="client_id" required>
                        <?php foreach ($clients as $client): ?>
                        <option value="<?= $client['id'] ?>" <?= $client['id'] == $dossier['client_id'] ? 'selected' : '' ?>>
                            <?= e($client['raison_sociale'] ?: ($client['nom'] . ' ' . $client['prenom'])) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="avocat_id" class="form-label">Avocat <span class="text-danger">*</span></label>
                    <select class="form-select" id="avocat_id" name="avocat_id" required>
                        <?php foreach ($avocats as $avocat): ?>
                        <option value="<?= $avocat['id'] ?>" <?= $avocat['id'] == $dossier['avocat_id'] ? 'selected' : '' ?>>
                            <?= e($avocat['nom'] . ' ' . $avocat['prenom']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="type_dossier" class="form-label">Type de dossier <span class="text-danger">*</span></label>
                    <select class="form-select" id="type_dossier" name="type_dossier" required>
                        <option value="civil" <?= $dossier['type_dossier'] == 'civil' ? 'selected' : '' ?>>Civil</option>
                        <option value="pénal" <?= $dossier['type_dossier'] == 'pénal' ? 'selected' : '' ?>>Pénal</option>
                        <option value="commercial" <?= $dossier['type_dossier'] == 'commercial' ? 'selected' : '' ?>>Commercial</option>
                        <option value="social" <?= $dossier['type_dossier'] == 'social' ? 'selected' : '' ?>>Social</option>
                        <option value="fiscal" <?= $dossier['type_dossier'] == 'fiscal' ? 'selected' : '' ?>>Fiscal</option>
                        <option value="immobilier" <?= $dossier['type_dossier'] == 'immobilier' ? 'selected' : '' ?>>Immobilier</option>
                        <option value="autre" <?= $dossier['type_dossier'] == 'autre' ? 'selected' : '' ?>>Autre</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="date_ouverture" class="form-label">Date d'ouverture <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="date_ouverture" name="date_ouverture" value="<?= $dossier['date_ouverture'] ?>" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="titre" class="form-label">Titre <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="titre" name="titre" value="<?= e($dossier['titre']) ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="4"><?= e($dossier['description'] ?? '') ?></textarea>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="statut" class="form-label">Statut</label>
                    <select class="form-select" id="statut" name="statut">
                        <option value="en_cours" <?= $dossier['statut'] == 'en_cours' ? 'selected' : '' ?>>En cours</option>
                        <option value="suspendu" <?= $dossier['statut'] == 'suspendu' ? 'selected' : '' ?>>Suspendu</option>
                        <option value="cloture" <?= $dossier['statut'] == 'cloture' ? 'selected' : '' ?>>Clôturé</option>
                        <option value="archive" <?= $dossier['statut'] == 'archive' ? 'selected' : '' ?>>Archivé</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="date_cloture" class="form-label">Date de clôture</label>
                    <input type="date" class="form-control" id="date_cloture" name="date_cloture" value="<?= $dossier['date_cloture'] ?? '' ?>">
                </div>
                <div class="col-md-4">
                    <label for="montant_honoraires" class="form-label">Montant honoraires (€)</label>
                    <input type="number" step="0.01" class="form-control" id="montant_honoraires" name="montant_honoraires" value="<?= $dossier['montant_honoraires'] ?>">
                </div>
            </div>
            
            <div class="d-flex justify-content-end gap-2">
                <a href="<?= url('dossiers', ['action' => 'view', 'id' => $dossier['id']]) ?>" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-2"></i>Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>

