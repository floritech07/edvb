<?php
require_once 'config/database.php';

class Fidele {
    private $conn;
    private $table_name = "fideles";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function enregistrerEntree($data) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (nom, prenoms, telephone, email, sexe, profession, lieu_residence, statut, district, autres_infos, heure_arrivee) 
                  VALUES (:nom, :prenoms, :telephone, :email, :sexe, :profession, :lieu_residence, :statut, :district, :autres_infos, NOW())";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":nom", $data['nom']);
        $stmt->bindParam(":prenoms", $data['prenoms']);
        $stmt->bindParam(":telephone", $data['telephone']);
        $stmt->bindParam(":email", $data['email']);
        $stmt->bindParam(":sexe", $data['sexe']);
        $stmt->bindParam(":profession", $data['profession']);
        $stmt->bindParam(":lieu_residence", $data['lieu_residence']);
        $stmt->bindParam(":statut", $data['statut']);
        $stmt->bindParam(":district", $data['district']);
        $stmt->bindParam(":autres_infos", $data['autres_infos']);
        
        return $stmt->execute();
    }

    public function rechercherFideleAujourdhui($nom, $prenoms) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE nom = :nom AND prenoms = :prenoms 
                  AND DATE(heure_arrivee) = CURDATE() 
                  AND heure_sortie IS NULL 
                  ORDER BY heure_arrivee DESC LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nom", $nom);
        $stmt->bindParam(":prenoms", $prenoms);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function enregistrerSortie($id) {
        $query = "UPDATE " . $this->table_name . " 
                  SET heure_sortie = NOW() 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        
        return $stmt->execute();
    }

    public function getPresencesParDate($date = null) {
        if (!$date) $date = date('Y-m-d');
        
        $query = "SELECT *, 
                  TIMEDIFF(COALESCE(heure_sortie, NOW()), heure_arrivee) as duree_presence
                  FROM " . $this->table_name . " 
                  WHERE DATE(heure_arrivee) = :date 
                  ORDER BY heure_arrivee DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":date", $date);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStatistiques($date_debut = null, $date_fin = null) {
        if (!$date_debut) $date_debut = date('Y-m-d');
        if (!$date_fin) $date_fin = date('Y-m-d');
        
        $query = "SELECT 
                    COUNT(*) as total_entrees,
                    COUNT(heure_sortie) as total_sorties,
                    COUNT(CASE WHEN statut = 'Membre de l\'église' THEN 1 END) as membres,
                    COUNT(CASE WHEN statut = 'Invité' THEN 1 END) as invites,
                    COUNT(CASE WHEN sexe = 'Homme' THEN 1 END) as hommes,
                    COUNT(CASE WHEN sexe = 'Femme' THEN 1 END) as femmes
                  FROM " . $this->table_name . " 
                  WHERE DATE(heure_arrivee) BETWEEN :date_debut AND :date_fin";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":date_debut", $date_debut);
        $stmt->bindParam(":date_fin", $date_fin);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>