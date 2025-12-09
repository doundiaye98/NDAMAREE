<?php
/**
 * Script pour vérifier si les photos sont bien dans la base de données
 */

require_once 'config/config.php';

$db = Database::getInstance()->getConnection();

// Vérifier les prestataires avec photos
$stmt = $db->query("SELECT id, nom, prenom, photo, specialite FROM prestataires WHERE photo IS NOT NULL AND photo != '' LIMIT 10");
$prestatairesAvecPhotos = $stmt->fetchAll();

// Vérifier les prestataires sans photos
$stmt = $db->query("SELECT id, nom, prenom, specialite FROM prestataires WHERE photo IS NULL OR photo = '' LIMIT 10");
$prestatairesSansPhotos = $stmt->fetchAll();

// Compter
$stmt = $db->query("SELECT COUNT(*) as total FROM prestataires");
$total = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM prestataires WHERE photo IS NOT NULL AND photo != ''");
$avecPhotos = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM prestataires WHERE photo IS NULL OR photo = ''");
$sansPhotos = $stmt->fetch()['total'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification des photos - NDAAMARÉ</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <style>
        .stats-box {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .stat-box {
            background: white;
            padding: 1.5rem;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            text-align: center;
        }
        
        .stat-box h3 {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }
        
        .photo-preview {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .photo-item {
            background: white;
            padding: 1rem;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            text-align: center;
        }
        
        .photo-item img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary-color);
            margin-bottom: 0.5rem;
        }
        
        .photo-item p {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin: 0.25rem 0;
        }
        
        .photo-url {
            font-size: 0.75rem;
            color: var(--text-light);
            word-break: break-all;
            max-height: 50px;
            overflow: hidden;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <section class="dashboard">
        <div class="container">
            <div class="page-header">
                <h1>📸 Vérification des photos</h1>
                <p>État des photos dans la base de données</p>
            </div>
            
            <div class="stats-box">
                <div class="stat-box">
                    <h3><?php echo $total; ?></h3>
                    <p>Total prestataires</p>
                </div>
                <div class="stat-box" style="border-left: 4px solid #10b981;">
                    <h3><?php echo $avecPhotos; ?></h3>
                    <p>Avec photos</p>
                </div>
                <div class="stat-box" style="border-left: 4px solid #f59e0b;">
                    <h3><?php echo $sansPhotos; ?></h3>
                    <p>Sans photos</p>
                </div>
            </div>
            
            <?php if ($sansPhotos > 0): ?>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> 
                    <strong><?php echo $sansPhotos; ?> prestataire(s) n'ont pas de photo.</strong><br>
                    <a href="add_professional_senegal_images.php" style="color: inherit; text-decoration: underline; font-weight: bold;">
                        Cliquez ici pour ajouter les photos professionnelles
                    </a>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($prestatairesAvecPhotos)): ?>
                <div class="dashboard-section">
                    <h2>Prestataires avec photos (exemples)</h2>
                    <div class="photo-preview">
                        <?php foreach ($prestatairesAvecPhotos as $prestataire): ?>
                            <div class="photo-item">
                                <?php if ($prestataire['photo']): ?>
                                    <img src="<?php echo getPhotoUrl($prestataire['photo']); ?>" 
                                         alt="<?php echo htmlspecialchars($prestataire['prenom'] . ' ' . $prestataire['nom']); ?>"
                                         onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 100 100%27%3E%3Ccircle cx=%2750%27 cy=%2750%27 r=%2740%27 fill=%27%23ef4444%27/%3E%3Ctext x=%2750%27 y=%2755%27 text-anchor=%27middle%27 fill=%27white%27 font-size=%2740%27%3E!%3C/text%3E%3C/svg%3E';">
                                <?php endif; ?>
                                <p><strong><?php echo htmlspecialchars($prestataire['prenom'] . ' ' . $prestataire['nom']); ?></strong></p>
                                <p><?php echo htmlspecialchars($prestataire['specialite']); ?></p>
                                <p class="photo-url" title="<?php echo htmlspecialchars($prestataire['photo']); ?>">
                                    <?php echo htmlspecialchars(substr($prestataire['photo'], 0, 50)) . '...'; ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($prestatairesSansPhotos)): ?>
                <div class="dashboard-section">
                    <h2>Prestataires sans photos</h2>
                    <ul>
                        <?php foreach ($prestatairesSansPhotos as $prestataire): ?>
                            <li><?php echo htmlspecialchars($prestataire['prenom'] . ' ' . $prestataire['nom']); ?> - <?php echo htmlspecialchars($prestataire['specialite']); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <div style="text-align: center; margin-top: 2rem;">
                <a href="add_professional_senegal_images.php" class="btn btn-primary btn-large">
                    <i class="fas fa-images"></i> Ajouter les photos professionnelles
                </a>
                <a href="services.php" class="btn btn-secondary btn-large" style="margin-left: 1rem;">
                    <i class="fas fa-search"></i> Voir les services
                </a>
            </div>
        </div>
    </section>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>

