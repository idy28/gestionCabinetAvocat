<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-people me-2"></i>Clients</h1>
    <a href="<?= url('clients', ['action' => 'create']) ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Nouveau client
    </a>
</div>

<!-- Filtres -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <input type="text" class="form-control" name="search" placeholder="Rechercher..."
                    value="<?= e(get('search')) ?>">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="type">
                    <option value="">Tous les types</option>
                    <option value="physique" <?= get('type') == 'physique' ? 'selected' : '' ?>>Personne physique</option>
                    <option value="moral" <?= get('type') == 'moral' ? 'selected' : '' ?>>Personne morale</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-2"></i>Rechercher
                </button>
            </div>
            <div class="col-md-2">
                <a href="<?= url('clients') ?>" class="btn btn-secondary w-100">Réinitialiser</a>
            </div>
        </form>
    </div>
</div>

<!-- Liste des clients -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-list-ul me-2"></i>Liste des clients (<?= count($clients) ?>)
    </div>
    <div class="card-body p-0">
        <?php if (empty($clients)): ?>
            <div class="p-4 text-center text-muted">
                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                <p class="mt-3">Aucun client trouvé</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nom / Raison sociale</th>
                            <th>Type</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Ville</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clients as $client): ?>
                            <tr>
                                <td>
                                    <strong><?= e($client['type_client'] == 'physique' ? $client['nom'] . ' ' . $client['prenom'] : $client['raison_sociale']) ?></strong>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $client['type_client'] == 'physique' ? 'primary' : 'info' ?>">
                                        <?= e($client['type_client']) ?>
                                    </span>
                                </td>
                                <td><?= e($client['email'] ?? '-') ?></td>
                                <td><?= e($client['telephone'] ?? '-') ?></td>
                                <td><?= e($client['ville'] ?? '-') ?></td>
                                <td>
                                    <a href="<?= url('clients', ['action' => 'view', 'id' => $client['id']]) ?>"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= url('clients', ['action' => 'edit', 'id' => $client['id']]) ?>"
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