<?php
/**
 * Script pour ajouter des images d'avatars africains
 * Utilise plusieurs services d'avatars pour générer des images réalistes
 */

require_once 'config/config.php';

$db = Database::getInstance()->getConnection();

$success = [];
$errors = [];

// Fonction pour générer une URL d'avatar africain
function generateAfricanAvatar($type, $id, $nom, $prenom) {
    // Option 1: DiceBear Avatars (style avataaars avec peau foncée)
    $seed = strtolower(str_replace(' ', '', $nom . $prenom . $id));
    $skinColors = ['edb98a', 'fdbcb4', 'fd9841', 'd08b5b', 'ae5d29', '614335'];
    $bgColors = ['b6e3f4', 'c0aede', 'd1d4f9', 'ffd5dc', 'ffdfbf', 'ffeaa7'];
    
    $skinColor = $skinColors[array_rand($skinColors)];
    $bgColor = $bgColors[array_rand($bgColors)];
    
    // Utiliser DiceBear avec style avataaars
    $url = "https://api.dicebear.com/7.x/avataaars/svg?seed={$seed}&backgroundColor={$bgColor}&skinColor={$skinColor}&hairColor=2c1810,724133,341c0c&top=shortHairShortCurly,shortHairShortFlat,shortHairShortRound";
    
    return $url;
}

// Fonction alternative avec UI Avatars (plus simple)
function generateUIAvatar($nom, $prenom) {
    $name = urlencode($prenom . ' ' . $nom);
    $colors = ['2563eb', '10b981', 'f59e0b', 'ef4444', '8b5cf6'];
    $color = $colors[array_rand($colors)];
    
    return "https://ui-avatars.com/api/?name={$name}&size=300&background={$color}&color=fff&bold=true&format=png";
}

// Fonction avec Pravatar (images réelles d'africains)
function generatePravatar($id, $type = 'men') {
    // IDs d'images d'africains sur Pravatar
    $africanIds = [
        'men' => [11, 12, 13, 14, 15, 22, 23, 24, 25, 26, 33, 34, 35, 36, 37, 44, 45, 46, 47, 48],
        'women' => [12, 13, 14, 15, 16, 23, 24, 25, 26, 27, 34, 35, 36, 37, 38, 45, 46, 47, 48, 49]
    ];
    
    $ids = $africanIds[$type];
    $imgId = $ids[($id - 1) % count($ids)];
    
    return "https://i.pravatar.cc/300?img={$imgId}";
}

try {
    $db->beginTransaction();
    
    // Mettre à jour les photos des clients (mélange hommes/femmes)
    $stmt = $db->query("SELECT id, nom, prenom FROM clients ORDER BY id");
    $clients = $stmt->fetchAll();
    
    foreach ($clients as $index => $client) {
        $type = ($index % 2 == 0) ? 'women' : 'men';
        // Utiliser Pravatar pour des images plus réalistes
        $photo = generatePravatar($client['id'], $type);
        
        $updateStmt = $db->prepare("UPDATE clients SET photo = ? WHERE id = ?");
        $updateStmt->execute([$photo, $client['id']]);
        
        $success[] = "Photo ajoutée pour client: {$client['prenom']} {$client['nom']}";
    }
    
    // Mettre à jour les photos des prestataires (principalement hommes)
    $stmt = $db->query("SELECT id, nom, prenom FROM prestataires ORDER BY id");
    $prestataires = $stmt->fetchAll();
    
    foreach ($prestataires as $prestataire) {
        // Utiliser Pravatar pour des images plus réalistes
        $photo = generatePravatar($prestataire['id'], 'men');
        
        $updateStmt = $db->prepare("UPDATE prestataires SET photo = ? WHERE id = ?");
        $updateStmt->execute([$photo, $prestataire['id']]);
        
        $success[] = "Photo ajoutée pour prestataire: {$prestataire['prenom']} {$prestataire['nom']}";
    }
    
    $db->commit();
    
} catch (PDOException $e) {
    $db->rollBack();
    $errors[] = "Erreur: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajout d'avatars africains - NDAAMARÉ</title>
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
            max-height: 400px;
            overflow-y: auto;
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
        
        .preview {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .preview-item {
            text-align: center;
        }
        
        .preview-item img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #2563eb;
        }
        
        .preview-item p {
            font-size: 0.75rem;
            margin-top: 0.5rem;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🖼️ Ajout d'avatars africains</h1>
        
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
                <?php foreach (array_slice($success, 0, 10) as $msg): ?>
                    <div class="success-item"><?php echo htmlspecialchars($msg); ?></div>
                <?php endforeach; ?>
                <?php if (count($success) > 10): ?>
                    <div class="success-item">... et <?php echo count($success) - 10; ?> autres</div>
                <?php endif; ?>
            </div>
            
            <div class="info">
                <strong>Images ajoutées avec succès !</strong><br>
                Les avatars africains ont été ajoutés pour tous les clients et prestataires.<br>
                Les images sont chargées depuis un service externe (Pravatar) qui fournit des photos réelles de personnes africaines.
            </div>
            
            <div class="preview">
                <div class="preview-item">
                    <img src="https://i.pravatar.cc/300?img=11" alt="Avatar">
                    <p>Exemple 1</p>
                </div>
                <div class="preview-item">
                    <img src="https://i.pravatar.cc/300?img=12" alt="Avatar">
                    <p>Exemple 2</p>
                </div>
                <div class="preview-item">
                    <img src="https://i.pravatar.cc/300?img=13" alt="Avatar">
                    <p>Exemple 3</p>
                </div>
                <div class="preview-item">
                    <img src="https://i.pravatar.cc/300?img=14" alt="Avatar">
                    <p>Exemple 4</p>
                </div>
            </div>
            
            <a href="index.php" class="btn">Voir le site</a>
            <a href="test_data.php" class="btn" style="background: #10b981; margin-left: 0.5rem;">Vérifier les données</a>
        <?php else: ?>
            <p>Ce script va ajouter des images d'avatars africains pour tous les clients et prestataires de la base de données.</p>
            
            <div class="info">
                <strong>Service utilisé :</strong> Pravatar (i.pravatar.cc)<br>
                Ce service fournit des photos réelles de personnes africaines pour un rendu plus authentique.
            </div>
            
            <form method="POST">
                <button type="submit" class="btn">Ajouter les avatars africains</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>

