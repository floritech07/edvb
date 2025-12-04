<?php
/**
 * Script de sauvegarde automatique pour l'application EBVP
 * À exécuter via cron ou manuellement
 */

require_once 'config/database.php';

class BackupManager {
    private $conn;
    private $backup_dir = 'backups/';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        
        // Créer le dossier de sauvegarde s'il n'existe pas
        if (!is_dir($this->backup_dir)) {
            mkdir($this->backup_dir, 0755, true);
        }
    }

    public function createBackup() {
        $date = date('Y-m-d_H-i-s');
        $filename = $this->backup_dir . "ebvp_backup_$date.sql";
        
        try {
            $sql = "SELECT * FROM fideles ORDER BY id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $backup_content = "-- Sauvegarde EBVP du $date\n";
            $backup_content .= "-- Total enregistrements: " . count($data) . "\n\n";
            
            if (!empty($data)) {
                $backup_content .= "INSERT INTO fideles (nom, prenoms, telephone, email, sexe, profession, lieu_residence, statut, district, autres_infos, heure_arrivee, heure_sortie) VALUES\n";
                
                $values = [];
                foreach ($data as $row) {
                    $values[] = "('" . 
                        addslashes($row['nom']) . "', '" .
                        addslashes($row['prenoms']) . "', '" .
                        addslashes($row['telephone']) . "', '" .
                        addslashes($row['email']) . "', '" .
                        addslashes($row['sexe']) . "', '" .
                        addslashes($row['profession']) . "', '" .
                        addslashes($row['lieu_residence']) . "', '" .
                        addslashes($row['statut']) . "', '" .
                        addslashes($row['district']) . "', '" .
                        addslashes($row['autres_infos']) . "', '" .
                        $row['heure_arrivee'] . "', " .
                        ($row['heure_sortie'] ? "'" . $row['heure_sortie'] . "'" : "NULL") . ")";
                }
                
                $backup_content .= implode(",\n", $values) . ";\n";
            }
            
            file_put_contents($filename, $backup_content);
            
            // Nettoyer les anciennes sauvegardes (garder 30 jours)
            $this->cleanOldBackups();
            
            return $filename;
            
        } catch (Exception $e) {
            throw new Exception("Erreur lors de la sauvegarde: " . $e->getMessage());
        }
    }

    public function exportCSV($date = null) {
        if (!$date) $date = date('Y-m-d');
        
        $filename = $this->backup_dir . "presences_$date.csv";
        
        $sql = "SELECT * FROM fideles WHERE DATE(heure_arrivee) = :date ORDER BY heure_arrivee";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':date', $date);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $file = fopen($filename, 'w');
        
        // En-têtes CSV
        fputcsv($file, [
            'ID', 'Nom', 'Prénoms', 'Téléphone', 'Email', 'Sexe', 
            'Profession', 'Résidence', 'Statut', 'District', 
            'Autres infos', 'Heure Arrivée', 'Heure Sortie'
        ]);
        
        // Données
        foreach ($data as $row) {
            fputcsv($file, $row);
        }
        
        fclose($file);
        return $filename;
    }

    private function cleanOldBackups() {
        $files = glob($this->backup_dir . "ebvp_backup_*.sql");
        $cutoff = time() - (30 * 24 * 60 * 60); // 30 jours
        
        foreach ($files as $file) {
            if (filemtime($file) < $cutoff) {
                unlink($file);
            }
        }
    }

    public function getBackupsList() {
        $files = glob($this->backup_dir . "ebvp_backup_*.sql");
        rsort($files); // Plus récent en premier
        
        $backups = [];
        foreach ($files as $file) {
            $backups[] = [
                'filename' => basename($file),
                'size' => filesize($file),
                'date' => date('d/m/Y H:i', filemtime($file))
            ];
        }
        
        return $backups;
    }
}

// Utilisation du script
if (php_sapi_name() === 'cli' || isset($_GET['backup'])) {
    try {
        $backup = new BackupManager();
        
        if (isset($_GET['action'])) {
            switch ($_GET['action']) {
                case 'create':
                    $file = $backup->createBackup();
                    echo "Sauvegarde créée: $file\n";
                    break;
                    
                case 'csv':
                    $date = $_GET['date'] ?? date('Y-m-d');
                    $file = $backup->exportCSV($date);
                    echo "Export CSV créé: $file\n";
                    break;
                    
                case 'list':
                    $backups = $backup->getBackupsList();
                    echo "Sauvegardes disponibles:\n";
                    foreach ($backups as $b) {
                        echo "- {$b['filename']} ({$b['date']}) - " . round($b['size']/1024, 2) . " KB\n";
                    }
                    break;
            }
        } else {
            // Sauvegarde par défaut
            $file = $backup->createBackup();
            echo "Sauvegarde automatique créée: $file\n";
        }
        
    } catch (Exception $e) {
        echo "Erreur: " . $e->getMessage() . "\n";
    }
}
?>