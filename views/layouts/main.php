<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'EBVP - Gestion des Fidèles' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div id="connection-status"></div>
        <div class="fade-in">
            <?= $content ?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/offline.js"></script>
    <script>
        // Auto-refresh pour éviter les sessions expirées
        setTimeout(() => {
            if (window.location.search.includes('page=home') || window.location.search === '') {
                window.location.reload();
            }
        }, 300000); // 5 minutes
        
        // Validation côté client
        document.addEventListener('DOMContentLoaded', function() {
            const statutSelect = document.getElementById('statut');
            const districtGroup = document.getElementById('district-group');
            
            if (statutSelect && districtGroup) {
                statutSelect.addEventListener('change', function() {
                    if (this.value === 'Membre de l\'église') {
                        districtGroup.style.display = 'block';
                        document.getElementById('district').required = true;
                    } else {
                        districtGroup.style.display = 'none';
                        document.getElementById('district').required = false;
                    }
                });
            }
            
            // Animation des cartes statistiques
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.classList.add('slide-in');
            });
        });
    </script>
</body>
</html>