<?php
/**
 * Script de test du projet
 */

echo "🔍 Test du projet Gestion Cabinet Avocat\n";
echo "=====================================\n\n";

$errors = [];
$warnings = [];

// 1. Vérifier les dossiers nécessaires
echo "1. Vérification des dossiers...\n";
$requiredDirs = ['config', 'core', 'models', 'controllers', 'views', 'helpers', 'uploads', 'logs'];
foreach ($requiredDirs as $dir) {
    if (is_dir($dir)) {
        echo "   ✅ $dir/\n";
    } else {
        $errors[] = "Dossier manquant: $dir/";
        echo "   ❌ $dir/ (MANQUANT)\n";
    }
}

// 2. Vérifier les fichiers essentiels
echo "\n2. Vérification des fichiers essentiels...\n";
$requiredFiles = [
    'config/config.php',
    'config/database.php',
    'config/autoload.php',
    'core/Database.php',
    'core/Auth.php',
    'core/Session.php',
    'core/Logger.php',
    'core/Router.php',
    'index.php'
];

foreach ($requiredFiles as $file) {
    if (file_exists($file)) {
        echo "   ✅ $file\n";
    } else {
        $errors[] = "Fichier manquant: $file";
        echo "   ❌ $file (MANQUANT)\n";
    }
}

// 3. Vérifier les contrôleurs
echo "\n3. Vérification des contrôleurs...\n";
$controllers = [
    'controllers/ClientsController.php',
    'controllers/DossiersController.php',
    'controllers/AudiencesController.php',
    'controllers/FacturesController.php',
    'controllers/DocumentsController.php',
    'controllers/UsersController.php',
    'controllers/LogsController.php',
    'controllers/DownloadController.php'
];

foreach ($controllers as $controller) {
    if (file_exists($controller)) {
        echo "   ✅ $controller\n";
    } else {
        $errors[] = "Contrôleur manquant: $controller";
        echo "   ❌ $controller (MANQUANT)\n";
    }
}

// 4. Vérifier les contrôleurs de routage
echo "\n4. Vérification des contrôleurs de routage...\n";
$routingControllers = [
    'controllers/DashboardController.php',
    'controllers/AuthController.php'
];
foreach ($routingControllers as $controller) {
    if (file_exists($controller)) {
        echo "   ✅ $controller\n";
    } else {
        $errors[] = "Contrôleur manquant: $controller";
        echo "   ❌ $controller (MANQUANT)\n";
    }
}

// 5. Vérifier les modèles
echo "\n5. Vérification des modèles...\n";
$models = [
    'models/UserModel.php',
    'models/ClientModel.php',
    'models/DossierModel.php',
    'models/AudienceModel.php',
    'models/DocumentModel.php',
    'models/FactureModel.php',
    'models/PaiementModel.php'
];

foreach ($models as $model) {
    if (file_exists($model)) {
        echo "   ✅ $model\n";
    } else {
        $errors[] = "Modèle manquant: $model";
        echo "   ❌ $model (MANQUANT)\n";
    }
}

// 6. Vérifier la configuration de la base de données
echo "\n6. Vérification de la configuration...\n";
if (file_exists('config/database.php')) {
    $dbConfig = require 'config/database.php';
    if (isset($dbConfig['host']) && isset($dbConfig['dbname'])) {
        echo "   ✅ Configuration DB présente\n";
        echo "      Host: {$dbConfig['host']}\n";
        echo "      Database: {$dbConfig['dbname']}\n";
    } else {
        $warnings[] = "Configuration DB incomplète";
        echo "   ⚠️  Configuration DB incomplète\n";
    }
}

// 7. Vérifier les permissions des dossiers
echo "\n7. Vérification des permissions...\n";
if (is_writable('uploads')) {
    echo "   ✅ uploads/ (écriture autorisée)\n";
} else {
    $warnings[] = "Le dossier uploads/ n'est pas accessible en écriture";
    echo "   ⚠️  uploads/ (écriture non autorisée)\n";
}

if (is_writable('logs')) {
    echo "   ✅ logs/ (écriture autorisée)\n";
} else {
    $warnings[] = "Le dossier logs/ n'est pas accessible en écriture";
    echo "   ⚠️  logs/ (écriture non autorisée)\n";
}

// Résumé
echo "\n" . str_repeat("=", 50) . "\n";
echo "📊 RÉSUMÉ\n";
echo str_repeat("=", 50) . "\n";

if (empty($errors) && empty($warnings)) {
    echo "✅ Tous les tests sont passés avec succès !\n";
    echo "\n🚀 Le projet est prêt à être utilisé.\n";
    echo "\n📝 Prochaines étapes :\n";
    echo "   1. Importer la base de données : database/schema.sql\n";
    echo "   2. Configurer config/database.php avec vos identifiants\n";
    echo "   3. Exécuter : php setup_admin.php\n";
    echo "   4. Accéder à : http://localhost/gestionCabinetAvocat\n";
    exit(0);
} else {
    if (!empty($errors)) {
        echo "❌ ERREURS (" . count($errors) . "):\n";
        foreach ($errors as $error) {
            echo "   - $error\n";
        }
    }
    if (!empty($warnings)) {
        echo "\n⚠️  AVERTISSEMENTS (" . count($warnings) . "):\n";
        foreach ($warnings as $warning) {
            echo "   - $warning\n";
        }
    }
    exit(1);
}

