<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-person me-2"></i>Client</h1>
    <div>
        <a href="<?= url('clients', ['action' => 'edit', 'id' => $client['id']]) ?>" class="btn btn-primary">
            <i class="bi bi-pencil me-2"></i>Modifier
        </a>
        <a href="<?= url('clients') ?>" class="btn btn-secondary">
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
                        <strong>Type :</strong>
                        <span class="badge bg-<?= $client['type_client'] == 'physique' ? 'primary' : 'info' ?> ms-2">
                            <?= e($client['type_client']) ?>
                        </span>
                    </div>
                </div>

                <?php if ($client['type_client'] == 'physique'): ?>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Nom :</strong> <?= e($client['nom']) ?>
                        </div>
                        <div class="col-md-6">
                            <strong>Prénom :</strong> <?= e($client['prenom'] ?? '-') ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Raison sociale :</strong> <?= e($client['raison_sociale']) ?>
                        </div>
                        <div class="col-md-6">
                            <strong>SIRET :</strong> <?= e($client['numero_siret'] ?? '-') ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Email :</strong> <?= e($client['email'] ?? '-') ?>
                    </div>
                    <div class="col-md-6">
                        <strong>Téléphone :</strong> <?= e($client['telephone'] ?? '-') ?>
                    </div>
                </div>

                <div class="mb-3">
                    <strong>Adresse :</strong><br>
                    <?= e($client['adresse'] ?? '-') ?><br>
                    <?= e($client['code_postal'] ?? '') ?> <?= e($client['ville'] ?? '') ?><br>
                    <?= e($client['pays'] ?? '') ?>
                </div>

                <?php if ($client['notes']): ?>
                    <div class="mb-3">
                        <strong>Notes :</strong><br>
                        <?= nl2br(e($client['notes'])) ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Dossiers du client -->
        <div class="card">
            <div class="card-header">
                <i class="bi bi-folder me-2"></i>Dossiers (<?= count($dossiers) ?>)
            </div>
            <div class="card-body">
                <?php if (empty($dossiers)): ?>
                    <p class="text-muted text-center">Aucun dossier</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Numéro</th>
                                    <th>Titre</th>
                                    <th>Type</th>
                                    <th>Statut</th>
                                    <th>Avocat</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($dossiers as $dossier): ?>
                                    <tr>
                                        <td><?= e($dossier['numero_dossier']) ?></td>
                                        <td><?= e($dossier['titre']) ?></td>
                                        <td><span class="badge bg-secondary"><?= e($dossier['type_dossier']) ?></span></td>
                                        <td>
                                            <span
                                                class="badge bg-<?= $dossier['statut'] == 'en_cours' ? 'success' : ($dossier['statut'] == 'cloture' ? 'secondary' : 'warning') ?>">
                                                <?= e($dossier['statut']) ?>
                                            </span>
                                        </td>
                                        <td><?= e($dossier['avocat_nom'] . ' ' . $dossier['avocat_prenom']) ?></td>
                                        <td>
                                            <a href="<?= url('dossiers', ['action' => 'view', 'id' => $dossier['id']]) ?>"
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
                <p><strong>Créé le :</strong><br><?= formatDateTime($client['created_at']) ?></p>
                <p><strong>Créé par
                        :</strong><br><?= e($client['created_by_nom'] . ' ' . $client['created_by_prenom']) ?></p>
            </div>
        </div>
    </div>
</div>