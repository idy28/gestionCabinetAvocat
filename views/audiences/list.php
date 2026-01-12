<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-calendar-event me-2"></i>Audiences</h1>
    <a href="<?= url('audiences', ['action' => 'create']) ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Nouvelle audience
    </a>
</div>

<!-- Filtres -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <select class="form-select" name="statut">
                    <option value="">Tous les statuts</option>
                    <option value="planifiee" <?= get('statut') == 'planifiee' ? 'selected' : '' ?>>Planifiée</option>
                    <option value="terminee" <?= get('statut') == 'terminee' ? 'selected' : '' ?>>Terminée</option>
                    <option value="reportee" <?= get('statut') == 'reportee' ? 'selected' : '' ?>>Reportée</option>
                    <option value="annulee" <?= get('statut') == 'annulee' ? 'selected' : '' ?>>Annulée</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="date" class="form-control" name="date_from" value="<?= e(get('date_from')) ?>" placeholder="Date début">
            </div>
            <div class="col-md-3">
                <input type="date" class="form-control" name="date_to" value="<?= e(get('date_to')) ?>" placeholder="Date fin">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-2"></i>Filtrer
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Liste des audiences -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-list-ul me-2"></i>Liste des audiences (<?= count($audiences) ?>)
    </div>
    <div class="card-body p-0">
        <?php if (empty($audiences)): ?>
            <div class="p-4 text-center text-muted">
                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                <p class="mt-3">Aucune audience trouvée</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Date & Heure</th>
                            <th>Dossier</th>
                            <th>Client</th>
                            <th>Lieu</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($audiences as $audience): ?>
                        <tr>
                            <td><?= formatDateTime($audience['date_audience']) ?></td>
                            <td><?= e($audience['dossier_titre']) ?></td>
                            <td><?= e($audience['client_raison'] ?: ($audience['client_nom'] . ' ' . $audience['client_prenom'])) ?></td>
                            <td><?= e($audience['lieu']) ?></td>
                            <td>
                                <span class="badge bg-<?= $audience['statut'] == 'planifiee' ? 'warning' : ($audience['statut'] == 'terminee' ? 'success' : 'secondary') ?>">
                                    <?= e($audience['statut']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= url('audiences', ['action' => 'view', 'id' => $audience['id']]) ?>" class="btn btn-sm btn-outline-primary">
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

