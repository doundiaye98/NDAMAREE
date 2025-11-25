<?php
require_once '../config/config.php';
requireLogin();

if ($_SESSION['user_type'] != 'client') {
    redirect(SITE_URL . '/index.php');
}

$pageTitle = "Mes demandes";
include '../includes/header.php';

$db = Database::getInstance()->getConnection();

// Filtre par statut
$statut_filter = isset($_GET['statut']) ? sanitize($_GET['statut']) : '';

$query = "SELECT d.*, p.prenom as prestataire_prenom, p.nom as prestataire_nom, p.photo as prestataire_photo, 
          c.nom as categorie_nom, c.icone as categorie_icone
          FROM demandes d
          JOIN prestataires p ON d.prestataire_id = p.id
          JOIN categories c ON d.categorie_id = c.id
          WHERE d.client_id = ?";

$params = [$_SESSION['user_id']];

if ($statut_filter) {
    $query .= " AND d.statut = ?";
    $params[] = $statut_filter;
}

$query .= " ORDER BY d.date_demande DESC";

$stmt = $db->prepare($query);
$stmt->execute($params);
$demandes = $stmt->fetchAll();
?>

<section class="dashboard">
    <div class="container">
        <div class="page-header">
            <h1>Mes demandes</h1>
            <p>Gérez toutes vos demandes de services</p>
        </div>
        
        <div class="filter-tabs">
            <a href="mes-demandes.php" class="filter-tab <?php echo !$statut_filter ? 'active' : ''; ?>">
                Toutes
            </a>
            <a href="mes-demandes.php?statut=en_attente" class="filter-tab <?php echo $statut_filter == 'en_attente' ? 'active' : ''; ?>">
                En attente
            </a>
            <a href="mes-demandes.php?statut=en_cours" class="filter-tab <?php echo $statut_filter == 'en_cours' ? 'active' : ''; ?>">
                En cours
            </a>
            <a href="mes-demandes.php?statut=terminee" class="filter-tab <?php echo $statut_filter == 'terminee' ? 'active' : ''; ?>">
                Terminées
            </a>
        </div>
        
        <?php if (empty($demandes)): ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>Aucune demande</h3>
                <p>Vous n'avez pas encore de demandes<?php echo $statut_filter ? ' avec ce statut' : ''; ?></p>
                <a href="nouvelle-demande.php" class="btn btn-primary">Créer une demande</a>
            </div>
        <?php else: ?>
            <div class="demandes-list">
                <?php foreach ($demandes as $demande): ?>
                    <div class="demande-card">
                        <div class="demande-header">
                            <div class="demande-categorie">
                                <i class="fas <?php echo $demande['categorie_icone']; ?>"></i>
                                <span><?php echo htmlspecialchars($demande['categorie_nom']); ?></span>
                            </div>
                            <span class="demande-statut statut-<?php echo $demande['statut']; ?>">
                                <?php
                                $statuts = [
                                    'en_attente' => 'En attente',
                                    'acceptee' => 'Acceptée',
                                    'en_cours' => 'En cours',
                                    'terminee' => 'Terminée',
                                    'annulee' => 'Annulée',
                                    'refusee' => 'Refusée'
                                ];
                                echo $statuts[$demande['statut']] ?? $demande['statut'];
                                ?>
                            </span>
                        </div>
                        
                        <div class="demande-body">
                            <h3><?php echo htmlspecialchars($demande['titre']); ?></h3>
                            <p><?php echo htmlspecialchars($demande['description']); ?></p>
                            
                            <div class="demande-info">
                                <div class="info-item">
                                    <i class="fas fa-user"></i>
                                    <span><?php echo htmlspecialchars($demande['prestataire_prenom'] . ' ' . $demande['prestataire_nom']); ?></span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span><?php echo htmlspecialchars($demande['adresse']); ?></span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-money-bill-wave"></i>
                                    <span><?php echo formatPrice($demande['prix_total']); ?></span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-calendar"></i>
                                    <span><?php echo formatDate($demande['date_demande']); ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="demande-footer">
                            <a href="demande-details.php?id=<?php echo $demande['id']; ?>" class="btn btn-secondary">
                                <i class="fas fa-eye"></i> Voir détails
                            </a>
                            
                            <?php if ($demande['statut'] == 'terminee' && !$demande['note_client']): ?>
                                <a href="noter-prestataire.php?demande=<?php echo $demande['id']; ?>" class="btn btn-primary">
                                    <i class="fas fa-star"></i> Noter
                                </a>
                            <?php endif; ?>
                            
                            <?php if ($demande['statut'] == 'en_attente' || $demande['statut'] == 'acceptee'): ?>
                                <a href="annuler-demande.php?id=<?php echo $demande['id']; ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir annuler cette demande ?');">
                                    <i class="fas fa-times"></i> Annuler
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include '../includes/footer.php'; ?>

