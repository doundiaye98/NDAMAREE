<?php
require_once 'config/config.php';

$pageTitle = "Accueil";
include 'includes/header.php';

$db = Database::getInstance()->getConnection();

// Récupérer les catégories populaires
$stmt = $db->query("SELECT * FROM categories WHERE statut = 'actif' ORDER BY id LIMIT 6");
$categories = $stmt->fetchAll();

// Récupérer les prestataires certifiés avec meilleures notes
$stmt = $db->query("SELECT p.*, COUNT(d.id) as nombre_services 
                    FROM prestataires p 
                    LEFT JOIN demandes d ON p.id = d.prestataire_id 
                    WHERE p.certifie = 1 AND p.statut IN ('actif', 'certifie') 
                    GROUP BY p.id
                    ORDER BY p.note_moyenne DESC, nombre_services DESC 
                    LIMIT 6");
$topPrestataires = $stmt->fetchAll();
?>

<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">
                Trouvez le prestataire <span class="highlight">parfait</span> pour vos besoins
            </h1>
            <p class="hero-subtitle">
                NDAAMARÉ connecte les clients aux meilleurs artisans certifiés du Sénégal. 
                Services fiables, prix transparents, résultats garantis.
            </p>
            
            <div class="hero-search">
                <form action="services.php" method="GET" class="search-form">
                    <div class="search-input-group">
                        <i class="fas fa-search"></i>
                        <input type="text" name="q" placeholder="Rechercher un service (plomberie, électricité...)" class="search-input">
                    </div>
                    <div class="search-input-group">
                        <i class="fas fa-map-marker-alt"></i>
                        <input type="text" name="location" placeholder="Votre localisation" class="search-input">
                    </div>
                    <button type="submit" class="btn btn-primary btn-large">
                        <i class="fas fa-search"></i> Rechercher
                    </button>
                </form>
                
                <div class="hero-actions">
                    <a href="qrcode.php" class="qrcode-link-btn">
                        <i class="fas fa-qrcode"></i> Accès rapide via QR Code
                    </a>
                    <a href="carte.php" class="qrcode-link-btn">
                        <i class="fas fa-map-marked-alt"></i> Voir sur la carte
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="features">
    <div class="container">
        <h2 class="section-title">Pourquoi choisir NDAAMARÉ ?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Prestataires certifiés</h3>
                <p>Tous nos artisans sont vérifiés et certifiés pour garantir la qualité de service.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-star"></i>
                </div>
                <h3>Notation transparente</h3>
                <p>Consultez les avis et notes des clients pour faire le meilleur choix.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <h3>Prix clairs</h3>
                <p>Pas de surprise ! Les prix sont affichés avant la réservation.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3>Réponse rapide</h3>
                <p>Trouvez et contactez un prestataire disponible en quelques minutes.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-handshake"></i>
                </div>
                <h3>Service garanti</h3>
                <p>Nous garantissons la satisfaction ou remboursement.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fab fa-whatsapp"></i>
                </div>
                <h3>Support WhatsApp</h3>
                <p>Contactez-nous facilement via WhatsApp pour toute assistance.</p>
            </div>
        </div>
    </div>
</section>

<section class="categories-section">
    <div class="container">
        <h2 class="section-title">Nos services</h2>
        <div class="categories-grid">
            <?php foreach ($categories as $categorie): ?>
                <a href="services.php?categorie=<?php echo $categorie['id']; ?>" class="category-card">
                    <div class="category-icon">
                        <i class="fas <?php echo $categorie['icone']; ?>"></i>
                    </div>
                    <h3><?php echo htmlspecialchars($categorie['nom']); ?></h3>
                    <p><?php echo htmlspecialchars($categorie['description']); ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if (!empty($topPrestataires)): ?>
<section class="top-prestataires">
    <div class="container">
        <h2 class="section-title">Prestataires certifiés recommandés</h2>
        <div class="prestataires-grid">
            <?php foreach ($topPrestataires as $prestataire): ?>
                <div class="prestataire-card">
                    <div class="prestataire-header">
                        <div class="prestataire-photo">
                            <?php if ($prestataire['photo']): ?>
                                <img src="<?php echo getPhotoUrl($prestataire['photo']); ?>" alt="<?php echo htmlspecialchars($prestataire['prenom'] . ' ' . $prestataire['nom']); ?>" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <i class="fas fa-user" style="display: none;"></i>
                            <?php else: ?>
                                <i class="fas fa-user"></i>
                            <?php endif; ?>
                        </div>
                        <div class="prestataire-badge">
                            <i class="fas fa-certificate"></i> Certifié
                        </div>
                    </div>
                    <div class="prestataire-body">
                        <h3><?php echo htmlspecialchars($prestataire['prenom'] . ' ' . $prestataire['nom']); ?></h3>
                        <p class="prestataire-specialite"><?php echo htmlspecialchars($prestataire['specialite']); ?></p>
                        <div class="prestataire-rating">
                            <div class="stars">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star <?php echo $i <= round($prestataire['note_moyenne']) ? 'active' : ''; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <span class="rating-value"><?php echo number_format($prestataire['note_moyenne'], 1); ?></span>
                            <span class="rating-count">(<?php echo $prestataire['nombre_avis']; ?> avis)</span>
                        </div>
                        <div class="prestataire-info">
                            <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($prestataire['ville'] . ', ' . $prestataire['quartier']); ?></p>
                            <p class="prestataire-price">À partir de <?php echo formatPrice($prestataire['prix_intervention']); ?></p>
                        </div>
                    </div>
                    <div class="prestataire-footer">
                        <a href="services.php?prestataire=<?php echo $prestataire['id']; ?>" class="btn btn-primary btn-block">Voir le profil</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Vous êtes artisan ?</h2>
            <p>Rejoignez NDAAMARÉ et développez votre activité. Plus de clients, plus de revenus !</p>
            <a href="register.php?type=prestataire" class="btn btn-primary btn-large">
                <i class="fas fa-user-plus"></i> Devenir prestataire
            </a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

