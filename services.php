<?php
require_once 'config/config.php';

$pageTitle = "Services";
include 'includes/header.php';

$db = Database::getInstance()->getConnection();

// Récupérer les paramètres de recherche
$search = isset($_GET['q']) ? sanitize($_GET['q']) : '';
$location = isset($_GET['location']) ? sanitize($_GET['location']) : '';
$categorie_id = isset($_GET['categorie']) ? intval($_GET['categorie']) : 0;
$prestataire_id = isset($_GET['prestataire']) ? intval($_GET['prestataire']) : 0;
$sort = isset($_GET['sort']) ? sanitize($_GET['sort']) : 'note';

// Récupérer toutes les catégories
$stmt = $db->query("SELECT * FROM categories WHERE statut = 'actif' ORDER BY nom");
$categories = $stmt->fetchAll();

// Construire la requête pour les prestataires
$query = "SELECT DISTINCT p.*, 
          COUNT(DISTINCT d.id) as nombre_services,
          COUNT(DISTINCT CASE WHEN d.note_client IS NOT NULL THEN d.id END) as nombre_avis
          FROM prestataires p
          LEFT JOIN prestataire_categories pc ON p.id = pc.prestataire_id
          LEFT JOIN demandes d ON p.id = d.prestataire_id
          WHERE p.certifie = 1 AND p.statut IN ('actif', 'certifie')";

$params = [];

if ($categorie_id > 0) {
    $query .= " AND pc.categorie_id = ?";
    $params[] = $categorie_id;
}

if ($prestataire_id > 0) {
    $query .= " AND p.id = ?";
    $params[] = $prestataire_id;
}

if (!empty($search)) {
    $query .= " AND (p.specialite LIKE ? OR p.description LIKE ? OR p.nom LIKE ? OR p.prenom LIKE ?)";
    $searchParam = "%$search%";
    $params = array_merge($params, [$searchParam, $searchParam, $searchParam, $searchParam]);
}

if (!empty($location)) {
    $query .= " AND (p.ville LIKE ? OR p.quartier LIKE ?)";
    $locationParam = "%$location%";
    $params = array_merge($params, [$locationParam, $locationParam]);
}

$query .= " GROUP BY p.id";

// Tri
switch ($sort) {
    case 'prix':
        $query .= " ORDER BY p.prix_intervention ASC";
        break;
    case 'note':
    default:
        $query .= " ORDER BY p.note_moyenne DESC, nombre_services DESC";
        break;
}

$stmt = $db->prepare($query);
$stmt->execute($params);
$prestataires = $stmt->fetchAll();

