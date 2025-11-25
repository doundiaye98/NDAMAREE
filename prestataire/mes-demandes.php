<?php
require_once '../config/config.php';
requireLogin();

if ($_SESSION['user_type'] != 'prestataire') {
    redirect(SITE_URL . '/index.php');
}

$pageTitle = "Mes demandes";
include '../includes/header.php';

$db = Database::getInstance()->getConnection();

// Filtre par statut
$statut_filter = isset($_GET['statut']) ? sanitize($_GET['statut']) : '';

$query = "SELECT d.*, c.prenom as client_prenom, c.nom as client_nom, 
          cat.nom as categorie_nom, cat.icone as categorie_icone
          FROM demandes d
          JOIN clients c ON d.client_id = c.id
          JOIN categories cat ON d.categorie_id = cat.id
          WHERE d.prestataire_id = ?";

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
                                    <span><?php echo htmlspecialchars($demande['client_prenom'] . ' ' . $demande['client_nom']); ?></span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span><?php echo htmlspecialchars($demande['adresse']); ?></span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-money-bill-wave"></i>
                                    <span><?php echo formatPrice($demande['prix_estime'] - $demande['commission']); ?> (après commission)</span>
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
                            
                            <?php if ($demande['statut'] == 'en_attente'): ?>
                                <a href="accepter-demande.php?id=<?php echo $demande['id']; ?>" class="btn btn-success">
                                    <i class="fas fa-check"></i> Accepter
                                </a>
                                <a href="refuser-demande.php?id=<?php echo $demande['id']; ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir refuser cette demande ?');">
                                    <i class="fas fa-times"></i> Refuser
                                </a>
                            <?php elseif ($demande['statut'] == 'acceptee'): ?>
                                <a href="demarrer-service.php?id=<?php echo $demande['id']; ?>" class="btn btn-primary">
                                    <i class="fas fa-play"></i> Démarrer
                                </a>
                            <?php elseif ($demande['statut'] == 'en_cours'): ?>
                                <a href="terminer-service.php?id=<?php echo $demande['id']; ?>" class="btn btn-success">
                                    <i class="fas fa-check"></i> Terminer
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

