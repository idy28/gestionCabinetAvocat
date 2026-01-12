<?php
/**
 * Script de configuration de l'administrateur
 * À exécuter une seule fois après l'installation
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/autoload.php';

// Générer le hash pour "admin123"
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Hash généré pour 'admin123':\n";
echo $hash . "\n\n";

// Mettre à jour la base de données
try {
    $db = Database::getInstance()->getPdo();
    
    $stmt = $db->prepare("UPDATE users SET password = ? WHERE email = 'admin@cabinet.fr'");
    $stmt->execute([$hash]);
    
    echo "✅ Mot de passe administrateur mis à jour avec succès!\n";
    echo "Vous pouvez maintenant vous connecter avec:\n";
    echo "Email: admin@cabinet.fr\n";
    echo "Mot de passe: admin123\n";
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    echo "Assurez-vous que la base de données est configurée correctement.\n";
}