// Récupérer les catégories de chaque prestataire
foreach ($prestataires as &$prestataire) {
    $catStmt = $db->prepare("SELECT c.*, pc.prix FROM prestataire_categories pc 
                            JOIN categories c ON pc.categorie_id = c.id 
                            WHERE pc.prestataire_id = ?");
    $catStmt->execute([$prestataire['id']]);
    $prestataire['categories'] = $catStmt->fetchAll();
}
?>

<section class="services-page">
    <div class="container">
        <div class="page-header">
            <h1>Rechercher un prestataire</h1>
            <p>Trouvez le professionnel qu'il vous faut</p>
        </div>
        
        <div class="services-layout">
            <aside class="services-sidebar">
                <div class="filter-box">
                    <h3><i class="fas fa-filter"></i> Filtres</h3>
                    
                    <form method="GET" class="filter-form">
                        <div class="form-group">
                            <label>Recherche</label>
                            <input type="text" name="q" class="form-control" placeholder="Service recherché..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Localisation</label>
                            <input type="text" name="location" class="form-control" placeholder="Ville, quartier..." value="<?php echo htmlspecialchars($location); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Catégorie</label>
                            <select name="categorie" class="form-control">
                                <option value="">Toutes les catégories</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" <?php echo $categorie_id == $cat['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['nom']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Trier par</label>
                            <select name="sort" class="form-control">
                                <option value="note" <?php echo $sort == 'note' ? 'selected' : ''; ?>>Meilleure note</option>
                                <option value="prix" <?php echo $sort == 'prix' ? 'selected' : ''; ?>>Prix croissant</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-search"></i> Rechercher
                        </button>
                        
                        <a href="services.php" class="btn btn-secondary btn-block">
                            <i class="fas fa-redo"></i> Réinitialiser
                        </a>
                    </form>
                </div>
            </aside>
            
            <main class="services-content">
                <div class="services-header">
                    <h2><?php echo count($prestataires); ?> prestataire(s) trouvé(s)</h2>
                    <div class="services-view-toggle">
                        <a href="services.php<?php echo !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : ''; ?>" class="view-toggle-btn active">
                            <i class="fas fa-list"></i> Liste
                        </a>
                        <a href="carte.php<?php echo !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : ''; ?>" class="view-toggle-btn">
                            <i class="fas fa-map-marked-alt"></i> Carte
                        </a>
                    </div>
                </div>
                
                <?php if (empty($prestataires)): ?>
                    <div class="empty-state">
                        <i class="fas fa-search"></i>
                        <h3>Aucun prestataire trouvé</h3>
                        <p>Essayez de modifier vos critères de recherche</p>
                    </div>
                <?php else: ?>
                    <div class="prestataires-list">
                        <?php foreach ($prestataires as $index => $prestataire): ?>
                            <div class="prestataire-card-large" style="animation: fadeInUp 0.6s ease-out <?php echo $index * 0.1; ?>s both;">
                                <div class="prestataire-card-header">
                                    <div class="prestataire-photo-large">
                                        <?php 
                                        $photoUrl = !empty($prestataire['photo']) ? getPhotoUrl($prestataire['photo']) : null;
                                        if ($photoUrl): 
                                        ?>
                                            <img src="<?php echo htmlspecialchars($photoUrl); ?>" 
                                                 alt="<?php echo htmlspecialchars($prestataire['prenom'] . ' ' . $prestataire['nom']); ?>" 
                                                 loading="lazy"
                                                 style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;"
                                                 onerror="console.error('Erreur chargement image:', this.src); this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                            <div style="display: none; width: 100%; height: 100%; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); border-radius: 50%; align-items: center; justify-content: center; color: white; font-size: 2.5rem; font-weight: bold;">
                                                <?php echo strtoupper(substr($prestataire['prenom'], 0, 1) . substr($prestataire['nom'], 0, 1)); ?>
                                            </div>
                                        <?php else: ?>
                                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); border-radius: 50%;">
                                                <span style="font-size: 2.5rem; font-weight: bold; color: white;">
                                                    <?php echo strtoupper(substr($prestataire['prenom'], 0, 1) . substr($prestataire['nom'], 0, 1)); ?>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="prestataire-info-header">
                                        <h3 style="font-size: 1.5rem; margin-bottom: 0.5rem; color: var(--text-primary);">
                                            <?php echo htmlspecialchars($prestataire['prenom'] . ' ' . $prestataire['nom']); ?>
                                        </h3>
                                        <p class="prestataire-specialite" style="font-size: 1.1rem; font-weight: 600; color: var(--primary-color); margin-bottom: 0.75rem;">
                                            <i class="fas fa-tools"></i> <?php echo htmlspecialchars($prestataire['specialite']); ?>
                                        </p>
                                        <div class="prestataire-badge" style="display: inline-flex; align-items: center; gap: 0.5rem; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white; padding: 0.5rem 1rem; border-radius: var(--radius-md); font-size: 0.875rem; font-weight: 600;">
                                            <i class="fas fa-certificate"></i> Certifié NDAAMARÉ
                                        </div>
                                    </div>
                                    <div class="prestataire-rating-header">
                                        <div class="stars-large">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="fas fa-star <?php echo $i <= round($prestataire['note_moyenne']) ? 'active' : ''; ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <span class="rating-value-large"><?php echo number_format($prestataire['note_moyenne'], 1); ?></span>
                                        <span class="rating-count">(<?php echo $prestataire['nombre_avis']; ?> avis)</span>
                                    </div>
                                </div>
                                
                                <div class="prestataire-card-body">
                                    <p class="prestataire-description"><?php echo htmlspecialchars($prestataire['description']); ?></p>
                                    
                                    <div class="prestataire-details">
                                        <div class="detail-item">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <span><?php echo htmlspecialchars($prestataire['ville'] . ', ' . $prestataire['quartier']); ?></span>
                                        </div>
                                        <div class="detail-item">
                                            <i class="fas fa-briefcase"></i>
                                            <span><?php echo $prestataire['annee_experience']; ?> ans d'expérience</span>
                                        </div>
                                        <div class="detail-item">
                                            <i class="fas fa-check-circle"></i>
                                            <span><?php echo $prestataire['nombre_services']; ?> service(s) réalisé(s)</span>
                                        </div>
                                    </div>
                                    
                                    <?php if (!empty($prestataire['categories'])): ?>
                                        <div class="prestataire-categories">
                                            <strong>Services proposés :</strong>
                                            <div class="categories-tags">
                                                <?php foreach ($prestataire['categories'] as $cat): ?>
                                                    <span class="category-tag">
                                                        <i class="fas <?php echo $cat['icone']; ?>"></i>
                                                        <?php echo htmlspecialchars($cat['nom']); ?>
                                                        - <?php echo formatPrice($cat['prix']); ?>
                                                    </span>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="prestataire-price">
                                        <strong>Prix d'intervention :</strong> <?php echo formatPrice($prestataire['prix_intervention']); ?>
                                    </div>
                                </div>
                                
                                <div class="prestataire-card-footer">
                                    <?php if (isLoggedIn() && $_SESSION['user_type'] == 'client'): ?>
                                        <a href="client/nouvelle-demande.php?prestataire=<?php echo $prestataire['id']; ?>" class="btn btn-primary">
                                            <i class="fas fa-calendar-check"></i> Réserver
                                        </a>
                                    <?php else: ?>
                                        <a href="login.php" class="btn btn-primary">
                                            <i class="fas fa-sign-in-alt"></i> Se connecter pour réserver
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if ($prestataire['whatsapp']): ?>
                                        <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $prestataire['whatsapp']); ?>" class="btn btn-whatsapp" target="_blank">
                                            <i class="fab fa-whatsapp"></i> WhatsApp
                                        </a>
                                    <?php endif; ?>
                                    
                                    <a href="prestataire/profil.php?id=<?php echo $prestataire['id']; ?>" class="btn btn-secondary">
                                        <i class="fas fa-eye"></i> Voir le profil
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

