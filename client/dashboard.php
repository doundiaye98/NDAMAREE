<?php
require_once '../config/config.php';
requireLogin();

if ($_SESSION['user_type'] != 'client') {
    redirect(SITE_URL . '/index.php');
}

$pageTitle = "Tableau de bord";
include '../includes/header.php';

$db = Database::getInstance()->getConnection();

// Récupérer les informations du client
$stmt = $db->prepare("SELECT * FROM clients WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$client = $stmt->fetch();

// Statistiques
$statsStmt = $db->prepare("SELECT 
    COUNT(*) as total_demandes,
    SUM(CASE WHEN statut = 'en_attente' THEN 1 ELSE 0 END) as demandes_en_attente,
    SUM(CASE WHEN statut = 'en_cours' THEN 1 ELSE 0 END) as demandes_en_cours,
    SUM(CASE WHEN statut = 'terminee' THEN 1 ELSE 0 END) as demandes_terminees
    FROM demandes WHERE client_id = ?");
$statsStmt->execute([$_SESSION['user_id']]);
$stats = $statsStmt->fetch();

// Dernières demandes
$demandesStmt = $db->prepare("SELECT d.*, p.prenom as prestataire_prenom, p.nom as prestataire_nom, p.photo as prestataire_photo, 
                              c.nom as categorie_nom, c.icone as categorie_icone
                              FROM demandes d
                              JOIN prestataires p ON d.prestataire_id = p.id
                              JOIN categories c ON d.categorie_id = c.id
                              WHERE d.client_id = ?
                              ORDER BY d.date_demande DESC
                              LIMIT 5");
$demandesStmt->execute([$_SESSION['user_id']]);
$demandes = $demandesStmt->fetchAll();
?>

<section class="dashboard">
    <div class="container">
        <div class="dashboard-header">
            <h1>Bienvenue, <?php echo htmlspecialchars($client['prenom']); ?> !</h1>
            <p>Gérez vos demandes de services</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon stat-icon-primary">
                    <i class="fas fa-list"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $stats['total_demandes']; ?></h3>
                    <p>Total demandes</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-icon-warning">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $stats['demandes_en_attente']; ?></h3>
                    <p>En attente</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-icon-info">
                    <i class="fas fa-spinner"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $stats['demandes_en_cours']; ?></h3>
                    <p>En cours</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-icon-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $stats['demandes_terminees']; ?></h3>
                    <p>Terminées</p>
                </div>
            </div>
        </div>
        
        <div class="dashboard-actions">
            <a href="nouvelle-demande.php" class="btn btn-primary btn-large">
                <i class="fas fa-plus"></i> Nouvelle demande
            </a>
            <a href="mes-demandes.php" class="btn btn-secondary">
                <i class="fas fa-list"></i> Voir toutes mes demandes
            </a>
        </div>
        
        <div class="dashboard-section">
            <h2>Mes dernières demandes</h2>
            
            <?php if (empty($demandes)): ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h3>Aucune demande</h3>
                    <p>Créez votre première demande de service</p>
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
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>

