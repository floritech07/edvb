<?php
$title = 'EBVP - Enregistrement d\'Entrée';
ob_start();
?>

<style>
.modern-form-container {
    background: white;
    border-radius: 24px;
    padding: 3rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin: 2rem auto;
    max-width: 800px;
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
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.modern-header {
    text-align: center;
    margin-bottom: 3rem;
    padding-bottom: 2rem;
    border-bottom: 2px solid #f8f9fa;
}

.modern-icon {
    font-size: 4rem;
    color: #10B981;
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
    border-left: 4px solid #4FA3FF;
}

.section-title {
    color: #0A2A66;
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 1.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #4FA3FF;
}

.modern-input-group {
    display: flex;
    margin-bottom: 1.5rem;
}

.input-icon {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
    font-size: 1rem;
    background: white;
    transition: all 0.3s ease;
}

.modern-input:focus {
    outline: none;
    border-color: #4FA3FF;
    box-shadow: 0 0 0 4px rgba(79, 163, 255, 0.1);
}

.modern-label {
    font-weight: 600;
    color: #0A2A66;
    margin-bottom: 0.75rem;
    display: block;
    font-size: 1rem;
}

.modern-textarea {
    width: 100%;
    border: 2px solid #E5E7EB;
    border-radius: 12px;
    padding: 1rem 1.25rem;
    font-size: 1rem;
    background: white;
    transition: all 0.3s ease;
    resize: vertical;
    min-height: 120px;
}

.modern-textarea:focus {
    outline: none;
    border-color: #4FA3FF;
    box-shadow: 0 0 0 4px rgba(79, 163, 255, 0.1);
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

.btn-success-modern {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.btn-success-modern:hover {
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

.row { display: flex; gap: 1rem; }
.col { flex: 1; }

@media (max-width: 768px) {
    .row { flex-direction: column; }
    .modern-form-container { padding: 2rem 1.5rem; }
    .form-section { padding: 1.5rem; }
}
</style>

<div class="modern-form-container">
    <div class="modern-header">
        <div class="modern-icon">
            <i class="fas fa-sign-in-alt"></i>
        </div>
        <h2 class="modern-title">
            <i class="fas fa-user-plus me-2"></i>Enregistrement d'Entrée
        </h2>
        <p style="color: #6C757D; font-size: 1.1rem;">
            <i class="fas fa-info-circle me-2"></i>Bienvenue ! Veuillez remplir le formulaire ci-dessous
        </p>
    </div>
    
    <form method="POST">
        <div class="form-section">
            <h4 class="section-title">
                <i class="fas fa-user-circle me-2"></i>Informations Personnelles
            </h4>
            <div class="row">
                <div class="col">
                    <label class="modern-label">
                        <i class="fas fa-user me-2"></i>Nom de famille *
                    </label>
                    <div class="modern-input-group">
                        <span class="input-icon"><i class="fas fa-user"></i></span>
                        <input type="text" class="modern-input" name="nom" required placeholder="Entrez votre nom">
                    </div>
                </div>
                <div class="col">
                    <label class="modern-label">
                        <i class="fas fa-id-card me-2"></i>Prénoms *
                    </label>
                    <div class="modern-input-group">
                        <span class="input-icon"><i class="fas fa-id-card"></i></span>
                        <input type="text" class="modern-input" name="prenoms" required placeholder="Entrez vos prénoms">
                    </div>
                </div>
            </div>
        </div>
        
        <div class="form-section">
            <h4 class="section-title">
                <i class="fas fa-address-book me-2"></i>Contact
            </h4>
            <div class="row">
                <div class="col">
                    <label class="modern-label">
                        <i class="fas fa-phone me-2"></i>Téléphone *
                    </label>
                    <div class="modern-input-group">
                        <span class="input-icon"><i class="fas fa-phone"></i></span>
                        <input type="tel" class="modern-input" name="telephone" required placeholder="Ex: +225 01 02 03 04 05">
                    </div>
                </div>
                <div class="col">
                    <label class="modern-label">
                        <i class="fas fa-envelope me-2"></i>Email (optionnel)
                    </label>
                    <div class="modern-input-group">
                        <span class="input-icon"><i class="fas fa-envelope"></i></span>
                        <input type="email" class="modern-input" name="email" placeholder="exemple@email.com">
                    </div>
                </div>
            </div>
        </div>
        
        <div class="form-section">
            <h4 class="section-title">
                <i class="fas fa-info-circle me-2"></i>Informations Générales
            </h4>
            <div class="row">
                <div class="col">
                    <label class="modern-label">
                        <i class="fas fa-venus-mars me-2"></i>Sexe *
                    </label>
                    <div class="modern-input-group">
                        <span class="input-icon"><i class="fas fa-venus-mars"></i></span>
                        <select class="modern-input" name="sexe" required>
                            <option value="">Choisissez votre sexe</option>
                            <option value="Homme">Homme</option>
                            <option value="Femme">Femme</option>
                        </select>
                    </div>
                </div>
                <div class="col">
                    <label class="modern-label">
                        <i class="fas fa-briefcase me-2"></i>Profession *
                    </label>
                    <div class="modern-input-group">
                        <span class="input-icon"><i class="fas fa-briefcase"></i></span>
                        <input type="text" class="modern-input" name="profession" required placeholder="Votre métier ou activité">
                    </div>
                </div>
            </div>
            
            <label class="modern-label">
                <i class="fas fa-map-marker-alt me-2"></i>Lieu de résidence *
            </label>
            <div class="modern-input-group">
                <span class="input-icon"><i class="fas fa-map-marker-alt"></i></span>
                <input type="text" class="modern-input" name="lieu_residence" required placeholder="Ville, quartier ou commune">
            </div>
        </div>
        
        <div class="form-section">
            <h4 class="section-title">
                <i class="fas fa-church me-2"></i>Statut à l'Église
            </h4>
            <div class="row">
                <div class="col">
                    <label class="modern-label">
                        <i class="fas fa-tag me-2"></i>Votre statut *
                    </label>
                    <div class="modern-input-group">
                        <span class="input-icon"><i class="fas fa-tag"></i></span>
                        <select class="modern-input" id="statut" name="statut" required>
                            <option value="">Choisissez votre statut</option>
                            <option value="Membre de l'église">Membre de l'église</option>
                            <option value="Invité">Invité / Visiteur</option>
                        </select>
                    </div>
                </div>
                <div class="col">
                    <div id="district-group" style="display: none;">
                        <label class="modern-label">
                            <i class="fas fa-map-pin me-2"></i>District
                        </label>
                        <div class="modern-input-group">
                            <span class="input-icon"><i class="fas fa-map-pin"></i></span>
                            <select class="modern-input" id="district" name="district">
                                <option value="">Sélectionnez votre district</option>
                                <option value="District A">District A</option>
                                <option value="District B">District B</option>
                                <option value="District C">District C</option>
                                <option value="District D">District D</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="form-section">
            <h4 class="section-title">
                <i class="fas fa-comment-dots me-2"></i>Informations Complémentaires
            </h4>
            <label class="modern-label">
                <i class="fas fa-comment me-2"></i>Autres informations (optionnel)
            </label>
            <textarea class="modern-textarea" name="autres_infos" rows="4" placeholder="Ajoutez toute information que vous jugez utile..."></textarea>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-modern btn-success-modern">
                <i class="fas fa-check-circle me-2"></i>Confirmer mon Entrée
            </button>
            <a href="?page=home" class="btn-modern btn-secondary-modern">
                <i class="fas fa-arrow-left me-2"></i>Retour
            </a>
        </div>
    </form>
</div>

<script>
document.getElementById('statut').addEventListener('change', function() {
    const districtGroup = document.getElementById('district-group');
    const districtSelect = document.getElementById('district');
    
    if (this.value === 'Membre de l\'église') {
        districtGroup.style.display = 'block';
        districtSelect.required = true;
    } else {
        districtGroup.style.display = 'none';
        districtSelect.required = false;
    }
});
</script>

<?php
$content = ob_get_clean();
include 'views/layouts/main.php';
?>