<?php
require_once 'models/Fidele.php';

class HomeController {
    private $fideleModel;

    public function __construct() {
        $this->fideleModel = new Fidele();
    }

    public function index() {
        include 'views/home/index.php';
    }

    public function entree() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nom' => trim($_POST['nom']),
                'prenoms' => trim($_POST['prenoms']),
                'telephone' => trim($_POST['telephone']),
                'email' => trim($_POST['email']) ?: null,
                'sexe' => $_POST['sexe'],
                'profession' => trim($_POST['profession']),
                'lieu_residence' => trim($_POST['lieu_residence']),
                'statut' => $_POST['statut'],
                'district' => ($_POST['statut'] === 'Membre de l\'église') ? $_POST['district'] : null,
                'autres_infos' => trim($_POST['autres_infos']) ?: null
            ];

            if ($this->fideleModel->enregistrerEntree($data)) {
                $message = "Bienvenue " . $data['prenoms'] . " ! Votre entrée a été enregistrée à " . date('H:i') . ".";
                $success = true;
            } else {
                $message = "Erreur lors de l'enregistrement. Veuillez réessayer.";
                $success = false;
            }
            
            include 'views/home/message.php';
        } else {
            include 'views/home/entree.php';
        }
    }

    public function sortie() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom']);
            $prenoms = trim($_POST['prenoms']);
            
            $fidele = $this->fideleModel->rechercherFideleAujourdhui($nom, $prenoms);
            
            if ($fidele) {
                if ($this->fideleModel->enregistrerSortie($fidele['id'])) {
                    $heure_arrivee = date('H:i', strtotime($fidele['heure_arrivee']));
                    $heure_sortie = date('H:i');
                    
                    $arrivee_timestamp = strtotime($fidele['heure_arrivee']);
                    $sortie_timestamp = time();
                    $duree_minutes = round(($sortie_timestamp - $arrivee_timestamp) / 60);
                    
                    $heures = floor($duree_minutes / 60);
                    $minutes = $duree_minutes % 60;
                    $duree_formatee = $heures > 0 ? "{$heures}h {$minutes}min" : "{$minutes}min";
                    
                    $message = "Bonjour {$prenoms}, vous êtes entré(e) à {$heure_arrivee} et vous partez maintenant à {$heure_sortie}. Vous avez passé {$duree_formatee} dans la maison du Seigneur. Merci d'être venu(e), et que ce moment vous soit profitable.";
                    $success = true;
                } else {
                    $message = "Erreur lors de l'enregistrement de la sortie.";
                    $success = false;
                }
            } else {
                $message = "Aucun enregistrement trouvé pour aujourd'hui. Vérifiez le nom et les prénoms.";
                $success = false;
            }
            
            include 'views/home/message.php';
        } else {
            include 'views/home/sortie.php';
        }
    }
}
?>