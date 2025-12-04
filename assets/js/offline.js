// Gestion du mode hors ligne pour l'application EBVP
class OfflineManager {
    constructor() {
        this.isOnline = navigator.onLine;
        this.pendingData = this.loadPendingData();
        this.initEventListeners();
        this.updateUI();
    }

    initEventListeners() {
        window.addEventListener('online', () => {
            this.isOnline = true;
            this.updateUI();
            this.syncPendingData();
        });

        window.addEventListener('offline', () => {
            this.isOnline = false;
            this.updateUI();
        });

        // Intercepter les soumissions de formulaire
        document.addEventListener('submit', (e) => {
            if (!this.isOnline && e.target.tagName === 'FORM') {
                e.preventDefault();
                this.handleOfflineSubmission(e.target);
            }
        });
    }

    updateUI() {
        const statusElement = document.getElementById('connection-status');
        if (statusElement) {
            if (this.isOnline) {
                statusElement.innerHTML = '<span class="badge bg-success">En ligne</span>';
            } else {
                statusElement.innerHTML = '<span class="badge bg-warning">Hors ligne</span>';
            }
        }

        // Afficher un message si hors ligne
        if (!this.isOnline) {
            this.showOfflineMessage();
        } else {
            this.hideOfflineMessage();
        }
    }

    showOfflineMessage() {
        let offlineAlert = document.getElementById('offline-alert');
        if (!offlineAlert) {
            offlineAlert = document.createElement('div');
            offlineAlert.id = 'offline-alert';
            offlineAlert.className = 'alert alert-warning fixed-top m-3';
            offlineAlert.innerHTML = `
                <strong>Mode hors ligne activé</strong><br>
                Les données seront synchronisées dès le retour de la connexion.
                <span id="pending-count" class="badge bg-secondary ms-2">${this.pendingData.length}</span>
            `;
            document.body.insertBefore(offlineAlert, document.body.firstChild);
        }
    }

    hideOfflineMessage() {
        const offlineAlert = document.getElementById('offline-alert');
        if (offlineAlert) {
            offlineAlert.remove();
        }
    }

    handleOfflineSubmission(form) {
        const formData = new FormData(form);
        const data = {};
        
        for (let [key, value] of formData.entries()) {
            data[key] = value;
        }

        // Ajouter timestamp et type d'action
        data.timestamp = new Date().toISOString();
        data.action = form.action || window.location.href;
        data.method = form.method || 'POST';

        // Stocker en local
        this.pendingData.push(data);
        this.savePendingData();

        // Afficher message de confirmation
        this.showOfflineConfirmation(data);
        this.updatePendingCount();
    }

    showOfflineConfirmation(data) {
        const message = data.prenoms ? 
            `${data.prenoms}, votre ${data.action.includes('entree') ? 'entrée' : 'sortie'} a été enregistrée localement.` :
            'Données enregistrées localement.';

        const confirmationDiv = document.createElement('div');
        confirmationDiv.className = 'alert alert-info mt-3';
        confirmationDiv.innerHTML = `
            <strong>Enregistrement hors ligne</strong><br>
            ${message}<br>
            <small>Les données seront synchronisées automatiquement.</small>
        `;

        const container = document.querySelector('.container');
        if (container) {
            container.insertBefore(confirmationDiv, container.firstChild);
            
            // Redirection après 5 secondes
            setTimeout(() => {
                window.location.href = '?page=home';
            }, 5000);
        }
    }

    async syncPendingData() {
        if (this.pendingData.length === 0) return;

        const dataToSync = [...this.pendingData];
        let syncedCount = 0;

        for (const data of dataToSync) {
            try {
                const response = await fetch(data.action, {
                    method: data.method,
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams(data)
                });

                if (response.ok) {
                    // Retirer de la liste des données en attente
                    const index = this.pendingData.findIndex(item => 
                        item.timestamp === data.timestamp
                    );
                    if (index > -1) {
                        this.pendingData.splice(index, 1);
                        syncedCount++;
                    }
                }
            } catch (error) {
                console.error('Erreur de synchronisation:', error);
            }
        }

        if (syncedCount > 0) {
            this.savePendingData();
            this.showSyncNotification(syncedCount);
            this.updatePendingCount();
        }
    }

    showSyncNotification(count) {
        const notification = document.createElement('div');
        notification.className = 'alert alert-success fixed-top m-3';
        notification.style.zIndex = '9999';
        notification.innerHTML = `
            <strong>Synchronisation réussie !</strong><br>
            ${count} enregistrement(s) synchronisé(s).
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 5000);
    }

    updatePendingCount() {
        const countElement = document.getElementById('pending-count');
        if (countElement) {
            countElement.textContent = this.pendingData.length;
        }
    }

    loadPendingData() {
        try {
            const data = localStorage.getItem('ebvp_pending_data');
            return data ? JSON.parse(data) : [];
        } catch (error) {
            console.error('Erreur de chargement des données locales:', error);
            return [];
        }
    }

    savePendingData() {
        try {
            localStorage.setItem('ebvp_pending_data', JSON.stringify(this.pendingData));
        } catch (error) {
            console.error('Erreur de sauvegarde des données locales:', error);
        }
    }
}

// Initialiser le gestionnaire hors ligne
document.addEventListener('DOMContentLoaded', () => {
    window.offlineManager = new OfflineManager();
});