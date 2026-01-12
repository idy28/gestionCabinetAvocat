<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-pencil me-2"></i>Modifier le client</h1>
    <a href="<?= url('clients', ['action' => 'view', 'id' => $client['id']]) ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Retour
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-file-earmark-edit me-2"></i>Modifier les informations
    </div>
    <div class="card-body">
        <form method="POST" action="<?= url('clients', ['action' => 'update', 'id' => $client['id']]) ?>">
            <input type="hidden" name="csrf_token" value="<?= Session::generateCSRFToken() ?>">

            <div class="mb-3">
                <label class="form-label">Type de client <span class="text-danger">*</span></label>
                <div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="type_client" id="type_physique"
                            value="physique" <?= $client['type_client'] == 'physique' ? 'checked' : '' ?>
                            onchange="toggleClientType()">
                        <label class="form-check-label" for="type_physique">Personne physique</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="type_client" id="type_moral" value="moral"
                            <?= $client['type_client'] == 'moral' ? 'checked' : '' ?> onchange="toggleClientType()">
                        <label class="form-check-label" for="type_moral">Personne morale</label>
                    </div>
                </div>
            </div>

            <div id="physique_fields" style="display: <?= $client['type_client'] == 'physique' ? 'block' : 'none' ?>;">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nom" name="nom" value="<?= e($client['nom']) ?>"
                            required>
                    </div>
                    <div class="col-md-6">
                        <label for="prenom" class="form-label">Prénom</label>
                        <input type="text" class="form-control" id="prenom" name="prenom"
                            value="<?= e($client['prenom'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <div id="moral_fields" style="display: <?= $client['type_client'] == 'moral' ? 'block' : 'none' ?>;">
                <div class="mb-3">
                    <label for="raison_sociale" class="form-label">Raison sociale <span
                            class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="raison_sociale" name="raison_sociale"
                        value="<?= e($client['raison_sociale'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label for="numero_siret" class="form-label">Numéro SIRET</label>
                    <input type="text" class="form-control" id="numero_siret" name="numero_siret"
                        value="<?= e($client['numero_siret'] ?? '') ?>" maxlength="14">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email"
                        value="<?= e($client['email'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label for="telephone" class="form-label">Téléphone</label>
                    <input type="tel" class="form-control" id="telephone" name="telephone"
                        value="<?= e($client['telephone'] ?? '') ?>">
                </div>
            </div>

            <div class="mb-3">
                <label for="adresse" class="form-label">Adresse</label>
                <textarea class="form-control" id="adresse" name="adresse"
                    rows="2"><?= e($client['adresse'] ?? '') ?></textarea>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="ville" class="form-label">Ville</label>
                    <input type="text" class="form-control" id="ville" name="ville"
                        value="<?= e($client['ville'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label for="code_postal" class="form-label">Code postal</label>
                    <input type="text" class="form-control" id="code_postal" name="code_postal"
                        value="<?= e($client['code_postal'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label for="pays" class="form-label">Pays</label>
                    <input type="text" class="form-control" id="pays" name="pays"
                        value="<?= e($client['pays'] ?? 'France') ?>">
                </div>
            </div>

            <div class="mb-3">
                <label for="notes" class="form-label">Notes</label>
                <textarea class="form-control" id="notes" name="notes"
                    rows="3"><?= e($client['notes'] ?? '') ?></textarea>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="<?= url('clients', ['action' => 'view', 'id' => $client['id']]) ?>"
                    class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-2"></i>Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleClientType() {
        const typePhysique = document.getElementById('type_physique').checked;
        document.getElementById('physique_fields').style.display = typePhysique ? 'block' : 'none';
        document.getElementById('moral_fields').style.display = typePhysique ? 'none' : 'block';
    }
</script>