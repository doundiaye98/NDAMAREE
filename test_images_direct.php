<?php
/**
 * Test direct des images depuis la base de données
 */

require_once 'config/config.php';

$db = Database::getInstance()->getConnection();

// Récupérer tous les prestataires
$stmt = $db->query("SELECT id, nom, prenom, photo, specialite FROM prestataires ORDER BY id LIMIT 20");
$prestataires = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Images Direct - NDAAMARÉ</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 2rem;
            background: #f5f5f5;
        }
        .prestataire-test {
            background: white;
            padding: 2rem;
            margin: 1rem 0;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            display: flex;
            gap: 2rem;
            align-items: center;
        }
        .photo-container {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 4px solid #2563eb;
            overflow: hidden;
            background: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .photo-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .info {
            flex: 1;
        }
        .url-display {
            background: #f3f4f6;
            padding: 0.5rem;
            border-radius: 4px;
            font-family: monospace;
            font-size: 0.75rem;
            word-break: break-all;
            margin-top: 0.5rem;
            max-height: 100px;
            overflow-y: auto;
        }
        .status {
            padding: 0.25rem 0.75rem;
            border-radius: 4px;
            font-size: 0.875rem;
            font-weight: bold;
            display: inline-block;
            margin-top: 0.5rem;
        }
        .status-ok {
            background: #d1fae5;
            color: #065f46;
        }
        .status-error {
            background: #fee2e2;
            color: #991b1b;
        }
        .status-empty {
            background: #fef3c7;
            color: #92400e;
        }
    </style>
</head>
<body>
    <h1>🖼️ Test Direct des Images</h1>
    <p>Vérification de l'affichage des images depuis la base de données</p>
    
    <?php foreach ($prestataires as $prestataire): ?>
        <div class="prestataire-test">
            <div class="photo-container">
                <?php 
                $photoUrl = !empty($prestataire['photo']) ? getPhotoUrl($prestataire['photo']) : null;
                if ($photoUrl): 
                ?>
                    <img src="<?php echo htmlspecialchars($photoUrl); ?>" 
                         alt="<?php echo htmlspecialchars($prestataire['prenom'] . ' ' . $prestataire['nom']); ?>"
                         onload="this.parentElement.nextElementSibling.querySelector('.img-status').textContent='✅ Image chargée'; this.parentElement.nextElementSibling.querySelector('.img-status').className='status status-ok';"
                         onerror="this.parentElement.nextElementSibling.querySelector('.img-status').textContent='❌ Erreur de chargement'; this.parentElement.nextElementSibling.querySelector('.img-status').className='status status-error'; console.error('Erreur image:', '<?php echo htmlspecialchars($photoUrl); ?>');">
                <?php else: ?>
                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #2563eb, #10b981); color: white; font-size: 3rem; font-weight: bold;">
                        <?php echo strtoupper(substr($prestataire['prenom'], 0, 1) . substr($prestataire['nom'], 0, 1)); ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="info">
                <h2><?php echo htmlspecialchars($prestataire['prenom'] . ' ' . $prestataire['nom']); ?></h2>
                <p><strong>Spécialité:</strong> <?php echo htmlspecialchars($prestataire['specialite']); ?></p>
                <p><strong>ID:</strong> <?php echo $prestataire['id']; ?></p>
                
                <?php if (empty($prestataire['photo'])): ?>
                    <span class="status status-empty">⚠️ Pas de photo dans la base</span>
                <?php else: ?>
                    <span class="status img-status">Chargement...</span>
                    <div class="url-display">
                        <strong>URL complète:</strong><br>
                        <?php echo htmlspecialchars($prestataire['photo']); ?>
                    </div>
                    <div class="url-display" style="margin-top: 0.5rem;">
                        <strong>URL après getPhotoUrl():</strong><br>
                        <?php echo htmlspecialchars($photoUrl ?? 'NULL'); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
    
    <div style="background: white; padding: 2rem; margin-top: 2rem; border-radius: 8px;">
        <h2>Actions</h2>
        <p>
            <a href="add_professional_senegal_images.php" style="display: inline-block; padding: 1rem 2rem; background: #2563eb; color: white; text-decoration: none; border-radius: 4px; margin: 0.5rem;">
                Ajouter les images professionnelles
            </a>
            <a href="diagnostic_images.php" style="display: inline-block; padding: 1rem 2rem; background: #10b981; color: white; text-decoration: none; border-radius: 4px; margin: 0.5rem;">
                Diagnostic complet
            </a>
            <a href="services.php" style="display: inline-block; padding: 1rem 2rem; background: #6b7280; color: white; text-decoration: none; border-radius: 4px; margin: 0.5rem;">
                Voir les services
            </a>
        </p>
    </div>
</body>
</html>

