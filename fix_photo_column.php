<?php
/**
 * Script pour corriger la taille des colonnes photo
 * Les URLs d'images peuvent être très longues
 */

require_once 'config/config.php';

$db = Database::getInstance()->getConnection();

$success = [];
$errors = [];

// Note: ALTER TABLE est auto-committé dans MySQL, donc pas besoin de transaction
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Vérifier d'abord l'état actuel
        $stmt = $db->query("SHOW COLUMNS FROM clients LIKE 'photo'");
        $clientPhotoBefore = $stmt->fetch();
        
        $stmt = $db->query("SHOW COLUMNS FROM prestataires LIKE 'photo'");
        $prestatairePhotoBefore = $stmt->fetch();
        
        // Modifier la colonne photo dans la table clients
        $db->exec("ALTER TABLE clients MODIFY COLUMN photo TEXT");
        $success[] = "Colonne 'photo' de la table 'clients' modifiée avec succès (TEXT)";
        
        // Modifier la colonne photo dans la table prestataires
        $db->exec("ALTER TABLE prestataires MODIFY COLUMN photo TEXT");
        $success[] = "Colonne 'photo' de la table 'prestataires' modifiée avec succès (TEXT)";
        
        // Vérifier les modifications
        $stmt = $db->query("SHOW COLUMNS FROM clients LIKE 'photo'");
        $clientPhoto = $stmt->fetch();
        
        $stmt = $db->query("SHOW COLUMNS FROM prestataires LIKE 'photo'");
        $prestatairePhoto = $stmt->fetch();
        
        $success[] = "Type de colonne clients.photo: " . $clientPhoto['Type'] . " (était: " . $clientPhotoBefore['Type'] . ")";
        $success[] = "Type de colonne prestataires.photo: " . $prestatairePhoto['Type'] . " (était: " . $prestatairePhotoBefore['Type'] . ")";
        
    } catch (PDOException $e) {
        $errors[] = "Erreur: " . $e->getMessage();
        $errors[] = "Code d'erreur: " . $e->getCode();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Correction colonnes photo - NDAAMARÉ</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            padding: 3rem;
            border-radius: 1rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
        }
        
        h1 {
            color: #2563eb;
            margin-bottom: 1rem;
            font-size: 2rem;
        }
        
        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            border-left: 4px solid #10b981;
        }
        
        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            border-left: 4px solid #ef4444;
        }
        
        .success-item {
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 0.5rem;
            font-weight: 600;
            margin-top: 1rem;
        }
        
        .btn:hover {
            background: #1e40af;
        }
        
        .info {
            background: #dbeafe;
            color: #1e40af;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-top: 1rem;
            border-left: 4px solid #3b82f6;
        }
        
        .code {
            background: #f3f4f6;
            padding: 0.5rem;
            border-radius: 0.25rem;
            font-family: monospace;
            font-size: 0.875rem;
            margin: 0.5rem 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Correction des colonnes photo</h1>
        
        <?php if (!empty($errors)): ?>
            <div class="error">
                <h3>Erreurs :</h3>
                <?php foreach ($errors as $error): ?>
                    <div><?php echo htmlspecialchars($error); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="success">
                <h3>✅ Succès :</h3>
                <?php foreach ($success as $msg): ?>
                    <div class="success-item"><?php echo htmlspecialchars($msg); ?></div>
                <?php endforeach; ?>
            </div>
            
            <div class="info">
                <strong>Problème résolu !</strong><br>
                Les colonnes 'photo' ont été modifiées de <code class="code">VARCHAR(255)</code> à <code class="code">TEXT</code>.<br>
                Vous pouvez maintenant stocker des URLs très longues (jusqu'à 65,535 caractères).
            </div>
            
            <a href="add_professional_senegal_images.php" class="btn">Ajouter les images maintenant</a>
            <a href="index.php" class="btn" style="background: #10b981; margin-left: 0.5rem;">Retour à l'accueil</a>
        <?php else: ?>
            <?php
            // Afficher l'état actuel des colonnes
            try {
                $stmt = $db->query("SHOW COLUMNS FROM clients LIKE 'photo'");
                $clientPhoto = $stmt->fetch();
                
                $stmt = $db->query("SHOW COLUMNS FROM prestataires LIKE 'photo'");
                $prestatairePhoto = $stmt->fetch();
                
                $needsFix = false;
                if (strpos(strtolower($clientPhoto['Type']), 'varchar') !== false || 
                    strpos(strtolower($prestatairePhoto['Type']), 'varchar') !== false) {
                    $needsFix = true;
                }
            } catch (PDOException $e) {
                $errors[] = "Erreur lors de la vérification: " . $e->getMessage();
            }
            ?>
            
            <p>Ce script va corriger la taille des colonnes 'photo' dans la base de données.</p>
            
            <?php if (isset($clientPhoto) && isset($prestatairePhoto)): ?>
                <div class="info">
                    <strong>État actuel :</strong><br>
                    <code class="code">clients.photo</code>: <?php echo htmlspecialchars($clientPhoto['Type']); ?><br>
                    <code class="code">prestataires.photo</code>: <?php echo htmlspecialchars($prestatairePhoto['Type']); ?><br><br>
                    
                    <?php if ($needsFix): ?>
                        <strong style="color: #dc2626;">⚠️ Correction nécessaire</strong><br>
                        Les colonnes sont trop petites pour les URLs longues d'images professionnelles.<br><br>
                        <strong>Solution :</strong><br>
                        Modification en <code class="code">TEXT</code> pour permettre des URLs jusqu'à 65,535 caractères.
                    <?php else: ?>
                        <strong style="color: #10b981;">✅ Les colonnes sont déjà en TEXT</strong><br>
                        Aucune modification nécessaire.
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <button type="submit" class="btn" <?php echo (isset($needsFix) && !$needsFix) ? 'disabled style="opacity: 0.5;"' : ''; ?>>
                    <?php echo (isset($needsFix) && !$needsFix) ? 'Déjà corrigé' : 'Corriger les colonnes'; ?>
                </button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>

