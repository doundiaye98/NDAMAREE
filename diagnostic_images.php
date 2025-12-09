<?php
/**
 * Script de diagnostic pour les images
 */

require_once 'config/config.php';

$db = Database::getInstance()->getConnection();

// Vérifier les prestataires
$stmt = $db->query("SELECT id, nom, prenom, photo, specialite FROM prestataires LIMIT 5");
$prestataires = $stmt->fetchAll();

// Tester la fonction getPhotoUrl
function testGetPhotoUrl($photo) {
    if (empty($photo)) {
        return 'VIDE';
    }
    
    if (filter_var($photo, FILTER_VALIDATE_URL)) {
        return 'URL VALIDE: ' . substr($photo, 0, 100) . '...';
    }
    
    return 'CHEMIN LOCAL: ' . $photo;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnostic Images - NDAAMARÉ</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 2rem;
            background: #f5f5f5;
        }
        .test-box {
            background: white;
            padding: 2rem;
            margin: 1rem 0;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .image-test {
            display: inline-block;
            margin: 1rem;
            padding: 1rem;
            background: #f9f9f9;
            border-radius: 8px;
            text-align: center;
        }
        .image-test img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 3px solid #2563eb;
            display: block;
            margin: 0 auto 0.5rem;
        }
        .error {
            color: red;
            font-weight: bold;
        }
        .success {
            color: green;
            font-weight: bold;
        }
        pre {
            background: #f0f0f0;
            padding: 1rem;
            border-radius: 4px;
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <h1>🔍 Diagnostic des Images</h1>
    
    <div class="test-box">
        <h2>Test de la fonction getPhotoUrl()</h2>
        <?php
        $testUrls = [
            'https://api.dicebear.com/7.x/avataaars/png?seed=test',
            'https://api.dicebear.com/7.x/avataaars/svg?seed=test',
            'uploads/photo.jpg',
            null,
            ''
        ];
        
        foreach ($testUrls as $testUrl) {
            echo '<p><strong>Input:</strong> ' . ($testUrl ?? 'NULL') . '</p>';
            echo '<p><strong>Output:</strong> ' . (getPhotoUrl($testUrl) ?? 'NULL') . '</p>';
            echo '<hr>';
        }
        ?>
    </div>
    
    <div class="test-box">
        <h2>Prestataires dans la base de données</h2>
        <table border="1" cellpadding="10" style="width: 100%; border-collapse: collapse;">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Photo (premiers 100 caractères)</th>
                <th>Type</th>
                <th>Test Affichage</th>
            </tr>
            <?php foreach ($prestataires as $p): ?>
                <tr>
                    <td><?php echo $p['id']; ?></td>
                    <td><?php echo htmlspecialchars($p['prenom'] . ' ' . $p['nom']); ?></td>
                    <td>
                        <pre style="font-size: 0.8rem; max-width: 300px; overflow: hidden; text-overflow: ellipsis;">
<?php echo htmlspecialchars(substr($p['photo'] ?? 'NULL', 0, 100)); ?>
                        </pre>
                    </td>
                    <td>
                        <?php 
                        if (empty($p['photo'])) {
                            echo '<span class="error">VIDE</span>';
                        } elseif (filter_var($p['photo'], FILTER_VALIDATE_URL)) {
                            echo '<span class="success">URL</span>';
                        } else {
                            echo '<span>LOCAL</span>';
                        }
                        ?>
                    </td>
                    <td>
                        <?php if (!empty($p['photo'])): ?>
                            <div class="image-test">
                                <img src="<?php echo getPhotoUrl($p['photo']); ?>" 
                                     alt="Test"
                                     onerror="this.parentElement.innerHTML='<span class=\'error\'>ERREUR</span>'"
                                     onload="this.parentElement.querySelector('.status').textContent='OK'">
                                <span class="status">Chargement...</span>
                            </div>
                        <?php else: ?>
                            <span class="error">Pas de photo</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
    
    <div class="test-box">
        <h2>Test direct d'une image DiceBear</h2>
        <p>Test avec une URL DiceBear PNG :</p>
        <div class="image-test">
            <img src="https://api.dicebear.com/7.x/avataaars/png?seed=test&size=400&backgroundColor=2563eb&skinColor=edb98a" 
                 alt="Test DiceBear"
                 onerror="this.parentElement.innerHTML='<span class=\'error\'>ERREUR: Image DiceBear ne charge pas</span>'"
                 onload="this.parentElement.querySelector('.status').textContent='✅ OK - DiceBear fonctionne'">
            <span class="status">Chargement...</span>
        </div>
        
        <p>Test avec une URL DiceBear SVG :</p>
        <div class="image-test">
            <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=test&size=400&backgroundColor=2563eb&skinColor=edb98a" 
                 alt="Test DiceBear SVG"
                 onerror="this.parentElement.innerHTML='<span class=\'error\'>ERREUR: SVG ne charge pas</span>'"
                 onload="this.parentElement.querySelector('.status').textContent='✅ OK - SVG fonctionne'">
            <span class="status">Chargement...</span>
        </div>
    </div>
    
    <div class="test-box">
        <h2>Actions</h2>
        <p>
            <a href="add_professional_senegal_images.php" style="display: inline-block; padding: 1rem 2rem; background: #2563eb; color: white; text-decoration: none; border-radius: 4px; margin: 0.5rem;">
                Ajouter/Re-générer les images
            </a>
            <a href="update_photos_to_png.php" style="display: inline-block; padding: 1rem 2rem; background: #10b981; color: white; text-decoration: none; border-radius: 4px; margin: 0.5rem;">
                Convertir en PNG
            </a>
            <a href="services.php" style="display: inline-block; padding: 1rem 2rem; background: #6b7280; color: white; text-decoration: none; border-radius: 4px; margin: 0.5rem;">
                Voir les services
            </a>
        </p>
    </div>
</body>
</html>

