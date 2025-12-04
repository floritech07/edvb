<?php
$title = 'EBVP - Tableau de bord';
ob_start();
?>

<div class="dashboard-header">
    <h1 class="dashboard-title">
        <i class="fas fa-chart-line me-3"></i>Tableau de bord
    </h1>
    <div class="dashboard-actions">
        <a href="?page=home" class="btn btn-outline-secondary">
            <i class="fas fa-home me-2"></i>Accueil
        </a>
        <a href="#" class="btn btn-outline-danger" onclick="showLogoutModal()">
            <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
        </a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon">
                <i class="fas fa-sign-in-alt" style="color: var(--info);"></i>
            </div>
        </div>
        <div class="stat-number"><?= $stats['total_entrees'] ?></div>
        <div class="stat-label">Total Entrées</div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon">
                <i class="fas fa-sign-out-alt" style="color: var(--success);"></i>
            </div>
        </div>
        <div class="stat-number"><?= $stats['total_sorties'] ?></div>
        <div class="stat-label">Total Sorties</div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon">
                <i class="fas fa-users" style="color: var(--primary-blue);"></i>
            </div>
        </div>
        <div class="stat-number"><?= $stats['membres'] ?></div>
        <div class="stat-label">Membres</div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon">
                <i class="fas fa-user-friends" style="color: var(--warning);"></i>
            </div>
        </div>
        <div class="stat-number"><?= $stats['invites'] ?></div>
        <div class="stat-label">Invités</div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon">
                <i class="fas fa-male" style="color: var(--accent-blue);"></i>
            </div>
        </div>
        <div class="stat-number"><?= $stats['hommes'] ?></div>
        <div class="stat-label">Hommes</div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon">
                <i class="fas fa-female" style="color: var(--danger);"></i>
            </div>
        </div>
        <div class="stat-number"><?= $stats['femmes'] ?></div>
        <div class="stat-label">Femmes</div>
    </div>
</div>

<div class="table-container">
    <div class="table-header">
        <h3 class="table-title">
            <i class="fas fa-calendar-day me-2"></i>
            Présences du <?= date('d/m/Y', strtotime($_GET['date'] ?? date('Y-m-d'))) ?>
        </h3>
        <div class="table-filters">
            <form method="GET" class="d-flex align-items-center gap-2">
                <input type="hidden" name="page" value="admin">
                <input type="hidden" name="action" value="dashboard">
                <input type="date" name="date" value="<?= $_GET['date'] ?? date('Y-m-d') ?>" class="form-control">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter me-2"></i>Filtrer
                </button>
            </form>
            <a href="?page=admin&action=export&format=csv&date=<?= $_GET['date'] ?? date('Y-m-d') ?>" class="btn btn-success">
                <i class="fas fa-download me-2"></i>Export CSV
            </a>
        </div>
    </div>
    
    <?php if (empty($presences)): ?>
        <div class="text-center py-5">
            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
            <h4 class="text-muted">Aucune présence enregistrée</h4>
            <p class="text-muted">Aucune donnée disponible pour cette date.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th><i class="fas fa-user me-2"></i>Nom</th>
                        <th><i class="fas fa-id-card me-2"></i>Prénoms</th>
                        <th><i class="fas fa-phone me-2"></i>Téléphone</th>
                        <th><i class="fas fa-tag me-2"></i>Statut</th>
                        <th><i class="fas fa-map-marker-alt me-2"></i>District</th>
                        <th><i class="fas fa-clock me-2"></i>Arrivée</th>
                        <th><i class="fas fa-door-open me-2"></i>Sortie</th>
                        <th><i class="fas fa-hourglass-half me-2"></i>Durée</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($presences as $presence): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($presence['nom']) ?></strong></td>
                            <td><?= htmlspecialchars($presence['prenoms']) ?></td>
                            <td>
                                <i class="fas fa-phone-alt me-1 text-muted"></i>
                                <?= htmlspecialchars($presence['telephone']) ?>
                            </td>
                            <td>
                                <span class="badge <?= $presence['statut'] === 'Membre de l\'église' ? 'bg-primary' : 'bg-secondary' ?>">
                                    <i class="fas <?= $presence['statut'] === 'Membre de l\'église' ? 'fa-church' : 'fa-user-friends' ?> me-1"></i>
                                    <?= htmlspecialchars($presence['statut']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($presence['district']): ?>
                                    <i class="fas fa-map-pin me-1 text-muted"></i>
                                    <?= htmlspecialchars($presence['district']) ?>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-info">
                                    <i class="fas fa-sign-in-alt me-1"></i>
                                    <?= date('H:i', strtotime($presence['heure_arrivee'])) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($presence['heure_sortie']): ?>
                                    <span class="badge bg-success">
                                        <i class="fas fa-sign-out-alt me-1"></i>
                                        <?= date('H:i', strtotime($presence['heure_sortie'])) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-warning">
                                        <i class="fas fa-user-clock me-1"></i>
                                        Présent
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($presence['duree_presence']): ?>
                                    <span class="text-success fw-bold">
                                        <i class="fas fa-stopwatch me-1"></i>
                                        <?= $presence['duree_presence'] ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Modal de confirmation de déconnexion -->
<div id="logoutModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 20px; padding: 2rem; max-width: 400px; margin: 2rem; box-shadow: 0 20px 40px rgba(0,0,0,0.3); text-align: center;">
        <div style="font-size: 3rem; color: #EF4444; margin-bottom: 1rem;">
            <i class="fas fa-sign-out-alt"></i>
        </div>
        <h3 style="color: #1F2937; margin-bottom: 1rem;">Confirmer la déconnexion</h3>
        <p style="color: #6B7280; margin-bottom: 2rem;">Voulez-vous vraiment vous déconnecter de l'administration ?</p>
        <div style="display: flex; gap: 1rem; justify-content: center;">
            <button onclick="hideLogoutModal()" style="padding: 0.75rem 1.5rem; border: 2px solid #6B7280; background: transparent; color: #6B7280; border-radius: 12px; cursor: pointer; font-weight: 600;">
                <i class="fas fa-times me-2"></i>Annuler
            </button>
            <a href="?page=admin&action=logout" style="padding: 0.75rem 1.5rem; background: linear-gradient(135deg, #fc466b 0%, #3f5efb 100%); color: white; border-radius: 12px; text-decoration: none; font-weight: 600;">
                <i class="fas fa-check me-2"></i>Déconnecter
            </a>
        </div>
    </div>
</div>

<script>
function showLogoutModal() {
    document.getElementById('logoutModal').style.display = 'flex';
}

function hideLogoutModal() {
    document.getElementById('logoutModal').style.display = 'none';
}

// Fermer la modal en cliquant à l'extérieur
document.getElementById('logoutModal').addEventListener('click', function(e) {
    if (e.target === this) {
        hideLogoutModal();
    }
});
</script>

<?php
$content = ob_get_clean();
include 'views/layouts/main.php';
?>