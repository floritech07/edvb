<?php
// Script d'installation automatique de la base de données
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Installation de la base de données EBVP</h1>";

try {
    // Connexion sans spécifier la base de données
    $pdo = new PDO("mysql:host=localhost", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Connexion au serveur MySQL réussie<br>";
    
    // Lecture du script SQL
    $sql = file_get_contents('config/install.sql');
    
    // Exécution des requêtes
    $queries = explode(';', $sql);
    
    foreach ($queries as $query) {
        $query = trim($query);
        if (!empty($query)) {
            $pdo->exec($query);
        }
    }
    
    echo "✅ Base de données 'ebvp_fideles' créée avec succès<br>";
    echo "✅ Table 'fideles' créée avec succès<br>";
    echo "✅ Index créés avec succès<br>";
    
    // Test de la connexion avec la nouvelle base
    $pdo_test = new PDO("mysql:host=localhost;dbname=ebvp_fideles", "root", "");
    $pdo_test->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Test de connexion à la nouvelle base réussi<br>";
    
    echo "<br><strong>Installation terminée ! Vous pouvez maintenant accéder à l'application.</strong><br>";
    echo "<a href='index.php'>Accéder à l'application</a>";
    
} catch (PDOException $e) {
    echo "❌ Erreur: " . $e->getMessage() . "<br>";
}
?>