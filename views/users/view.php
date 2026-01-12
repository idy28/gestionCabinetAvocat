<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-person me-2"></i>Utilisateur</h1>
    <div>
        <a href="<?= url('users', ['action' => 'edit', 'id' => $user['id']]) ?>" class="btn btn-primary">
            <i class="bi bi-pencil me-2"></i>Modifier
        </a>
        <a href="<?= url('users') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Retour
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-info-circle me-2"></i>Informations
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <strong>Nom :</strong> <?= e($user['nom']) ?>
            </div>
            <div class="col-md-6">
                <strong>Prénom :</strong> <?= e($user['prenom']) ?>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <strong>Email :</strong> <?= e($user['email']) ?>
            </div>
            <div class="col-md-6">
                <strong>Téléphone :</strong> <?= e($user['telephone'] ?? '-') ?>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <strong>Rôle :</strong> <span class="badge bg-primary"><?= e($user['role_nom']) ?></span>
            </div>
            <div class="col-md-6">
                <strong>Statut :</strong>
                <span class="badge bg-<?= $user['actif'] ? 'success' : 'danger' ?>">
                    <?= $user['actif'] ? 'Actif' : 'Inactif' ?>
                </span>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <strong>Créé le :</strong> <?= formatDateTime($user['created_at']) ?>
            </div>
            <div class="col-md-6">
                <strong>Dernière connexion :</strong>
                <?= $user['derniere_connexion'] ? formatDateTime($user['derniere_connexion']) : 'Jamais' ?>
            </div>
        </div>
    </div>
</div>