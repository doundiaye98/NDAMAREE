<?php
/**
 * Script pour mettre à jour la table reset_tokens avec les nouvelles colonnes
 */
require_once 'config/config.php';

try {
    $db = Database::getInstance()->getConnection();
    
    // Vérifier si la table existe
    $checkTable = $db->query("SHOW TABLES LIKE 'reset_tokens'");
    if ($checkTable->rowCount() == 0) {
        echo "<h2>⚠️ La table reset_tokens n'existe pas</h2>";
        echo "<p>Veuillez d'abord exécuter <a href='create_reset_tokens_table.php'>create_reset_tokens_table.php</a></p>";
        exit;
    }
    
    // Vérifier si les colonnes existent déjà
    $columns = $db->query("SHOW COLUMNS FROM reset_tokens")->fetchAll(PDO::FETCH_COLUMN);
    
    $alterations = [];
    
    if (!in_array('recovery_method', $columns)) {
        $alterations[] = "ADD COLUMN recovery_method ENUM('email', 'sms') DEFAULT 'email' AFTER expires_at";
    }
    
    if (!in_array('telephone', $columns)) {
        $alterations[] = "ADD COLUMN telephone VARCHAR(20) NULL AFTER recovery_method";
    }
    
    if (empty($alterations)) {
        echo "<h2>✅ La table est déjà à jour !</h2>";
        echo "<p>Toutes les colonnes nécessaires existent déjà.</p>";
    } else {
        $sql = "ALTER TABLE reset_tokens " . implode(", ", $alterations);
        $db->exec($sql);
        
        echo "<h2>✅ Table reset_tokens mise à jour avec succès !</h2>";
        echo "<p>Les colonnes suivantes ont été ajoutées :</p>";
        echo "<ul>";
        foreach ($alterations as $alter) {
            echo "<li>" . htmlspecialchars($alter) . "</li>";
        }
        echo "</ul>";
    }
    
    echo "<p><a href='login.php'>Retour à la connexion</a></p>";
    
} catch (PDOException $e) {
    echo "<h2>❌ Erreur</h2>";
    echo "<p>Erreur lors de la mise à jour de la table : " . $e->getMessage() . "</p>";
}
?>

