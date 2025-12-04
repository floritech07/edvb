<?php
$title = 'EBVP - Accueil';
ob_start();
?>

<div class="welcome-header">
    <h1><i class="fas fa-church me-3"></i>Bienvenue à l'Église Baptiste Vie Profonde</h1>
    <p><i class="fas fa-users me-2"></i>Système de gestion des entrées et sorties des fidèles</p>
</div>

<div class="action-buttons">
    <a href="?page=home&action=entree" class="action-card entree">
        <span class="action-icon">
            <i class="fas fa-sign-in-alt"></i>
        </span>
        <div class="action-title">ENTRÉE</div>
        <div class="action-subtitle">
            <i class="fas fa-arrow-right me-2"></i>Enregistrer votre arrivée
        </div>
    </a>
    
    <a href="?page=home&action=sortie" class="action-card sortie">
        <span class="action-icon">
            <i class="fas fa-sign-out-alt"></i>
        </span>
        <div class="action-title">SORTIE</div>
        <div class="action-subtitle">
            <i class="fas fa-arrow-left me-2"></i>Enregistrer votre départ
        </div>
    </a>
</div>

<div class="text-center" style="margin-top: 3rem;">
    <div style="font-size: 0.9rem; color: #9CA3AF; margin-bottom: 1rem;">
        <i class="fas fa-info-circle me-2"></i>Système de gestion EBVP - Version 1.0
    </div>
    <div style="position: relative; display: inline-block;">
        <div id="admin-access" style="width: 50px; height: 50px; background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease;" onclick="checkAdminAccess()">
            <i class="fas fa-cog" style="color: #9CA3AF; font-size: 1.2rem;"></i>
        </div>
    </div>
</div>

<script>
let clickCount = 0;
let clickTimer = null;

function checkAdminAccess() {
    clickCount++;
    
    if (clickCount === 1) {
        clickTimer = setTimeout(() => {
            clickCount = 0;
        }, 2000);
    } else if (clickCount === 5) {
        clearTimeout(clickTimer);
        clickCount = 0;
        window.location.href = '?page=admin';
    }
    
    // Animation visuelle
    const icon = document.getElementById('admin-access');
    icon.style.transform = 'scale(0.9)';
    setTimeout(() => {
        icon.style.transform = 'scale(1)';
    }, 150);
}
</script>

<?php
$content = ob_get_clean();
include 'views/layouts/main.php';
?>