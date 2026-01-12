<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-receipt me-2"></i>Facture <?= e($facture['numero_facture']) ?></h1>
    <div>
        <a href="<?= url('factures', ['action' => 'edit', 'id' => $facture['id']]) ?>" class="btn btn-primary">
            <i class="bi bi-pencil me-2"></i>Modifier
        </a>
        <a href="<?= url('factures') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Retour
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-info-circle me-2"></i>Informations
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Client :</strong>
                        <a href="<?= url('clients', ['action' => 'view', 'id' => $facture['client_id']]) ?>">
                            <?= e($facture['client_raison'] ?: ($facture['client_nom'] . ' ' . $facture['client_prenom'])) ?>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <strong>Dossier :</strong>
                        <a href="<?= url('dossiers', ['action' => 'view', 'id' => $facture['dossier_id']]) ?>">
                            <?= e($facture['numero_dossier']) ?>
                        </a>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Date de facture :</strong> <?= formatDate($facture['date_facture']) ?>
                    </div>
                    <div class="col-md-6">
                        <strong>Date d'échéance :</strong>
                        <?= $facture['date_echeance'] ? formatDate($facture['date_echeance']) : '-' ?>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>Montant HT :</strong> <?= formatMoney($facture['montant_ht']) ?>
                    </div>
                    <div class="col-md-4">
                        <strong>TVA (<?= $facture['taux_tva'] ?>%) :</strong>
                        <?= formatMoney($facture['montant_tva']) ?>
                    </div>
                    <div class="col-md-4">
                        <strong>Montant TTC :</strong> <span
                            class="text-primary fw-bold"><?= formatMoney($facture['montant_ttc']) ?></span>
                    </div>
                </div>

                <div class="mb-3">
                    <strong>Statut :</strong>
                    <span
                        class="badge bg-<?= $facture['statut'] == 'payee' ? 'success' : ($facture['statut'] == 'impayee' ? 'danger' : ($facture['statut'] == 'partiel' ? 'warning' : 'secondary')) ?>">
                        <?= e($facture['statut']) ?>
                    </span>
                </div>

                <?php if ($facture['notes']): ?>
                    <div class="mb-3">
                        <strong>Notes :</strong><br>
                        <?= nl2br(e($facture['notes'])) ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Paiements -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-cash-coin me-2"></i>Paiements (<?= count($paiements) ?>)</span>
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                    data-bs-target="#addPaymentModal">
                    <i class="bi bi-plus-circle me-1"></i>Ajouter un paiement
                </button>
            </div>
            <div class="card-body">
                <?php if (empty($paiements)): ?>
                    <p class="text-muted text-center">Aucun paiement enregistré</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Montant</th>
                                    <th>Mode</th>
                                    <th>Référence</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($paiements as $paiement): ?>
                                    <tr>
                                        <td><?= formatDate($paiement['date_paiement']) ?></td>
                                        <td><?= formatMoney($paiement['montant']) ?></td>
                                        <td><span class="badge bg-info"><?= e($paiement['mode_paiement']) ?></span></td>
                                        <td><?= e($paiement['reference'] ?? '-') ?></td>
                                        <td>
                                            <small class="text-muted">Par
                                                <?= e($paiement['created_by_nom'] . ' ' . $paiement['created_by_prenom']) ?></small>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <div class="mt-3 p-3 bg-light rounded">
                    <div class="row">
                        <div class="col-md-4">
                            <strong>Montant total :</strong> <?= formatMoney($facture['montant_ttc']) ?>
                        </div>
                        <div class="col-md-4">
                            <strong>Montant payé :</strong> <span
                                class="text-success"><?= formatMoney($facture['montant_paye']) ?></span>
                        </div>
                        <div class="col-md-4">
                            <strong>Reste à payer :</strong> <span
                                class="text-danger"><?= formatMoney($facture['montant_restant']) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-clock me-2"></i>Informations
            </div>
            <div class="card-body">
                <p><strong>Créé le :</strong><br><?= formatDateTime($facture['created_at']) ?></p>
                <p><strong>Créé par
                        :</strong><br><?= e($facture['created_by_nom'] . ' ' . $facture['created_by_prenom']) ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ajouter Paiement -->
<div class="modal fade" id="addPaymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ajouter un paiement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= url('factures', ['action' => 'add_payment', 'id' => $facture['id']]) ?>">
                <input type="hidden" name="csrf_token" value="<?= Session::generateCSRFToken() ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="montant" class="form-label">Montant (€) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control" id="montant" name="montant" required
                            max="<?= $facture['montant_restant'] ?>">
                        <small class="text-muted">Reste à payer :
                            <?= formatMoney($facture['montant_restant']) ?></small>
                    </div>
                    <div class="mb-3">
                        <label for="date_paiement" class="form-label">Date de paiement <span
                                class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="date_paiement" name="date_paiement"
                            value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="mode_paiement" class="form-label">Mode de paiement <span
                                class="text-danger">*</span></label>
                        <select class="form-select" id="mode_paiement" name="mode_paiement" required>
                            <option value="cheque">Chèque</option>
                            <option value="virement">Virement</option>
                            <option value="especes">Espèces</option>
                            <option value="carte">Carte</option>
                            <option value="autre">Autre</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="reference" class="form-label">Référence</label>
                        <input type="text" class="form-control" id="reference" name="reference">
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>