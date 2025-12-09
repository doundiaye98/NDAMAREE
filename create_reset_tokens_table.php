<?php
/**
 * Script pour créer la table reset_tokens dans la base de données
 */
require_once 'config/config.php';

try {
    $db = Database::getInstance()->getConnection();
    
    $sql = "CREATE TABLE IF NOT EXISTS reset_tokens (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(191) NOT NULL,
        user_type ENUM('client', 'prestataire', 'admin') NOT NULL,
        token VARCHAR(64) NOT NULL,
        expires_at DATETIME NOT NULL,
        recovery_method ENUM('email', 'sms') DEFAULT 'email',
        telephone VARCHAR(20) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_email_type (email, user_type),
        INDEX idx_token (token),
        INDEX idx_expires (expires_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $db->exec($sql);
    
    echo "<h2>✅ Table reset_tokens créée avec succès !</h2>";
    echo "<p>La table a été créée dans la base de données.</p>";
    echo "<p><a href='login.php'>Retour à la connexion</a></p>";
    
} catch (PDOException $e) {
    echo "<h2>❌ Erreur</h2>";
    echo "<p>Erreur lors de la création de la table : " . $e->getMessage() . "</p>";
}
?>

