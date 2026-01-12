<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-folder-plus me-2"></i>Nouveau dossier</h1>
    <a href="<?= url('dossiers') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Retour
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-file-earmark-plus me-2"></i>Informations du dossier
    </div>
    <div class="card-body">
        <form method="POST" action="<?= url('dossiers', ['action' => 'create']) ?>">
            <input type="hidden" name="csrf_token" value="<?= Session::generateCSRFToken() ?>">
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="client_id" class="form-label">Client <span class="text-danger">*</span></label>
                    <select class="form-select" id="client_id" name="client_id" required>
                        <option value="">Sélectionner un client</option>
                        <?php foreach ($clients as $client): ?>
                        <option value="<?= $client['id'] ?>">
                            <?= e($client['raison_sociale'] ?: ($client['nom'] . ' ' . $client['prenom'])) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="avocat_id" class="form-label">Avocat <span class="text-danger">*</span></label>
                    <select class="form-select" id="avocat_id" name="avocat_id" required>
                        <option value="">Sélectionner un avocat</option>
                        <?php foreach ($avocats as $avocat): ?>
                        <option value="<?= $avocat['id'] ?>">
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
                        <option value="civil">Civil</option>
                        <option value="pénal">Pénal</option>
                        <option value="commercial">Commercial</option>
                        <option value="social">Social</option>
                        <option value="fiscal">Fiscal</option>
                        <option value="immobilier">Immobilier</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="date_ouverture" class="form-label">Date d'ouverture <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="date_ouverture" name="date_ouverture" value="<?= date('Y-m-d') ?>" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="titre" class="form-label">Titre <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="titre" name="titre" required>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="4"></textarea>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="statut" class="form-label">Statut</label>
                    <select class="form-select" id="statut" name="statut">
                        <option value="en_cours">En cours</option>
                        <option value="suspendu">Suspendu</option>
                        <option value="cloture">Clôturé</option>
                        <option value="archive">Archivé</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="montant_honoraires" class="form-label">Montant honoraires (€)</label>
                    <input type="number" step="0.01" class="form-control" id="montant_honoraires" name="montant_honoraires" value="0.00">
                </div>
            </div>
            
            <div class="d-flex justify-content-end gap-2">
                <a href="<?= url('dossiers') ?>" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-2"></i>Créer le dossier
                </button>
            </div>
        </form>
    </div>
</div>

