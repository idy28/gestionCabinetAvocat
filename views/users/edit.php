<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-pencil me-2"></i>Modifier l'utilisateur</h1>
    <a href="<?= url('users', ['action' => 'view', 'id' => $user['id']]) ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Retour
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-file-earmark-edit me-2"></i>Modifier les informations
    </div>
    <div class="card-body">
        <form method="POST" action="<?= url('users', ['action' => 'update', 'id' => $user['id']]) ?>">
            <input type="hidden" name="csrf_token" value="<?= Session::generateCSRFToken() ?>">

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nom" name="nom" value="<?= e($user['nom']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="prenom" class="form-label">Prénom <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="prenom" name="prenom" value="<?= e($user['prenom']) ?>"
                        required>
                </div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control" id="email" name="email" value="<?= e($user['email']) ?>"
                    required>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="password" class="form-label">Nouveau mot de passe</label>
                    <input type="password" class="form-control" id="password" name="password" minlength="6">
                    <small class="text-muted">Laisser vide pour ne pas modifier</small>
                </div>
                <div class="col-md-6">
                    <label for="telephone" class="form-label">Téléphone</label>
                    <input type="tel" class="form-control" id="telephone" name="telephone"
                        value="<?= e($user['telephone'] ?? '') ?>">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="role_id" class="form-label">Rôle <span class="text-danger">*</span></label>
                    <select class="form-select" id="role_id" name="role_id" required>
                        <?php foreach ($roles as $role): ?>
                            <option value="<?= $role['id'] ?>" <?= $role['id'] == $user['role_id'] ? 'selected' : '' ?>>
                                <?= e($role['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="actif" class="form-label">Statut</label>
                    <select class="form-select" id="actif" name="actif">
                        <option value="1" <?= $user['actif'] ? 'selected' : '' ?>>Actif</option>
                        <option value="0" <?= !$user['actif'] ? 'selected' : '' ?>>Inactif</option>
                    </select>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="<?= url('users', ['action' => 'view', 'id' => $user['id']]) ?>"
                    class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-2"></i>Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>