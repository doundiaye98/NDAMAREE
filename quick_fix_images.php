<?php
/**
 * Script rapide pour vérifier et ajouter les images si nécessaire
 */

require_once 'config/config.php';

$db = Database::getInstance()->getConnection();

$actions = [];
$errors = [];

// Vérifier combien de prestataires ont des photos
$stmt = $db->query("SELECT COUNT(*) as total FROM prestataires WHERE photo IS NOT NULL AND photo != ''");
$avecPhotos = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM prestataires");
$total = $stmt->fetch()['total'];

$sansPhotos = $total - $avecPhotos;

// Si on demande d'ajouter les images
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_images'])) {
    // Inclure la fonction du script d'ajout
    require_once 'add_professional_senegal_images.php';
    
    try {
        // Récupérer tous les prestataires
        $stmt = $db->query("SELECT id, nom, prenom, specialite FROM prestataires ORDER BY id");
        $prestataires = $stmt->fetchAll();
        
        foreach ($prestataires as $prestataire) {
            $photo = getProfessionalSenegalAvatar(
                $prestataire['id'], 
                $prestataire['nom'], 
                $prestataire['prenom'], 
                $prestataire['specialite']
            );
            
            $updateStmt = $db->prepare("UPDATE prestataires SET photo = ? WHERE id = ?");
            $updateStmt->execute([$photo, $prestataire['id']]);
            
            $actions[] = "Photo ajoutée pour: {$prestataire['prenom']} {$prestataire['nom']}";
        }
        
        // Faire de même pour les clients
        require_once 'add_professional_senegal_images.php';
        
        $stmt = $db->query("SELECT id, nom, prenom FROM clients ORDER BY id");
        $clients = $stmt->fetchAll();
        
        foreach ($clients as $index => $client) {
            $type = ($index % 2 == 0) ? 'women' : 'men';
            $photo = getProfessionalClientAvatar($client['id'], $client['nom'], $client['prenom'], $type);
            
            $updateStmt = $db->prepare("UPDATE clients SET photo = ? WHERE id = ?");
            $updateStmt->execute([$photo, $client['id']]);
            
            $actions[] = "Photo ajoutée pour client: {$client['prenom']} {$client['nom']}";
        }
        
    } catch (Exception $e) {
        $errors[] = "Erreur: " . $e->getMessage();
    }
}

// Récupérer quelques exemples
$stmt = $db->query("SELECT id, nom, prenom, photo, specialite FROM prestataires WHERE photo IS NOT NULL AND photo != '' LIMIT 3");
$exemples = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Correction Rapide Images - NDAAMARÉ</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <section class="form-page">
        <div class="container">
            <div class="page-header">
                <h1>🔧 Correction Rapide des Images</h1>
                <p>Vérification et ajout automatique des images</p>
            </div>
            
            <div class="stats-grid" style="margin-bottom: 2rem;">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-primary">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $total; ?></h3>
                        <p>Total prestataires</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon stat-icon-success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $avecPhotos; ?></h3>
                        <p>Avec photos</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon stat-icon-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $sansPhotos; ?></h3>
                        <p>Sans photos</p>
                    </div>
                </div>
            </div>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $error): ?>
                        <div><?php echo htmlspecialchars($error); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($actions)): ?>
                <div class="alert alert-success">
                    <h3>✅ <?php echo count($actions); ?> image(s) ajoutée(s) !</h3>
                    <div style="max-height: 300px; overflow-y: auto;">
                        <?php foreach (array_slice($actions, 0, 10) as $action): ?>
                            <div style="padding: 0.25rem 0;"><?php echo htmlspecialchars($action); ?></div>
                        <?php endforeach; ?>
                        <?php if (count($actions) > 10): ?>
                            <div style="font-style: italic;">... et <?php echo count($actions) - 10; ?> autres</div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div style="text-align: center; margin-top: 2rem;">
                    <a href="services.php" class="btn btn-primary btn-large">
                        <i class="fas fa-search"></i> Voir les prestataires avec photos
                    </a>
                </div>
            <?php else: ?>
                <?php if ($sansPhotos > 0): ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> 
                        <strong><?php echo $sansPhotos; ?> prestataire(s) n'ont pas de photo.</strong>
                    </div>
                    
                    <div class="form-container">
                        <form method="POST">
                            <p>Ce script va ajouter des images professionnelles pour tous les prestataires et clients qui n'en ont pas.</p>
                            <button type="submit" name="add_images" class="btn btn-primary btn-large btn-block">
                                <i class="fas fa-images"></i> Ajouter les images maintenant
                            </button>
                        </form>
                    </div>
                <?php else: ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> 
                        <strong>Tous les prestataires ont des photos !</strong>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($exemples)): ?>
                    <div class="dashboard-section" style="margin-top: 2rem;">
                        <h2>Exemples d'images existantes</h2>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1.5rem;">
                            <?php foreach ($exemples as $exemple): ?>
                                <div style="text-align: center; background: white; padding: 1.5rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
                                    <?php if ($exemple['photo']): ?>
                                        <img src="<?php echo getPhotoUrl($exemple['photo']); ?>" 
                                             alt="<?php echo htmlspecialchars($exemple['prenom'] . ' ' . $exemple['nom']); ?>"
                                             style="width: 120px; height: 120px; border-radius: 50%; border: 3px solid var(--primary-color); object-fit: cover; margin-bottom: 1rem;"
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div style="display: none; width: 120px; height: 120px; border-radius: 50%; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); margin: 0 auto 1rem; align-items: center; justify-content: center; color: white; font-size: 2rem; font-weight: bold;">
                                            <?php echo strtoupper(substr($exemple['prenom'], 0, 1) . substr($exemple['nom'], 0, 1)); ?>
                                        </div>
                                    <?php endif; ?>
                                    <h3 style="font-size: 1rem; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($exemple['prenom'] . ' ' . $exemple['nom']); ?></h3>
                                    <p style="color: var(--text-secondary); font-size: 0.875rem;"><?php echo htmlspecialchars($exemple['specialite']); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div style="text-align: center; margin-top: 2rem;">
                    <a href="test_images_direct.php" class="btn btn-secondary">
                        <i class="fas fa-search"></i> Test direct des images
                    </a>
                    <a href="diagnostic_images.php" class="btn btn-secondary" style="margin-left: 1rem;">
                        <i class="fas fa-tools"></i> Diagnostic complet
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>

