<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-journal-text me-2"></i>Journal des activités</h1>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-list-ul me-2"></i>Activités récentes (<?= count($logs) ?>)
    </div>
    <div class="card-body p-0">
        <?php if (empty($logs)): ?>
            <div class="p-4 text-center text-muted">
                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                <p class="mt-3">Aucune activité enregistrée</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Date & Heure</th>
                            <th>Utilisateur</th>
                            <th>Action</th>
                            <th>Table</th>
                            <th>Détails</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log): ?>
                        <tr>
                            <td><?= formatDateTime($log['created_at']) ?></td>
                            <td>
                                <?php if ($log['nom']): ?>
                                    <?= e($log['nom'] . ' ' . $log['prenom']) ?><br>
                                    <small class="text-muted"><?= e($log['email']) ?></small>
                                <?php else: ?>
                                    <span class="text-muted">Système</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-<?= 
                                    strpos($log['action'], 'creation') !== false ? 'success' : 
                                    (strpos($log['action'], 'modification') !== false ? 'info' : 
                                    (strpos($log['action'], 'suppression') !== false ? 'danger' : 'secondary')) 
                                ?>">
                                    <?= e($log['action']) ?>
                                </span>
                            </td>
                            <td><?= e($log['table_affectee'] ?? '-') ?></td>
                            <td>
                                <small><?= e($log['details'] ?? '-') ?></small>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

