<?php
$title = 'EBVP - Connexion Administrateur';
ob_start();
?>

<div class="login-container">
    <div class="login-header">
        <i class="fas fa-shield-alt fa-3x mb-3" style="color: var(--primary-blue);"></i>
        <h2>Administration EBVP</h2>
        <p class="text-muted"><i class="fas fa-lock me-2"></i>Accès réservé aux administrateurs</p>
    </div>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle me-2"></i><?= $error ?>
        </div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label for="password" class="form-label">
                <i class="fas fa-key me-2"></i>Mot de passe
            </label>
            <input type="password" class="form-control" id="password" name="password" required placeholder="Saisissez votre mot de passe">
        </div>
        
        <button type="submit" class="btn btn-primary w-100 mb-3">
            <i class="fas fa-sign-in-alt me-2"></i>Se connecter
        </button>
    </form>
    
    <div class="text-center">
        <a href="?page=home" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Retour à l'accueil
        </a>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'views/layouts/main.php';
?>