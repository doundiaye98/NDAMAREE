<?php
/**
 * Script d'insertion de données de test NDAAMARÉ
 * Exécutez ce fichier pour insérer des données de démonstration
 */

require_once 'config/config.php';

$errors = [];
$success = [];

// Vérifier si les données sont déjà insérées
$db = Database::getInstance()->getConnection();
$stmt = $db->query("SELECT COUNT(*) as count FROM clients");
$clientCount = $stmt->fetch()['count'];

if ($clientCount > 5) {
    $alreadyInserted = true;
} else {
    $alreadyInserted = false;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm'])) {
    try {
        // Lire le fichier SQL
        $sql = file_get_contents('database/insert_data.sql');
        
        // Supprimer les commentaires et diviser en requêtes
        $sql = preg_replace('/--.*$/m', '', $sql);
        $queries = array_filter(array_map('trim', explode(';', $sql)));
        
        $db->beginTransaction();
        
        foreach ($queries as $query) {
            if (!empty($query)) {
                $db->exec($query);
            }
        }
        
        $db->commit();
        
        $success[] = "Données insérées avec succès !";
        $success[] = "5 clients créés";
        $success[] = "20 prestataires créés (18 certifiés, 2 en attente)";
        $success[] = "Liaisons prestataires-catégories créées";
        $success[] = "14 demandes de service créées";
        $success[] = "10 abonnements actifs créés";
        $success[] = "4 mises en avant créées";
        $success[] = "Disponibilités créées";
        
    } catch (PDOException $e) {
        $db->rollBack();
        $errors[] = "Erreur : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insertion de données - NDAAMARÉ</title>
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
        
        .install-box {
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
        
        .warning {
            background: #fef3c7;
            color: #92400e;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            border-left: 4px solid #f59e0b;
        }
        
        .success-item, .error-item {
            margin-bottom: 0.5rem;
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
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        
        .btn:hover {
            background: #1e40af;
        }
        
        .btn-danger {
            background: #ef4444;
        }
        
        .btn-danger:hover {
            background: #dc2626;
        }
        
        .info {
            background: #dbeafe;
            color: #1e40af;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-top: 1rem;
            border-left: 4px solid #3b82f6;
        }
        
        .data-list {
            list-style: none;
            margin: 1rem 0;
        }
        
        .data-list li {
            padding: 0.5rem;
            background: #f3f4f6;
            margin-bottom: 0.5rem;
            border-radius: 0.25rem;
        }
        
        .data-list li:before {
            content: "✓ ";
            color: #10b981;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="install-box">
        <h1><i class="fas fa-database"></i> Insertion de données</h1>
        
        <?php if ($alreadyInserted && !isset($_POST['confirm'])): ?>
            <div class="warning">
                <strong>Attention :</strong> Des données existent déjà dans la base de données.
                L'insertion peut créer des doublons ou des erreurs.
            </div>
        <?php endif; ?>
        
        <?php if (!empty($errors)): ?>
            <div class="error">
                <h3>Erreurs :</h3>
                <?php foreach ($errors as $error): ?>
                    <div class="error-item"><?php echo htmlspecialchars($error); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="success">
                <h3>Succès :</h3>
                <?php foreach ($success as $msg): ?>
                    <div class="success-item"><?php echo htmlspecialchars($msg); ?></div>
                <?php endforeach; ?>
            </div>
            
            <div class="info">
                <strong>Données insérées :</strong>
                <ul class="data-list">
                    <li>5 clients de test</li>
                    <li>20 prestataires (18 certifiés, 2 en attente)</li>
                    <li>Liaisons prestataires-catégories</li>
                    <li>14 demandes de service avec différents statuts</li>
                    <li>10 abonnements actifs</li>
                    <li>4 mises en avant</li>
                    <li>Disponibilités pour les prestataires</li>
                </ul>
            </div>
            
            <a href="index.php" class="btn">Accéder à l'application</a>
        <?php else: ?>
            <p>Ce script va insérer des données de test dans votre base de données :</p>
            
            <ul class="data-list">
                <li>5 clients de test</li>
                <li>20 prestataires (18 certifiés avec notes et avis, 2 en attente)</li>
                <li>Liaisons prestataires-catégories</li>
                <li>14 demandes de service (terminées, en cours, en attente)</li>
                <li>10 abonnements actifs</li>
                <li>4 mises en avant</li>
                <li>Disponibilités pour les prestataires</li>
            </ul>
            
            <div class="info">
                <strong>Note :</strong> Tous les mots de passe des comptes de test sont : <strong>password</strong>
            </div>
            
            <form method="POST">
                <button type="submit" name="confirm" class="btn" onclick="return confirm('Êtes-vous sûr de vouloir insérer ces données ?');">
                    Insérer les données
                </button>
                <a href="index.php" class="btn" style="background: #6b7280; margin-left: 1rem;">Annuler</a>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>

