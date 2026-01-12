<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-receipt me-2"></i>Factures</h1>
    <a href="<?= url('factures', ['action' => 'create']) ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Nouvelle facture
    </a>
</div>

<!-- Filtres -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <select class="form-select" name="statut">
                    <option value="">Tous les statuts</option>
                    <option value="brouillon" <?= get('statut') == 'brouillon' ? 'selected' : '' ?>>Brouillon</option>
                    <option value="envoyee" <?= get('statut') == 'envoyee' ? 'selected' : '' ?>>Envoyée</option>
                    <option value="payee" <?= get('statut') == 'payee' ? 'selected' : '' ?>>Payée</option>
                    <option value="partiel" <?= get('statut') == 'partiel' ? 'selected' : '' ?>>Partiel</option>
                    <option value="impayee" <?= get('statut') == 'impayee' ? 'selected' : '' ?>>Impayée</option>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-2"></i>Filtrer
                </button>
            </div>
            <div class="col-md-4">
                <a href="<?= url('factures') ?>" class="btn btn-secondary w-100">Réinitialiser</a>
            </div>
        </form>
    </div>
</div>

<!-- Liste des factures -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-list-ul me-2"></i>Liste des factures (<?= count($factures) ?>)
    </div>
    <div class="card-body p-0">
        <?php if (empty($factures)): ?>
            <div class="p-4 text-center text-muted">
                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                <p class="mt-3">Aucune facture trouvée</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Numéro</th>
                            <th>Date</th>
                            <th>Client</th>
                            <th>Dossier</th>
                            <th>Montant TTC</th>
                            <th>Payé</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($factures as $facture): ?>
                            <tr>
                                <td><strong><?= e($facture['numero_facture']) ?></strong></td>
                                <td><?= formatDate($facture['date_facture']) ?></td>
                                <td><?= e($facture['client_raison'] ?: ($facture['client_nom'] . ' ' . $facture['client_prenom'])) ?>
                                </td>
                                <td><?= e($facture['numero_dossier']) ?></td>
                                <td><?= formatMoney($facture['montant_ttc']) ?></td>
                                <td><?= formatMoney($facture['montant_paye']) ?></td>
                                <td>
                                    <span
                                        class="badge bg-<?= $facture['statut'] == 'payee' ? 'success' : ($facture['statut'] == 'impayee' ? 'danger' : ($facture['statut'] == 'partiel' ? 'warning' : 'secondary')) ?>">
                                        <?= e($facture['statut']) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= url('factures', ['action' => 'view', 'id' => $facture['id']]) ?>"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>