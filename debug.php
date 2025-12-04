<?php
// Script de débogage pour identifier les problèmes
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Test de débogage EBVP</h1>";

// Test 1: Vérification PHP
echo "<h2>1. Version PHP</h2>";
echo "Version PHP: " . phpversion() . "<br>";

// Test 2: Extensions requises
echo "<h2>2. Extensions PHP</h2>";
$extensions = ['pdo', 'pdo_mysql', 'mysqli'];
foreach ($extensions as $ext) {
    echo "Extension $ext: " . (extension_loaded($ext) ? "✅ Installée" : "❌ Manquante") . "<br>";
}

// Test 3: Connexion à la base de données
echo "<h2>3. Test de connexion à la base de données</h2>";
try {
    $host = 'localhost';
    $db_name = 'ebvp_fideles';
    $username = 'root';
    $password = '';
    
    $pdo = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Connexion à la base de données réussie<br>";
    
    // Test de la table
    $stmt = $pdo->query("SHOW TABLES LIKE 'fideles'");
    if ($stmt->rowCount() > 0) {
        echo "✅ Table 'fideles' existe<br>";
    } else {
        echo "❌ Table 'fideles' n'existe pas<br>";
    }
    
} catch (PDOException $e) {
    echo "❌ Erreur de connexion: " . $e->getMessage() . "<br>";
}

// Test 4: Vérification des fichiers
echo "<h2>4. Vérification des fichiers</h2>";
$files = [
    'config/database.php',
    'models/Fidele.php',
    'controllers/HomeController.php',
    'controllers/AdminController.php',
    'views/layouts/main.php'
];

foreach ($files as $file) {
    echo "Fichier $file: " . (file_exists($file) ? "✅ Existe" : "❌ Manquant") . "<br>";
}

// Test 5: Test d'inclusion des classes
echo "<h2>5. Test d'inclusion des classes</h2>";
try {
    require_once 'config/database.php';
    echo "✅ Database.php inclus<br>";
    
    require_once 'models/Fidele.php';
    echo "✅ Fidele.php inclus<br>";
    
    $fidele = new Fidele();
    echo "✅ Classe Fidele instanciée<br>";
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "<br>";
}

echo "<h2>6. Informations serveur</h2>";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "Script Name: " . $_SERVER['SCRIPT_NAME'] . "<br>";
echo "Current Directory: " . getcwd() . "<br>";
?>