<?php
$title = isset($success) && $success ? 'EBVP - Succès' : 'EBVP - Erreur';
ob_start();
?>

<style>
.message-container {
    background: white;
    border-radius: 24px;
    padding: 4rem 3rem;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    margin: 3rem auto;
    max-width: 600px;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.message-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 6px;
    background: <?= isset($success) && $success ? 'linear-gradient(135deg, #11998e 0%, #38ef7d 100%)' : 'linear-gradient(135deg, #fc466b 0%, #3f5efb 100%)' ?>;
}

.message-icon {
    font-size: 5rem;
    margin-bottom: 2rem;
    animation: <?= isset($success) && $success ? 'bounce' : 'shake' ?> 1s ease-in-out;
    color: <?= isset($success) && $success ? '#10B981' : '#EF4444' ?>;
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
    40% { transform: translateY(-20px); }
    60% { transform: translateY(-10px); }
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    10%, 30%, 50%, 70%, 90% { transform: translateX(-10px); }
    20%, 40%, 60%, 80% { transform: translateX(10px); }
}

.message-title {
    font-size: 2.5rem;
    font-weight: 800;
    margin-bottom: 1.5rem;
    color: <?= isset($success) && $success ? '#10B981' : '#EF4444' ?>;
}

.message-text {
    font-size: 1.2rem;
    line-height: 1.6;
    color: #4B5563;
    margin-bottom: 3rem;
    padding: 0 1rem;
}

.message-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-modern {
    padding: 1rem 2rem;
    font-weight: 600;
    font-size: 1rem;
    border: none;
    border-radius: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-primary-modern {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.btn-primary-modern:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    text-decoration: none;
    color: white;
}

.btn-secondary-modern {
    background: transparent;
    color: #6C757D;
    border: 2px solid #6C757D;
}

.btn-secondary-modern:hover {
    background: #6C757D;
    color: white;
    transform: translateY(-2px);
    text-decoration: none;
}

.success-decoration {
    background: linear-gradient(135deg, #f0fff4 0%, #dcfce7 100%);
    border: 2px solid rgba(16, 185, 129, 0.2);
}

.error-decoration {
    background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
    border: 2px solid rgba(239, 68, 68, 0.2);
}

@media (max-width: 768px) {
    .message-container { padding: 3rem 2rem; margin: 2rem 1rem; }
    .message-title { font-size: 2rem; }
    .message-text { font-size: 1.1rem; }
    .message-actions { flex-direction: column; }
    .btn-modern { width: 100%; justify-content: center; }
}
</style>

<div class="message-container <?= isset($success) && $success ? 'success-decoration' : 'error-decoration' ?>">
    <div class="message-icon">
        <?php if (isset($success) && $success): ?>
            <i class="fas fa-check-circle"></i>
        <?php else: ?>
            <i class="fas fa-exclamation-triangle"></i>
        <?php endif; ?>
    </div>
    
    <h2 class="message-title">
        <?php if (isset($success) && $success): ?>
            <i class="fas fa-thumbs-up me-2"></i>Parfait !
        <?php else: ?>
            <i class="fas fa-times-circle me-2"></i>Oups !
        <?php endif; ?>
    </h2>
    
    <p class="message-text"><?= htmlspecialchars($message) ?></p>
    
    <div class="message-actions">
        <?php if (!isset($success) || !$success): ?>
            <a href="javascript:history.back()" class="btn-modern btn-secondary-modern">
                <i class="fas fa-arrow-left me-2"></i>Retour
            </a>
        <?php endif; ?>
        <a href="?page=home" class="btn-modern btn-primary-modern">
            <i class="fas fa-home me-2"></i>Accueil
        </a>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'views/layouts/main.php';
?>