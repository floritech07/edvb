<?php
require_once 'models/Fidele.php';

class AdminController {
    private $fideleModel;
    private $admin_password = 'ebvp2024'; // À changer en production

    public function __construct() {
        $this->fideleModel = new Fidele();
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($_POST['password'] === $this->admin_password) {
                $_SESSION['admin_logged'] = true;
                header('Location: ?page=admin&action=dashboard');
                exit;
            } else {
                $error = "Mot de passe incorrect";
            }
        }
        include 'views/admin/login.php';
    }

    public function dashboard() {
        $this->checkAuth();
        
        $date = $_GET['date'] ?? date('Y-m-d');
        $presences = $this->fideleModel->getPresencesParDate($date);
        $stats = $this->fideleModel->getStatistiques($date, $date);
        
        include 'views/admin/dashboard.php';
    }

    public function export() {
        $this->checkAuth();
        
        $date = $_GET['date'] ?? date('Y-m-d');
        $format = $_GET['format'] ?? 'csv';
        $presences = $this->fideleModel->getPresencesParDate($date);
        
        if ($format === 'csv') {
            $this->exportCSV($presences, $date);
        } else {
            $this->exportExcel($presences, $date);
        }
    }

    private function checkAuth() {
        if (!isset($_SESSION['admin_logged']) || !$_SESSION['admin_logged']) {
            header('Location: ?page=admin&action=login');
            exit;
        }
    }

    private function exportCSV($data, $date) {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="presences_' . $date . '.csv"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Nom', 'Prénoms', 'Téléphone', 'Email', 'Sexe', 'Profession', 'Résidence', 'Statut', 'District', 'Heure Arrivée', 'Heure Sortie', 'Durée']);
        
        foreach ($data as $row) {
            fputcsv($output, [
                $row['nom'], $row['prenoms'], $row['telephone'], $row['email'],
                $row['sexe'], $row['profession'], $row['lieu_residence'], $row['statut'],
                $row['district'], $row['heure_arrivee'], $row['heure_sortie'], $row['duree_presence']
            ]);
        }
        fclose($output);
    }

    public function logout() {
        session_destroy();
        header('Location: ?page=home');
        exit;
    }
}
?>