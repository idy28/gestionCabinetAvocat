<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-calendar-event me-2"></i>Audience</h1>
    <div>
        <a href="<?= url('audiences', ['action' => 'edit', 'id' => $audience['id']]) ?>" class="btn btn-primary">
            <i class="bi bi-pencil me-2"></i>Modifier
        </a>
        <a href="<?= url('audiences') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Retour
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-info-circle me-2"></i>Informations
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Dossier :</strong>
                        <a href="<?= url('dossiers', ['action' => 'view', 'id' => $audience['dossier_id']]) ?>">
                            <?= e($audience['numero_dossier'] . ' - ' . $audience['dossier_titre']) ?>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <strong>Client :</strong>
                        <?= e($audience['client_raison'] ?: ($audience['client_nom'] . ' ' . $audience['client_prenom'])) ?>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Date & Heure :</strong> <?= formatDateTime($audience['date_audience']) ?>
                    </div>
                    <div class="col-md-6">
                        <strong>Statut :</strong>
                        <span
                            class="badge bg-<?= $audience['statut'] == 'planifiee' ? 'warning' : ($audience['statut'] == 'terminee' ? 'success' : 'secondary') ?>">
                            <?= e($audience['statut']) ?>
                        </span>
                    </div>
                </div>

                <div class="mb-3">
                    <strong>Lieu :</strong> <?= e($audience['lieu']) ?>
                </div>

                <?php if ($audience['tribunal']): ?>
                    <div class="mb-3">
                        <strong>Tribunal :</strong> <?= e($audience['tribunal']) ?>
                    </div>
                <?php endif; ?>

                <?php if ($audience['juge']): ?>
                    <div class="mb-3">
                        <strong>Juge :</strong> <?= e($audience['juge']) ?>
                    </div>
                <?php endif; ?>

                <?php if ($audience['type_audience']): ?>
                    <div class="mb-3">
                        <strong>Type d'audience :</strong> <?= e($audience['type_audience']) ?>
                    </div>
                <?php endif; ?>

                <?php if ($audience['description']): ?>
                    <div class="mb-3">
                        <strong>Description :</strong><br>
                        <?= nl2br(e($audience['description'])) ?>
                    </div>
                <?php endif; ?>

                <?php if ($audience['resultat']): ?>
                    <div class="mb-3">
                        <strong>Résultat :</strong><br>
                        <?= nl2br(e($audience['resultat'])) ?>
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
                <p><strong>Créé le :</strong><br><?= formatDateTime($audience['created_at']) ?></p>
            </div>
        </div>
    </div>
</div>