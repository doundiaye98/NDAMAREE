<?php
/**
 * Page de profil public d'un prestataire
 */
require_once '../config/config.php';

$prestataire_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($prestataire_id == 0) {
    redirect(SITE_URL . '/services.php');
}

$db = Database::getInstance()->getConnection();

// Récupérer les informations du prestataire
$stmt = $db->prepare("SELECT p.*, 
                     COUNT(DISTINCT d.id) as nombre_services,
                     COUNT(DISTINCT CASE WHEN d.note_client IS NOT NULL THEN d.id END) as nombre_avis
                     FROM prestataires p
                     LEFT JOIN demandes d ON p.id = d.prestataire_id
                     WHERE p.id = ? AND p.certifie = 1 AND p.statut IN ('actif', 'certifie')
                     GROUP BY p.id");
$stmt->execute([$prestataire_id]);
$prestataire = $stmt->fetch();

if (!$prestataire) {
    redirect(SITE_URL . '/services.php');
}

// Récupérer les catégories du prestataire
$catStmt = $db->prepare("SELECT c.*, pc.prix, pc.description as service_description 
                        FROM prestataire_categories pc 
                        JOIN categories c ON pc.categorie_id = c.id 
                        WHERE pc.prestataire_id = ?");
$catStmt->execute([$prestataire_id]);
$categories = $catStmt->fetchAll();

// Récupérer les avis récents
$avisStmt = $db->prepare("SELECT d.*, c.prenom as client_prenom, c.nom as client_nom, c.photo as client_photo
                          FROM demandes d
                          JOIN clients c ON d.client_id = c.id
                          WHERE d.prestataire_id = ? AND d.note_client IS NOT NULL
                          ORDER BY d.date_avis DESC
                          LIMIT 10");
$avisStmt->execute([$prestataire_id]);
$avis = $avisStmt->fetchAll();

$pageTitle = "Profil - " . $prestataire['prenom'] . " " . $prestataire['nom'];
include '../includes/header.php';
?>

<section class="prestataire-profil-page">
    <div class="container">
        <!-- Header du profil -->
        <div class="profil-header">
            <div class="profil-photo-section">
                <div class="profil-photo-large">
                    <?php 
                    $photoUrl = !empty($prestataire['photo']) ? getPhotoUrl($prestataire['photo']) : null;
                    if ($photoUrl): 
                    ?>
                        <img src="<?php echo htmlspecialchars($photoUrl); ?>" 
                             alt="<?php echo htmlspecialchars($prestataire['prenom'] . ' ' . $prestataire['nom']); ?>" 
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div style="display: none; width: 100%; height: 100%; background: var(--gradient-primary); border-radius: 50%; align-items: center; justify-content: center; color: white; font-size: 4rem; font-weight: bold;">
                            <?php echo strtoupper(substr($prestataire['prenom'], 0, 1) . substr($prestataire['nom'], 0, 1)); ?>
                        </div>
                    <?php else: ?>
                        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: var(--gradient-primary); border-radius: 50%;">
                            <span style="font-size: 4rem; font-weight: bold; color: white;">
                                <?php echo strtoupper(substr($prestataire['prenom'], 0, 1) . substr($prestataire['nom'], 0, 1)); ?>
                            </span>
                        </div>
                    <?php endif; ?>
                </div>
                <?php if ($prestataire['certifie']): ?>
                    <div class="certified-badge">
                        <i class="fas fa-certificate"></i>
                        <span>Certifié NDAAMARÉ</span>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="profil-info-section">
                <h1><?php echo htmlspecialchars($prestataire['prenom'] . ' ' . $prestataire['nom']); ?></h1>
                <p class="profil-specialite">
                    <i class="fas fa-tools"></i> <?php echo htmlspecialchars($prestataire['specialite']); ?>
                </p>
                
                <div class="profil-rating-section">
                    <div class="stars-large">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star <?php echo $i <= round($prestataire['note_moyenne']) ? 'active' : ''; ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <span class="rating-value-large"><?php echo number_format($prestataire['note_moyenne'], 1); ?></span>
                    <span class="rating-count-large">(<?php echo $prestataire['nombre_avis']; ?> avis)</span>
                </div>
                
                <div class="profil-details-grid">
                    <div class="detail-card">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <strong>Localisation</strong>
                            <p><?php echo htmlspecialchars($prestataire['ville'] . ', ' . $prestataire['quartier']); ?></p>
                        </div>
                    </div>
                    <div class="detail-card">
                        <i class="fas fa-briefcase"></i>
                        <div>
                            <strong>Expérience</strong>
                            <p><?php echo $prestataire['annee_experience']; ?> ans</p>
                        </div>
                    </div>
                    <div class="detail-card">
                        <i class="fas fa-check-circle"></i>
                        <div>
                            <strong>Services réalisés</strong>
                            <p><?php echo $prestataire['nombre_services']; ?></p>
                        </div>
                    </div>
                    <div class="detail-card">
                        <i class="fas fa-money-bill-wave"></i>
                        <div>
                            <strong>Prix d'intervention</strong>
                            <p><?php echo formatPrice($prestataire['prix_intervention']); ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="profil-actions">
                    <?php if (isLoggedIn() && $_SESSION['user_type'] == 'client'): ?>
                        <a href="<?php echo SITE_URL; ?>/client/nouvelle-demande.php?prestataire=<?php echo $prestataire['id']; ?>" class="btn btn-primary btn-large">
                            <i class="fas fa-calendar-check"></i> Réserver ce prestataire
                        </a>
                    <?php else: ?>
                        <a href="<?php echo SITE_URL; ?>/login.php" class="btn btn-primary btn-large">
                            <i class="fas fa-sign-in-alt"></i> Se connecter pour réserver
                        </a>
                    <?php endif; ?>
                    
                    <?php if ($prestataire['whatsapp']): ?>
                        <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $prestataire['whatsapp']); ?>" 
                           class="btn btn-whatsapp btn-large" target="_blank">
                            <i class="fab fa-whatsapp"></i> Contacter sur WhatsApp
                        </a>
                    <?php endif; ?>
                    
                    <a href="<?php echo SITE_URL; ?>/carte.php?prestataire_id=<?php echo $prestataire['id']; ?>" class="btn btn-secondary btn-large">
                        <i class="fas fa-map-marked-alt"></i> Voir sur la carte
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Description -->
        <?php if (!empty($prestataire['description'])): ?>
        <div class="profil-section">
            <h2><i class="fas fa-info-circle"></i> À propos</h2>
            <div class="profil-description">
                <p><?php echo nl2br(htmlspecialchars($prestataire['description'])); ?></p>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Services proposés -->
        <?php if (!empty($categories)): ?>
        <div class="profil-section">
            <h2><i class="fas fa-list"></i> Services proposés</h2>
            <div class="services-grid">
                <?php foreach ($categories as $cat): ?>
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas <?php echo htmlspecialchars($cat['icone']); ?>"></i>
                        </div>
                        <h3><?php echo htmlspecialchars($cat['nom']); ?></h3>
                        <?php if (!empty($cat['service_description'])): ?>
                            <p><?php echo htmlspecialchars($cat['service_description']); ?></p>
                        <?php endif; ?>
                        <div class="service-price">
                            <strong><?php echo formatPrice($cat['prix']); ?></strong>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Avis clients -->
        <?php if (!empty($avis)): ?>
        <div class="profil-section">
            <h2><i class="fas fa-star"></i> Avis clients (<?php echo count($avis); ?>)</h2>
            <div class="avis-list">
                <?php foreach ($avis as $avi): ?>
                    <div class="avis-card">
                        <div class="avis-header">
                            <div class="avis-client">
                                <?php 
                                $clientPhoto = !empty($avi['client_photo']) ? getPhotoUrl($avi['client_photo']) : null;
                                if ($clientPhoto): 
                                ?>
                                    <img src="<?php echo htmlspecialchars($clientPhoto); ?>" alt="<?php echo htmlspecialchars($avi['client_prenom'] . ' ' . $avi['client_nom']); ?>">
                                <?php else: ?>
                                    <div class="avatar-small">
                                        <?php echo strtoupper(substr($avi['client_prenom'], 0, 1) . substr($avi['client_nom'], 0, 1)); ?>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <strong><?php echo htmlspecialchars($avi['client_prenom'] . ' ' . $avi['client_nom']); ?></strong>
                                    <p class="avis-date">
                                        <i class="fas fa-calendar"></i> <?php echo date('d/m/Y', strtotime($avi['date_avis'])); ?>
                                    </p>
                                </div>
                            </div>
                            <div class="avis-rating">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star <?php echo $i <= $avi['note_client'] ? 'active' : ''; ?>"></i>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <?php if (!empty($avi['avis_client'])): ?>
                            <div class="avis-content">
                                <p><?php echo nl2br(htmlspecialchars($avi['avis_client'])); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Bouton retour -->
        <div class="profil-footer">
            <a href="<?php echo SITE_URL; ?>/services.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour à la liste
            </a>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>

