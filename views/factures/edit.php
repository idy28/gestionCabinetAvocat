<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-pencil me-2"></i>Modifier la facture</h1>
    <a href="<?= url('factures', ['action' => 'view', 'id' => $facture['id']]) ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Retour
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-file-earmark-edit me-2"></i>Modifier les informations
    </div>
    <div class="card-body">
        <form method="POST" action="<?= url('factures', ['action' => 'update', 'id' => $facture['id']]) ?>"
            id="factureForm">
            <input type="hidden" name="csrf_token" value="<?= Session::generateCSRFToken() ?>">

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="dossier_id" class="form-label">Dossier <span class="text-danger">*</span></label>
                    <select class="form-select" id="dossier_id" name="dossier_id" required>
                        <?php foreach ($dossiers as $dossier): ?>
                            <option value="<?= $dossier['id'] ?>" <?= $dossier['id'] == $facture['dossier_id'] ? 'selected' : '' ?>>
                                <?= e($dossier['numero_dossier'] . ' - ' . $dossier['titre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="client_id" class="form-label">Client <span class="text-danger">*</span></label>
                    <select class="form-select" id="client_id" name="client_id" required>
                        <?php foreach ($clients as $client): ?>
                            <option value="<?= $client['id'] ?>" <?= $client['id'] == $facture['client_id'] ? 'selected' : '' ?>>
                                <?= e($client['raison_sociale'] ?: ($client['nom'] . ' ' . $client['prenom'])) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="date_facture" class="form-label">Date de facture <span
                            class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="date_facture" name="date_facture"
                        value="<?= $facture['date_facture'] ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="date_echeance" class="form-label">Date d'échéance</label>
                    <input type="date" class="form-control" id="date_echeance" name="date_echeance"
                        value="<?= $facture['date_echeance'] ?? '' ?>">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="montant_ht" class="form-label">Montant HT (€) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" class="form-control" id="montant_ht" name="montant_ht"
                        value="<?= $facture['montant_ht'] ?>" required oninput="calculateTTC()">
                </div>
                <div class="col-md-3">
                    <label for="taux_tva" class="form-label">Taux TVA (%)</label>
                    <input type="number" step="0.01" class="form-control" id="taux_tva" name="taux_tva"
                        value="<?= $facture['taux_tva'] ?>" oninput="calculateTTC()">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Montant TTC</label>
                    <input type="text" class="form-control" id="montant_ttc"
                        value="<?= formatMoney($facture['montant_ttc']) ?>" readonly>
                </div>
            </div>

            <div class="mb-3">
                <label for="statut" class="form-label">Statut</label>
                <select class="form-select" id="statut" name="statut">
                    <option value="brouillon" <?= $facture['statut'] == 'brouillon' ? 'selected' : '' ?>>Brouillon</option>
                    <option value="envoyee" <?= $facture['statut'] == 'envoyee' ? 'selected' : '' ?>>Envoyée</option>
                    <option value="payee" <?= $facture['statut'] == 'payee' ? 'selected' : '' ?>>Payée</option>
                    <option value="partiel" <?= $facture['statut'] == 'partiel' ? 'selected' : '' ?>>Partiel</option>
                    <option value="impayee" <?= $facture['statut'] == 'impayee' ? 'selected' : '' ?>>Impayée</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="notes" class="form-label">Notes</label>
                <textarea class="form-control" id="notes" name="notes"
                    rows="3"><?= e($facture['notes'] ?? '') ?></textarea>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="<?= url('factures', ['action' => 'view', 'id' => $facture['id']]) ?>"
                    class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-2"></i>Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function calculateTTC() {
        const montantHT = parseFloat(document.getElementById('montant_ht').value) || 0;
        const tauxTVA = parseFloat(document.getElementById('taux_tva').value) || 0;
        const montantTTC = montantHT * (1 + tauxTVA / 100);
        document.getElementById('montant_ttc').value = montantTTC.toFixed(2) + ' €';
    }
</script>