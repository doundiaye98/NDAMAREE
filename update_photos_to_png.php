<?php
/**
 * Script pour convertir les URLs SVG en PNG pour un meilleur affichage
 */

require_once 'config/config.php';

$db = Database::getInstance()->getConnection();

$success = [];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Récupérer tous les prestataires avec des photos SVG
        $stmt = $db->query("SELECT id, nom, prenom, photo, specialite FROM prestataires WHERE photo LIKE '%dicebear%' AND photo LIKE '%svg%'");
        $prestataires = $stmt->fetchAll();
        
        foreach ($prestataires as $prestataire) {
            // Convertir l'URL SVG en PNG
            $newPhoto = str_replace('/svg?', '/png?', $prestataire['photo']);
            $newPhoto = str_replace('/svg', '/png', $newPhoto);
            
            // S'assurer que le format=png est dans les paramètres
            if (strpos($newPhoto, 'format=png') === false) {
                $newPhoto .= (strpos($newPhoto, '?') !== false ? '&' : '?') . 'format=png';
            }
            
            $updateStmt = $db->prepare("UPDATE prestataires SET photo = ? WHERE id = ?");
            $updateStmt->execute([$newPhoto, $prestataire['id']]);
            
            $success[] = "Photo convertie en PNG pour: {$prestataire['prenom']} {$prestataire['nom']}";
        }
        
        // Faire de même pour les clients
        $stmt = $db->query("SELECT id, nom, prenom, photo FROM clients WHERE photo LIKE '%dicebear%' AND photo LIKE '%svg%'");
        $clients = $stmt->fetchAll();
        
        foreach ($clients as $client) {
            $newPhoto = str_replace('/svg?', '/png?', $client['photo']);
            $newPhoto = str_replace('/svg', '/png', $newPhoto);
            
            if (strpos($newPhoto, 'format=png') === false) {
                $newPhoto .= (strpos($newPhoto, '?') !== false ? '&' : '?') . 'format=png';
            }
            
            $updateStmt = $db->prepare("UPDATE clients SET photo = ? WHERE id = ?");
            $updateStmt->execute([$newPhoto, $client['id']]);
            
            $success[] = "Photo convertie en PNG pour client: {$client['prenom']} {$client['nom']}";
        }
        
    } catch (PDOException $e) {
        $errors[] = "Erreur: " . $e->getMessage();
    }
}

// Compter les photos SVG restantes
$stmt = $db->query("SELECT COUNT(*) as total FROM prestataires WHERE photo LIKE '%dicebear%' AND photo LIKE '%svg%'");
$svgCount = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM clients WHERE photo LIKE '%dicebear%' AND photo LIKE '%svg%'");
$svgClientCount = $stmt->fetch()['total'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversion PNG - NDAAMARÉ</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <section class="form-page">
        <div class="container">
            <div class="page-header">
                <h1>🖼️ Conversion des images en PNG</h1>
                <p>Convertir les images SVG en PNG pour un meilleur affichage</p>
            </div>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <h3>Erreurs :</h3>
                    <?php foreach ($errors as $error): ?>
                        <div><?php echo htmlspecialchars($error); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <h3>✅ Succès :</h3>
                    <p><strong><?php echo count($success); ?> photo(s) convertie(s) en PNG !</strong></p>
                    <div style="max-height: 300px; overflow-y: auto; margin-top: 1rem;">
                        <?php foreach (array_slice($success, 0, 20) as $msg): ?>
                            <div style="padding: 0.25rem 0; font-size: 0.9rem;"><?php echo htmlspecialchars($msg); ?></div>
                        <?php endforeach; ?>
                        <?php if (count($success) > 20): ?>
                            <div style="padding: 0.25rem 0; font-style: italic;">... et <?php echo count($success) - 20; ?> autres</div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div style="text-align: center; margin-top: 2rem;">
                    <a href="services.php" class="btn btn-primary btn-large">
                        <i class="fas fa-search"></i> Voir les prestataires
                    </a>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    <h3>Pourquoi convertir en PNG ?</h3>
                    <ul style="list-style: none; padding-left: 0;">
                        <li>✅ Meilleur rendu dans tous les navigateurs</li>
                        <li>✅ Affichage plus rapide</li>
                        <li>✅ Compatibilité améliorée</li>
                        <li>✅ Images plus nettes</li>
                    </ul>
                </div>
                
                <div class="form-container">
                    <p><strong>Photos SVG trouvées :</strong></p>
                    <ul>
                        <li>Prestataires : <?php echo $svgCount; ?> photo(s) SVG</li>
                        <li>Clients : <?php echo $svgClientCount; ?> photo(s) SVG</li>
                    </ul>
                    
                    <?php if ($svgCount > 0 || $svgClientCount > 0): ?>
                        <form method="POST" style="margin-top: 2rem;">
                            <button type="submit" class="btn btn-primary btn-large btn-block">
                                <i class="fas fa-sync"></i> Convertir toutes les images en PNG
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-success" style="margin-top: 1rem;">
                            <i class="fas fa-check-circle"></i> Toutes les images sont déjà en PNG !
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>

