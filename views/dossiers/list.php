<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-folder me-2"></i>Dossiers</h1>
    <a href="<?= url('dossiers', ['action' => 'create']) ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Nouveau dossier
    </a>
</div>

<!-- Filtres -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <select class="form-select" name="statut">
                    <option value="">Tous les statuts</option>
                    <option value="en_cours" <?= get('statut') == 'en_cours' ? 'selected' : '' ?>>En cours</option>
                    <option value="suspendu" <?= get('statut') == 'suspendu' ? 'selected' : '' ?>>Suspendu</option>
                    <option value="cloture" <?= get('statut') == 'cloture' ? 'selected' : '' ?>>Clôturé</option>
                    <option value="archive" <?= get('statut') == 'archive' ? 'selected' : '' ?>>Archivé</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" name="type">
                    <option value="">Tous les types</option>
                    <option value="civil" <?= get('type') == 'civil' ? 'selected' : '' ?>>Civil</option>
                    <option value="pénal" <?= get('type') == 'pénal' ? 'selected' : '' ?>>Pénal</option>
                    <option value="commercial" <?= get('type') == 'commercial' ? 'selected' : '' ?>>Commercial</option>
                    <option value="social" <?= get('type') == 'social' ? 'selected' : '' ?>>Social</option>
                    <option value="fiscal" <?= get('type') == 'fiscal' ? 'selected' : '' ?>>Fiscal</option>
                    <option value="immobilier" <?= get('type') == 'immobilier' ? 'selected' : '' ?>>Immobilier</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-2"></i>Filtrer
                </button>
            </div>
            <div class="col-md-3">
                <a href="<?= url('dossiers') ?>" class="btn btn-secondary w-100">Réinitialiser</a>
            </div>
        </form>
    </div>
</div>

<!-- Liste des dossiers -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-list-ul me-2"></i>Liste des dossiers (<?= count($dossiers) ?>)
    </div>
    <div class="card-body p-0">
        <?php if (empty($dossiers)): ?>
            <div class="p-4 text-center text-muted">
                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                <p class="mt-3">Aucun dossier trouvé</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Numéro</th>
                            <th>Titre</th>
                            <th>Client</th>
                            <th>Type</th>
                            <th>Avocat</th>
                            <th>Statut</th>
                            <th>Date ouverture</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dossiers as $dossier): ?>
                            <tr>
                                <td><strong><?= e($dossier['numero_dossier']) ?></strong></td>
                                <td><?= e($dossier['titre']) ?></td>
                                <td>
                                    <?= e($dossier['client_raison'] ?: ($dossier['client_nom'] . ' ' . $dossier['client_prenom'])) ?>
                                </td>
                                <td><span class="badge bg-secondary"><?= e($dossier['type_dossier']) ?></span></td>
                                <td><?= e($dossier['avocat_nom'] . ' ' . $dossier['avocat_prenom']) ?></td>
                                <td>
                                    <span
                                        class="badge bg-<?= $dossier['statut'] == 'en_cours' ? 'success' : ($dossier['statut'] == 'cloture' ? 'secondary' : 'warning') ?>">
                                        <?= e($dossier['statut']) ?>
                                    </span>
                                </td>
                                <td><?= formatDate($dossier['date_ouverture']) ?></td>
                                <td>
                                    <a href="<?= url('dossiers', ['action' => 'view', 'id' => $dossier['id']]) ?>"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= url('dossiers', ['action' => 'edit', 'id' => $dossier['id']]) ?>"
                                        class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-pencil"></i>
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