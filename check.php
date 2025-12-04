<?php
// Vérification rapide du système
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "PHP fonctionne correctement !<br>";
echo "Version PHP: " . phpversion() . "<br>";

// Test de connexion MySQL
try {
    $pdo = new PDO("mysql:host=localhost", "root", "");
    echo "Connexion MySQL: OK<br>";
    
    // Vérifier si la base existe
    $stmt = $pdo->query("SHOW DATABASES LIKE 'ebvp_fideles'");
    if ($stmt->rowCount() > 0) {
        echo "Base de données ebvp_fideles: Existe<br>";
    } else {
        echo "Base de données ebvp_fideles: N'existe pas<br>";
        echo "<a href='install_db.php'>Installer la base de données</a><br>";
    }
} catch (Exception $e) {
    echo "Erreur MySQL: " . $e->getMessage() . "<br>";
}

echo "<br><a href='debug.php'>Test complet</a><br>";
echo "<a href='index.php'>Accéder à l'application</a>";
?>