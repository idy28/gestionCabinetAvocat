<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-people me-2"></i>Utilisateurs</h1>
    <a href="<?= url('users', ['action' => 'create']) ?>" class="btn btn-primary">
        <i class="bi bi-person-plus me-2"></i>Nouvel utilisateur
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-list-ul me-2"></i>Liste des utilisateurs (<?= count($users) ?>)
    </div>
    <div class="card-body p-0">
        <?php if (empty($users)): ?>
            <div class="p-4 text-center text-muted">
                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                <p class="mt-3">Aucun utilisateur</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Rôle</th>
                            <th>Statut</th>
                            <th>Dernière connexion</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><strong><?= e($user['nom'] . ' ' . $user['prenom']) ?></strong></td>
                                <td><?= e($user['email']) ?></td>
                                <td><?= e($user['telephone'] ?? '-') ?></td>
                                <td><span class="badge bg-primary"><?= e($user['role_nom']) ?></span></td>
                                <td>
                                    <span class="badge bg-<?= $user['actif'] ? 'success' : 'danger' ?>">
                                        <?= $user['actif'] ? 'Actif' : 'Inactif' ?>
                                    </span>
                                </td>
                                <td><?= $user['derniere_connexion'] ? formatDateTime($user['derniere_connexion']) : 'Jamais' ?>
                                </td>
                                <td>
                                    <a href="<?= url('users', ['action' => 'view', 'id' => $user['id']]) ?>"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= url('users', ['action' => 'edit', 'id' => $user['id']]) ?>"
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