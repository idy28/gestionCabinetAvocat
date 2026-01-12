<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-speedometer2 me-2"></i>Tableau de bord</h1>
    <span class="text-muted"><?= formatDate(date('Y-m-d'), 'd/m/Y') ?></span>
</div>

<!-- Statistiques -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total Clients</p>
                    <h3 class="stat-value mb-0"><?= $totalClients ?></h3>
                </div>
                <div class="stat-icon text-primary">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Dossiers en cours</p>
                    <h3 class="stat-value mb-0"><?= $dossiersEnCours ?></h3>
                </div>
                <div class="stat-icon text-info">
                    <i class="bi bi-folder-open"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Audiences à venir</p>
                    <h3 class="stat-value mb-0"><?= $audiencesAVenir ?></h3>
                </div>
                <div class="stat-icon text-warning">
                    <i class="bi bi-calendar-event"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Factures impayées</p>
                    <h3 class="stat-value mb-0"><?= $facturesImpayees ?></h3>
                </div>
                <div class="stat-icon text-danger">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Graphique Dossiers par statut -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-pie-chart me-2"></i>Dossiers par statut
            </div>
            <div class="card-body">
                <canvas id="dossiersChart" height="200"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Revenus -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-currency-euro me-2"></i>Revenus du mois
            </div>
            <div class="card-body text-center">
                <h2 class="text-primary mb-0"><?= formatMoney($revenuMensuel) ?></h2>
                <p class="text-muted"><?= date('F Y') ?></p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <!-- Audiences à venir -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-calendar-check me-2"></i>Prochaines audiences
            </div>
            <div class="card-body">
                <?php if (empty($audiencesProchaines)): ?>
                    <p class="text-muted text-center">Aucune audience à venir</p>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($audiencesProchaines as $audience): ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1"><?= e($audience['dossier_titre']) ?></h6>
                                    <p class="mb-1 small text-muted">
                                        <i class="bi bi-calendar me-1"></i><?= formatDateTime($audience['date_audience']) ?>
                                    </p>
                                    <p class="mb-0 small">
                                        <i class="bi bi-geo-alt me-1"></i><?= e($audience['lieu']) ?>
                                    </p>
                                </div>
                                <span class="badge bg-warning"><?= e($audience['statut']) ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Activités récentes -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-clock-history me-2"></i>Activités récentes
            </div>
            <div class="card-body">
                <?php if (empty($logsRecents)): ?>
                    <p class="text-muted text-center">Aucune activité récente</p>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach (array_slice($logsRecents, 0, 5) as $log): ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1"><?= e($log['action']) ?></h6>
                                    <p class="mb-1 small text-muted">
                                        <?= e($log['nom'] ?? 'Système') ?> <?= e($log['prenom'] ?? '') ?>
                                    </p>
                                    <p class="mb-0 small">
                                        <i class="bi bi-clock me-1"></i><?= formatDateTime($log['created_at']) ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
// Graphique des dossiers par statut
const dossiersData = <?= json_encode($dossiersParStatut) ?>;
const labels = dossiersData.map(d => d.statut);
const data = dossiersData.map(d => parseInt(d.total));

const ctx = document.getElementById('dossiersChart').getContext('2d');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: labels,
        datasets: [{
            data: data,
            backgroundColor: [
                '#3b82f6',
                '#10b981',
                '#f59e0b',
                '#ef4444'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});
</script>

