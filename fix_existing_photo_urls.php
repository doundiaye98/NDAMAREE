<?php
/**
 * Script pour corriger les URLs existantes dans la base de données
 * Simplifie les URLs et corrige l'encodage
 */

require_once 'config/config.php';

$db = Database::getInstance()->getConnection();

$success = [];
$errors = [];

// Fonction pour créer une URL simplifiée
function createSimpleAvatarUrl($id, $nom, $prenom, $metier = '') {
    // Seed simple sans caractères spéciaux
    $seed = strtolower(preg_replace('/[^a-z0-9]/', '', $nom . $prenom . $id));
    
    // Couleurs basées sur l'ID pour la variété
    $bgColors = ['2563eb', '10b981', '1e40af', '059669', '0c4a6e', '7c3aed', 'dc2626'];
    $skinColors = ['edb98a', 'fdbcb4', 'fd9841', 'd08b5b', 'ae5d29'];
    $hairColors = ['2c1810', '724133', '341c0c'];
    
    $bgColor = $bgColors[$id % count($bgColors)];
    $skinColor = $skinColors[$id % count($skinColors)];
    $hairColor = $hairColors[$id % count($hairColors)];
    
    // Styles simples
    $hairStyles = ['shortHairShortCurly', 'shortHairShortFlat', 'shortHairShortRound'];
    $clothing = ['hoodie', 'shirtCrewNeck', 'shirtVNeck'];
    
    $hairStyle = $hairStyles[$id % count($hairStyles)];
    $cloth = $clothing[$id % count($clothing)];
    
    // URL simplifiée
    $params = [
        'seed' => $seed,
        'size' => '300',
        'backgroundColor' => $bgColor,
        'skinColor' => $skinColor,
        'hairColor' => $hairColor,
        'top' => $hairStyle,
        'clothing' => $cloth,
        'clothingColor' => '262e33'
    ];
    
    return 'https://api.dicebear.com/7.x/avataaars/png?' . http_build_query($params);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Corriger les prestataires
        $stmt = $db->query("SELECT id, nom, prenom, specialite FROM prestataires ORDER BY id");
        $prestataires = $stmt->fetchAll();
        
        foreach ($prestataires as $prestataire) {
            $newUrl = createSimpleAvatarUrl(
                $prestataire['id'], 
                $prestataire['nom'], 
                $prestataire['prenom'], 
                $prestataire['specialite']
            );
            
            $updateStmt = $db->prepare("UPDATE prestataires SET photo = ? WHERE id = ?");
            $updateStmt->execute([$newUrl, $prestataire['id']]);
            
            $success[] = "URL corrigée pour: {$prestataire['prenom']} {$prestataire['nom']}";
        }
        
        // Corriger les clients
        $stmt = $db->query("SELECT id, nom, prenom FROM clients ORDER BY id");
        $clients = $stmt->fetchAll();
        
        foreach ($clients as $index => $client) {
            $newUrl = createSimpleAvatarUrl($client['id'], $client['nom'], $client['prenom']);
            
            $updateStmt = $db->prepare("UPDATE clients SET photo = ? WHERE id = ?");
            $updateStmt->execute([$newUrl, $client['id']]);
            
            $success[] = "URL corrigée pour client: {$client['prenom']} {$client['nom']}";
        }
        
    } catch (PDOException $e) {
        $errors[] = "Erreur: " . $e->getMessage();
    }
}

// Afficher quelques exemples d'URLs
$stmt = $db->query("SELECT id, nom, prenom, photo FROM prestataires WHERE photo IS NOT NULL LIMIT 3");
$exemples = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Correction URLs Images - NDAAMARÉ</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <section class="form-page">
        <div class="container">
            <div class="page-header">
                <h1>🔧 Correction des URLs d'images</h1>
                <p>Simplification et correction des URLs pour un meilleur affichage</p>
            </div>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $error): ?>
                        <div><?php echo htmlspecialchars($error); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <h3>✅ <?php echo count($success); ?> URL(s) corrigée(s) !</h3>
                    <div style="max-height: 300px; overflow-y: auto; margin-top: 1rem;">
                        <?php foreach (array_slice($success, 0, 15) as $msg): ?>
                            <div style="padding: 0.25rem 0; font-size: 0.9rem;"><?php echo htmlspecialchars($msg); ?></div>
                        <?php endforeach; ?>
                        <?php if (count($success) > 15): ?>
                            <div style="font-style: italic;">... et <?php echo count($success) - 15; ?> autres</div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div style="text-align: center; margin-top: 2rem;">
                    <a href="test_images_direct.php" class="btn btn-primary btn-large">
                        <i class="fas fa-check"></i> Tester les images corrigées
                    </a>
                    <a href="services.php" class="btn btn-secondary btn-large" style="margin-left: 1rem;">
                        <i class="fas fa-search"></i> Voir les services
                    </a>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    <h3>Problème identifié</h3>
                    <p>Les URLs actuelles sont trop longues ou mal encodées, ce qui empêche le chargement des images.</p>
                    <p><strong>Solution :</strong> Ce script va créer des URLs simplifiées et correctement encodées.</p>
                </div>
                
                <?php if (!empty($exemples)): ?>
                    <div class="dashboard-section">
                        <h2>URLs actuelles (exemples)</h2>
                        <?php foreach ($exemples as $exemple): ?>
                            <div style="background: #f3f4f6; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                                <p><strong><?php echo htmlspecialchars($exemple['prenom'] . ' ' . $exemple['nom']); ?></strong></p>
                                <p style="font-size: 0.75rem; word-break: break-all; color: #6b7280;">
                                    <?php echo htmlspecialchars(substr($exemple['photo'], 0, 150)); ?>...
                                </p>
                                <p style="font-size: 0.75rem; color: #ef4444;">
                                    Longueur: <?php echo strlen($exemple['photo']); ?> caractères
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <div class="form-container">
                    <form method="POST">
                        <p>Ce script va :</p>
                        <ul style="list-style: none; padding-left: 0;">
                            <li>✅ Simplifier les URLs</li>
                            <li>✅ Corriger l'encodage</li>
                            <li>✅ Réduire la longueur des URLs</li>
                            <li>✅ Utiliser http_build_query pour un encodage correct</li>
                        </ul>
                        <button type="submit" class="btn btn-primary btn-large btn-block" style="margin-top: 1.5rem;">
                            <i class="fas fa-sync"></i> Corriger toutes les URLs
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </section>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>

