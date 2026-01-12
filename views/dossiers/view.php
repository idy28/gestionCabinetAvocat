<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-folder me-2"></i>Dossier <?= e($dossier['numero_dossier']) ?></h1>
    <div>
        <a href="<?= url('dossiers', ['action' => 'edit', 'id' => $dossier['id']]) ?>" class="btn btn-primary">
            <i class="bi bi-pencil me-2"></i>Modifier
        </a>
        <a href="<?= url('dossiers') ?>" class="btn btn-secondary">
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
                        <strong>Titre :</strong> <?= e($dossier['titre']) ?>
                    </div>
                    <div class="col-md-6">
                        <strong>Type :</strong> <span
                            class="badge bg-secondary"><?= e($dossier['type_dossier']) ?></span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Client :</strong>
                        <a href="<?= url('clients', ['action' => 'view', 'id' => $dossier['client_id']]) ?>">
                            <?= e($dossier['client_raison'] ?: ($dossier['client_nom'] . ' ' . $dossier['client_prenom'])) ?>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <strong>Avocat :</strong> <?= e($dossier['avocat_nom'] . ' ' . $dossier['avocat_prenom']) ?>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Statut :</strong>
                        <span
                            class="badge bg-<?= $dossier['statut'] == 'en_cours' ? 'success' : ($dossier['statut'] == 'cloture' ? 'secondary' : 'warning') ?>">
                            <?= e($dossier['statut']) ?>
                        </span>
                    </div>
                    <div class="col-md-6">
                        <strong>Date d'ouverture :</strong> <?= formatDate($dossier['date_ouverture']) ?>
                    </div>
                </div>

                <?php if ($dossier['description']): ?>
                    <div class="mb-3">
                        <strong>Description :</strong><br>
                        <?= nl2br(e($dossier['description'])) ?>
                    </div>
                <?php endif; ?>

                <div class="mb-3">
                    <strong>Montant honoraires :</strong> <?= formatMoney($dossier['montant_honoraires']) ?>
                </div>
            </div>
        </div>

        <!-- Audiences -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-event me-2"></i>Audiences (<?= count($audiences) ?>)</span>
                <a href="<?= url('audiences', ['action' => 'create', 'dossier_id' => $dossier['id']]) ?>"
                    class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>Ajouter
                </a>
            </div>
            <div class="card-body">
                <?php if (empty($audiences)): ?>
                    <p class="text-muted text-center">Aucune audience</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Lieu</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($audiences as $audience): ?>
                                    <tr>
                                        <td><?= formatDateTime($audience['date_audience']) ?></td>
                                        <td><?= e($audience['lieu']) ?></td>
                                        <td><span class="badge bg-warning"><?= e($audience['statut']) ?></span></td>
                                        <td>
                                            <a href="<?= url('audiences', ['action' => 'view', 'id' => $audience['id']]) ?>"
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

        <!-- Documents -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-file-earmark me-2"></i>Documents (<?= count($documents) ?>)</span>
                <a href="<?= url('documents', ['dossier_id' => $dossier['id']]) ?>" class="btn btn-sm btn-primary">
                    <i class="bi bi-upload me-1"></i>Uploader
                </a>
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
                                        <?= formatMoney($doc['taille_fichier'] / 1024) ?> KB -
                                        <?= formatDateTime($doc['created_at']) ?>
                                    </small>
                                </div>
                                <a href="<?= url('download', ['id' => $doc['id']]) ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-download"></i>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Factures -->
        <div class="card">
            <div class="card-header">
                <i class="bi bi-receipt me-2"></i>Factures (<?= count($factures) ?>)
            </div>
            <div class="card-body">
                <?php if (empty($factures)): ?>
                    <p class="text-muted text-center">Aucune facture</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Numéro</th>
                                    <th>Date</th>
                                    <th>Montant TTC</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($factures as $facture): ?>
                                    <tr>
                                        <td><?= e($facture['numero_facture']) ?></td>
                                        <td><?= formatDate($facture['date_facture']) ?></td>
                                        <td><?= formatMoney($facture['montant_ttc']) ?></td>
                                        <td>
                                            <span
                                                class="badge bg-<?= $facture['statut'] == 'payee' ? 'success' : ($facture['statut'] == 'impayee' ? 'danger' : 'warning') ?>">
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
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-clock me-2"></i>Informations
            </div>
            <div class="card-body">
                <p><strong>Créé le :</strong><br><?= formatDateTime($dossier['created_at']) ?></p>
                <?php if ($dossier['date_cloture']): ?>
                    <p><strong>Clôturé le :</strong><br><?= formatDate($dossier['date_cloture']) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>