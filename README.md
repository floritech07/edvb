# Application EBVP - Gestion des Entrées & Sorties des Fidèles

## Description
Application web PHP native pour enregistrer les heures d'entrée et de sortie des fidèles de l'Église Baptiste Vie Profonde (EBVP). Conçue pour être installée sur des tablettes tactiles à l'entrée de l'église.

## Fonctionnalités
- ✅ Interface tactile adaptée aux tablettes
- ✅ Enregistrement des entrées avec informations complètes
- ✅ Enregistrement des sorties avec calcul automatique de la durée
- ✅ Interface administrateur protégée
- ✅ Export CSV des présences
- ✅ Statistiques en temps réel
- ✅ Design respectant les couleurs du logo EBVP

## Prérequis
- PHP 8.0 ou supérieur
- MySQL 5.7 ou supérieur
- Serveur web Apache
- Extension PHP PDO MySQL

## Installation

### 1. Configuration de la base de données
```sql
-- Exécuter le script config/install.sql
mysql -u root -p < config/install.sql
```

### 2. Configuration de la connexion
Modifier les paramètres dans `config/database.php` :
```php
private $host = 'localhost';
private $db_name = 'ebvp_fideles';
private $username = 'root';
private $password = '';
```

### 3. Configuration du serveur web
- Placer les fichiers dans le répertoire web (ex: `/var/www/html/ebvp/`)
- S'assurer que le module `mod_rewrite` est activé
- Vérifier les permissions d'écriture si nécessaire

### 4. Accès à l'application
- URL principale : `http://votre-serveur/ebvp/`
- Administration : `http://votre-serveur/ebvp/?page=admin`
- Mot de passe admin par défaut : `ebvp2024`

## Structure du projet
```
EBDLVP/
├── config/
│   ├── database.php      # Configuration BDD
│   └── install.sql       # Script d'installation
├── controllers/
│   ├── HomeController.php    # Contrôleur principal
│   └── AdminController.php   # Contrôleur admin
├── models/
│   └── Fidele.php       # Modèle de données
├── views/
│   ├── layouts/
│   │   └── main.php     # Layout principal
│   ├── home/
│   │   ├── index.php    # Page d'accueil
│   │   ├── entree.php   # Formulaire d'entrée
│   │   ├── sortie.php   # Formulaire de sortie
│   │   └── message.php  # Page de confirmation
│   └── admin/
│       ├── login.php    # Connexion admin
│       └── dashboard.php # Tableau de bord
├── assets/
│   └── css/
│       └── style.css    # Styles personnalisés
├── index.php           # Point d'entrée
├── .htaccess          # Configuration Apache
└── README.md          # Documentation
```

## Utilisation

### Pour les fidèles
1. **Entrée** : Cliquer sur "ENTRÉE" et remplir le formulaire
2. **Sortie** : Cliquer sur "SORTIE" et saisir nom + prénoms

### Pour les administrateurs
1. Accéder à l'administration avec le mot de passe
2. Consulter les statistiques du jour
3. Filtrer par date
4. Exporter les données en CSV

## Sécurité
- Mot de passe administrateur (à changer en production)
- Protection contre les injections SQL (PDO)
- Validation des données côté serveur
- Headers de sécurité configurés

## Personnalisation

### Couleurs du logo
Les couleurs sont définies dans `assets/css/style.css` :
- Bleu principal : `#0A2A66`
- Rouge secondaire : `#C00000`
- Blanc : `#FFFFFF`
- Bleu dégradé : `#4FA3FF`

### Districts
Modifier la liste dans `views/home/entree.php` :
```html
<option value="District A">District A</option>
<option value="District B">District B</option>
<!-- Ajouter d'autres districts -->
```

## Support
Pour toute question ou problème, contacter l'équipe technique de l'EBVP.

## Version
Version 1.0 - Décembre 2024