<div class="login-container">
    <div class="text-center mb-4">
        <i class="bi bi-briefcase-fill" style="font-size: 3rem; color: var(--primary-color);"></i>
        <h2 class="mt-3 mb-1"><?= APP_NAME ?></h2>
        <p class="text-muted">Connexion à votre espace</p>
    </div>
    
    <?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= e($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
    <form method="POST" action="<?= url('login') ?>">
        <input type="hidden" name="csrf_token" value="<?= Session::generateCSRFToken() ?>">
        
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" class="form-control" id="email" name="email" required autofocus>
            </div>
        </div>
        
        <div class="mb-3">
            <label for="password" class="form-label">Mot de passe</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
        </div>
        
        <button type="submit" class="btn btn-primary w-100 mb-3">
            <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
        </button>
    </form>
    
    <div class="text-center text-muted small">
        <p class="mb-0">Identifiants par défaut :</p>
        <p class="mb-0"><strong>admin@cabinet.fr</strong> / <strong>admin123</strong></p>
    </div>
</div>

