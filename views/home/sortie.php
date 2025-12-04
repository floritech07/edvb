<?php
$title = 'EBVP - Enregistrement de Sortie';
ob_start();
?>

<style>
.modern-form-container {
    background: white;
    border-radius: 24px;
    padding: 3rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin: 2rem auto;
    max-width: 700px;
    position: relative;
    overflow: hidden;
}

.modern-form-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(135deg, #fc466b 0%, #3f5efb 100%);
}

.modern-header {
    text-align: center;
    margin-bottom: 3rem;
    padding-bottom: 2rem;
    border-bottom: 2px solid #f8f9fa;
}

.modern-icon {
    font-size: 4rem;
    color: #EF4444;
    margin-bottom: 1.5rem;
    animation: bounce 2s infinite;
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
    40% { transform: translateY(-10px); }
    60% { transform: translateY(-5px); }
}

.modern-title {
    font-size: 2.2rem;
    font-weight: 700;
    color: #0A2A66;
    margin-bottom: 1rem;
}

.form-section {
    background: #F8FAFC;
    border-radius: 16px;
    padding: 2rem;
    margin-bottom: 2rem;
    border-left: 4px solid #EF4444;
}

.section-title {
    color: #0A2A66;
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 1.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #EF4444;
}

.modern-input-group {
    display: flex;
    margin-bottom: 1.5rem;
}

.input-icon {
    background: linear-gradient(135deg, #fc466b 0%, #3f5efb 100%);
    color: white;
    padding: 1rem;
    border-radius: 12px 0 0 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 50px;
    font-weight: 600;
}

.modern-input {
    flex: 1;
    border: 2px solid #E5E7EB;
    border-left: none;
    border-radius: 0 12px 12px 0;
    padding: 1rem 1.25rem;
    font-size: 1.1rem;
    background: white;
    transition: all 0.3s ease;
}

.modern-input:focus {
    outline: none;
    border-color: #EF4444;
    box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
}

.modern-label {
    font-weight: 600;
    color: #0A2A66;
    margin-bottom: 0.75rem;
    display: block;
    font-size: 1rem;
}

.form-actions {
    text-align: center;
    padding: 2rem;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    border-radius: 16px;
    margin-top: 2rem;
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
    margin: 0 0.5rem;
}

.btn-danger-modern {
    background: linear-gradient(135deg, #fc466b 0%, #3f5efb 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.btn-danger-modern:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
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
}

.alert-modern {
    background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
    color: #3B82F6;
    border-left: 4px solid #3B82F6;
    border-radius: 12px;
    padding: 1rem 1.5rem;
    margin-bottom: 1rem;
}

.departure-info {
    background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
    border-radius: 16px;
    padding: 2rem;
    margin: 2rem 0;
    border: 2px solid rgba(59, 130, 246, 0.1);
}

.info-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-top: 1rem;
}

.info-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    text-align: center;
    transition: all 0.3s ease;
}

.info-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.info-card i {
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

.info-card h5 {
    color: #6C757D;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.5rem;
}

.info-card p {
    color: #1F2937;
    font-size: 1.1rem;
    font-weight: 600;
    margin: 0;
}

.row { display: flex; gap: 1rem; }
.col { flex: 1; }

@media (max-width: 768px) {
    .row { flex-direction: column; }
    .modern-form-container { padding: 2rem 1.5rem; }
    .form-section { padding: 1.5rem; }
    .info-cards { grid-template-columns: 1fr; }
}
</style>

<div class="modern-form-container">
    <div class="modern-header">
        <div class="modern-icon">
            <i class="fas fa-sign-out-alt"></i>
        </div>
        <h2 class="modern-title">
            <i class="fas fa-door-open me-2"></i>Enregistrement de Sortie
        </h2>
        <p style="color: #6C757D; font-size: 1.1rem;">
            <i class="fas fa-info-circle me-2"></i>Merci pour votre présence ! Confirmez votre départ
        </p>
        <div class="alert-modern">
            <i class="fas fa-lightbulb me-2"></i>
            <strong>Information :</strong> Saisissez exactement le même nom et prénoms que lors de votre entrée
        </div>
    </div>
    
    <form method="POST">
        <div class="form-section">
            <h4 class="section-title">
                <i class="fas fa-search me-2"></i>Identification
            </h4>
            <p style="color: #6C757D; margin-bottom: 2rem;">
                Nous allons rechercher votre entrée d'aujourd'hui avec ces informations
            </p>
            
            <div class="row">
                <div class="col">
                    <label class="modern-label">
                        <i class="fas fa-user me-2"></i>Nom de famille *
                    </label>
                    <div class="modern-input-group">
                        <span class="input-icon"><i class="fas fa-user"></i></span>
                        <input type="text" class="modern-input" name="nom" required placeholder="Votre nom exactement" autocomplete="family-name">
                    </div>
                    <small style="color: #6C757D; font-size: 0.85rem;">
                        <i class="fas fa-exclamation-triangle me-1"></i>Respectez les majuscules/minuscules
                    </small>
                </div>
                <div class="col">
                    <label class="modern-label">
                        <i class="fas fa-id-card me-2"></i>Prénoms *
                    </label>
                    <div class="modern-input-group">
                        <span class="input-icon"><i class="fas fa-id-card"></i></span>
                        <input type="text" class="modern-input" name="prenoms" required placeholder="Vos prénoms exactement" autocomplete="given-name">
                    </div>
                    <small style="color: #6C757D; font-size: 0.85rem;">
                        <i class="fas fa-exclamation-triangle me-1"></i>Comme saisis à l'entrée
                    </small>
                </div>
            </div>
        </div>
        
        <div class="departure-info">
            <h4 style="text-align: center; color: #0A2A66; margin-bottom: 1rem;">
                <i class="fas fa-clock me-2"></i>Informations de Sortie
            </h4>
            <div class="info-cards">
                <div class="info-card">
                    <i class="fas fa-clock" style="color: #3B82F6;"></i>
                    <h5>Heure actuelle</h5>
                    <p id="current-time"></p>
                </div>
                <div class="info-card">
                    <i class="fas fa-calendar-day" style="color: #10B981;"></i>
                    <h5>Date</h5>
                    <p><?= date('d/m/Y') ?></p>
                </div>
                <div class="info-card">
                    <i class="fas fa-stopwatch" style="color: #F59E0B;"></i>
                    <h5>Durée calculée</h5>
                    <p>Automatiquement</p>
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-modern btn-danger-modern">
                <i class="fas fa-check-circle me-2"></i>Confirmer ma Sortie
            </button>
            <a href="?page=home" class="btn-modern btn-secondary-modern">
                <i class="fas fa-arrow-left me-2"></i>Retour
            </a>
        </div>
    </form>
</div>

<script>
// Affichage de l'heure en temps réel
function updateTime() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('fr-FR', { 
        hour: '2-digit', 
        minute: '2-digit', 
        second: '2-digit' 
    });
    document.getElementById('current-time').textContent = timeString;
}

// Mettre à jour l'heure toutes les secondes
setInterval(updateTime, 1000);
updateTime(); // Affichage initial
</script>

<?php
$content = ob_get_clean();
include 'views/layouts/main.php';
?>