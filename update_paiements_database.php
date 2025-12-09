<?php
/**
 * Script pour mettre à jour la table paiements avec les méthodes sénégalaises
 * Exécutez ce script une seule fois pour mettre à jour votre base de données
 */

require_once 'config/database.php';

try {
    $db = Database::getInstance()->getConnection();
    
    echo "Mise à jour de la table paiements...\n";
    
    // Lire le fichier SQL
    $sql = file_get_contents('database/update_paiements_senegal.sql');
    
    // Exécuter les requêtes
    $db->exec($sql);
    
    echo "✅ Table paiements mise à jour avec succès !\n";
    echo "Les méthodes de paiement suivantes sont maintenant disponibles :\n";
    echo "- Espèces\n";
    echo "- Orange Money\n";
    echo "- Free Money\n";
    echo "- Wave\n";
    echo "- Carte Bancaire\n";
    
} catch (PDOException $e) {
    echo "❌ Erreur : " . $e->getMessage() . "\n";
    echo "Code d'erreur : " . $e->getCode() . "\n";
}

